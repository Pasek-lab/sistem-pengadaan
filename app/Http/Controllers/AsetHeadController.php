<?php

namespace App\Http\Controllers;

// MODEL-MODEL
use App\Models\MasterUnit;
use App\Models\MasterAsetLv1;
use App\Models\MasterAsetLv2;
use App\Models\MasterAsetLv3;
use App\Models\MasterAsetLv4;
use App\Models\MasterAsetLv5;
use App\Models\AsetHead;
use App\Models\AsetDetil;
use App\Models\DetilAsetBangunan;
use App\Models\DetilAsetTanah;
use App\Models\AsetDetilJalanJaringan;
use App\Models\AsetDetilPeralatanMesin;
use App\Models\AsetDetilAsetTetapLainnya;
use App\Models\AsetDetilKdp;
use App\Models\AsetDetilTakberwujud;
// FACADES & HELPERS
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AsetHeadController extends Controller
{
    /**
     * Menampilkan halaman daftar Aset Head.
     * (TIDAK ADA PERUBAHAN)
     */
    public function index(Request $request)
    {
        $activeUnitId = session('active_unit_id');

        if ($request->ajax()) {
            $user = Auth::user();

            $query = AsetHead::with(['masterUnit', 'masterAsetLv1']);

            if (!$user->hasRole('admin') && $activeUnitId != config('pengadaan.unit.pusat')) {
                $query->where('master_unit_id', $activeUnitId);
            }

            if ($status = $request->input('status')) {
                if (is_array($status)) {
                    $query->whereIn('status', $status);
                } else {
                    $query->where('status', $status);
                }
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->make(true);
        }

        $masterUnits = MasterUnit::where('is_active', 1)
            ->whereIn('uk_pid', [0, 1])
            ->orderBy('uk_pid')
            ->get();

        $unitPusatId = config('pengadaan.unit.pusat'); // Pastikan config ini benar

        // LOGIKA BARU:
        // Tombol Verifikasi muncul JIKA:
        // 1. User punya role 'verifikator' (atau admin)
        // 2. DAN Unit yang sedang aktif adalah Unit Pusat
        $user = Auth::user();

        $isVerifikator = ($user->hasRole('verifikator') || $user->hasRole('admin'))
            && ($activeUnitId == $unitPusatId);
        $masterAsetLv1 = MasterAsetLv1::orderBy('kode')->orderBy('penjelasan')->get();
        $masterAsetLv2 = MasterAsetLv2::orderBy('kode')->orderBy('penjelasan')->get();
        $masterAsetLv3 = MasterAsetLv3::orderBy('kode')->orderBy('penjelasan')->get();
        $masterAsetLv4 = MasterAsetLv4::orderBy('kode')->orderBy('penjelasan')->get();
        $masterAsetLv5 = MasterAsetLv5::orderBy('kode')->orderBy('penjelasan')->get();

        return view('aset_head.index', compact('masterUnits', 'masterAsetLv1', 'masterAsetLv2', 'masterAsetLv3', 'masterAsetLv4', 'masterAsetLv5', 'isVerifikator', 'activeUnitId'));
    }

    /**
     * Menyimpan AsetHead baru DAN men-generate AsetDetil.
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                // == Validasi Head ==
                'master_unit_id' => 'required|exists:master_unit,id',
                'master_aset_lv1_id' => 'required|exists:master_aset_lv1,id',
                'master_aset_lv2_id' => 'required|exists:master_aset_lv2,id',
                'master_aset_lv3_id' => 'required|exists:master_aset_lv3,id',
                'master_aset_lv4_id' => 'required|exists:master_aset_lv4,id',
                'master_aset_lv5_id' => 'required|exists:master_aset_lv5,id',
                'nama_aset' => 'required|string|max:255',
                'jumlah' => 'required|integer|min:1',
                'tahun_aset' => 'required|digits:4',
                'sumber_aset' => 'required|string|max:20',
                'keterangan' => 'required|string',
                'sipepeng_rka_id' => 'nullable|integer',
                'catatan_verifikator_pengadaan' => 'nullable|string|max:255',

                // == Validasi Detil (Template) ==
                'merk' => 'required|string|max:255',
                'tipe' => 'required|string|max:255',
                'serial_number' => 'nullable|string|max:255',
                'nilai_perolehan_awal' => 'required|numeric|min:0',
                'is_boleh_pinjam' => 'required|boolean',
                'catatan_pengisi' => 'nullable|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validasi Gagal.',
                'messages' => $e->errors(),
            ], 422);
        }

        try {
            DB::transaction(function () use ($validated, $request) {
                // --- Ambil Kode Aset ---
                $kodeAsetBase = 'KODE_DEFAULT';
                if (!empty($validated['master_aset_lv5_id'])) {
                    $masterAsetLv5 = MasterAsetLv5::find($validated['master_aset_lv5_id']);
                    if ($masterAsetLv5) {
                        $kodeAsetBase = $masterAsetLv5->kode;
                    }
                }

                // --- Pisahkan Data Head ---
                $headData = [
                    'master_unit_id' => $validated['master_unit_id'],
                    'master_aset_lv1_id' => $validated['master_aset_lv1_id'],
                    'master_aset_lv2_id' => $validated['master_aset_lv2_id'],
                    'master_aset_lv3_id' => $validated['master_aset_lv3_id'],
                    'master_aset_lv4_id' => $validated['master_aset_lv4_id'],
                    'master_aset_lv5_id' => $validated['master_aset_lv5_id'],
                    'nama_aset' => $validated['nama_aset'],
                    'jumlah' => $validated['jumlah'],
                    'tahun_aset' => $validated['tahun_aset'],
                    'sumber_aset' => $validated['sumber_aset'],
                    'keterangan' => $validated['keterangan'],
                    'sipepeng_rka_id' => $validated['sipepeng_rka_id'] ?? null,
                    'catatan_verifikator_pengadaan' => $validated['catatan_verifikator_pengadaan'] ?? null,
                    'status' => 1, // Status awal
                ];

                // (1) Buat Head Aset
                $asetHead = AsetHead::create($headData);
                $asetHead->load('masterAsetLv1');

                // (2) Siapkan data template untuk Detil Umum
                $templateDetil = [
                    'aset_head_id' => $asetHead->id,
                    'master_aset_lv1_id' => $asetHead->master_aset_lv1_id,
                    'master_aset_lv2_id' => $asetHead->master_aset_lv2_id,
                    'master_aset_lv3_id' => $asetHead->master_aset_lv3_id,
                    'master_aset_lv4_id' => $asetHead->master_aset_lv4_id,
                    'master_aset_lv5_id' => $asetHead->master_aset_lv5_id,
                    'master_unit_id' => $asetHead->master_unit_id,
                    'nup' => null,
                    'kode_aset' => $kodeAsetBase,
                    'merk' => $validated['merk'] ?? null,
                    'tipe' => $validated['tipe'] ?? null,
                    'serial_number' => $validated['serial_number'] ?? null,
                    'nilai_perolehan_awal' => $validated['nilai_perolehan_awal'] ?? null,
                    'kondisi' => 'B',
                    'is_boleh_pinjam' => $validated['is_boleh_pinjam'],
                    'catatan_pengisi' => $validated['catatan_pengisi'] ?? null,
                ];

                // (3) Looping dan siapkan data detil umum
                $itemsToCreate = [];
                $now = now();
                for ($i = 0; $i < $asetHead->jumlah; $i++) {
                    $itemsToCreate[] = array_merge($templateDetil, [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
                // Bulk insert detil umum
                AsetDetil::insert($itemsToCreate);

                // (4) Ambil ID AsetDetil yang baru saja dibuat
                $createdDetilIds = AsetDetil::where('aset_head_id', $asetHead->id)
                    ->orderBy('id', 'asc')
                    ->pluck('id');

                // (5) Cek tipe aset dari AsetHead
                $tipeAsetHead = optional($asetHead->masterAsetLv1)->kode;

                // (6) Buat record spesifik kosong/default secara massal
                if ($tipeAsetHead === config('pengadaan.lv1.gedung')) {
                    $gedungItemsToCreate = [];
                    $nowSpec = now();
                    foreach ($createdDetilIds as $detilId) {
                        $gedungItemsToCreate[] = [
                            'aset_detil_id' => $detilId,
                            'nama_bangunan' => null,
                            'luas_bangunan' => null,
                            'jumlah_lantai' => null,
                            'created_at' => $nowSpec,
                            'updated_at' => $nowSpec,
                        ];
                    }
                    if (!empty($gedungItemsToCreate)) {
                        DetilAsetBangunan::insert($gedungItemsToCreate);
                    }
                } elseif ($tipeAsetHead === config('pengadaan.lv1.tanah')) {
                    $tanahItemsToCreate = [];
                    $nowSpec = now();
                    foreach ($createdDetilIds as $detilId) {
                        $tanahItemsToCreate[] = [
                            'aset_detil_id' => $detilId,
                            'nomor_sertifikat' => null,
                            'luas' => null,
                            'created_at' => $nowSpec,
                            'updated_at' => $nowSpec,
                        ];
                    }
                    if (!empty($tanahItemsToCreate)) {
                        DetilAsetTanah::insert($tanahItemsToCreate);
                    }
                } elseif ($tipeAsetHead === config('pengadaan.lv1.peralatan')) {
                    $peralatanItemsToCreate = [];
                    $nowSpec = now();
                    foreach ($createdDetilIds as $detilId) {
                        $peralatanItemsToCreate[] = [
                            'aset_detil_id' => $detilId,
                            'tipe' => null,
                            'created_at' => $nowSpec,
                            'updated_at' => $nowSpec,
                        ];
                    }
                    if (!empty($peralatanItemsToCreate)) {
                        AsetDetilPeralatanMesin::insert($peralatanItemsToCreate);
                    }
                } elseif ($tipeAsetHead === config('pengadaan.lv1.jalan')) {
                    $jalanItemsToCreate = [];
                    $nowSpec = now();
                    foreach ($createdDetilIds as $detilId) {
                        $jalanItemsToCreate[] = [
                            'aset_detil_id' => $detilId,
                            'panjang' => null,
                            'lebar' => null,
                            'created_at' => $nowSpec,
                            'updated_at' => $nowSpec,
                        ];
                    }
                    if (!empty($jalanItemsToCreate)) {
                        AsetDetilJalanJaringan::insert($jalanItemsToCreate);
                    }
                } elseif ($tipeAsetHead === config('pengadaan.lv1.atl')) {
                    $asettetaplainnyaItemsToCreate = [];
                    $nowSpec = now();
                    foreach ($createdDetilIds as $detilId) {
                        $asettetaplainnyaItemsToCreate[] = [
                            'aset_detil_id' => $detilId,
                            'jenis' => null,
                            'created_at' => $nowSpec,
                            'updated_at' => $nowSpec,
                        ];
                    }
                    if (!empty($asettetaplainnyaItemsToCreate)) {
                        AsetDetilAsetTetapLainnya::insert($asettetaplainnyaItemsToCreate);
                    }
                } elseif ($tipeAsetHead === config('pengadaan.lv1.kdp')) {
                    $kdpItemsToCreate = [];
                    $nowSpec = now();
                    foreach ($createdDetilIds as $detilId) {
                        $kdpItemsToCreate[] = [
                            'aset_detil_id' => $detilId,
                            'nama_proyek' => null,
                            'created_at' => $nowSpec,
                            'updated_at' => $nowSpec,
                        ];
                    }
                    if (!empty($kdpItemsToCreate)) {
                        AsetDetilKdp::insert($kdpItemsToCreate);
                    }
                } elseif ($tipeAsetHead === config('pengadaan.lv1.takberwujud')) {
                    $takberwujudItemsToCreate = [];
                    $nowSpec = now();
                    foreach ($createdDetilIds as $detilId) {
                        $takberwujudItemsToCreate[] = [
                            'aset_detil_id' => $detilId,
                            'jenis' => null,
                            'created_at' => $nowSpec,
                            'updated_at' => $nowSpec,
                        ];
                    }
                    if (!empty($takberwujudItemsToCreate)) {
                        AsetDetilTakberwujud::insert($takberwujudItemsToCreate);
                    }
                }
            }); // Akhir Transaction

            // MENGEMBALIKAN JSON SUKSES
            return response()->json([
                'success' => 'Kebutuhan aset berhasil ditambahkan.',
            ], 201); // 201 Created
        } catch (\Exception $e) {
            Log::error('Error storing AsetHead: ' . $e->getMessage());
            // MENGEMBALIKAN JSON GAGAL
            return response()->json([
                'error' => 'Gagal menyimpan data.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Memperbarui AsetHead DAN me-regenerasi AsetDetil.
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function update(Request $request, AsetHead $asetHead)
    {
        $asetHead->load(['masterAsetLv1', 'masterAsetLv5']);

        try {
            // (1) Validasi 'jumlah' dan field head lainnya
            $validated = $request->validate([
                'master_aset_lv1_id' => 'required|exists:master_aset_lv1,id',
                'master_aset_lv2_id' => 'required|exists:master_aset_lv2,id',
                'master_aset_lv3_id' => 'required|exists:master_aset_lv3,id',
                'master_aset_lv4_id' => 'required|exists:master_aset_lv4,id',
                'master_aset_lv5_id' => 'required|exists:master_aset_lv5,id',
                'master_unit_id' => 'required|exists:master_unit,id',
                'nama_aset' => 'required|string|max:255',
                'jumlah' => 'required|integer|min:1',
                'tahun_aset' => 'required|digits:4',
                'sumber_aset' => 'required|string|max:20',
                'keterangan' => 'required|string',
                'sipepeng_rka_id' => 'nullable|integer',
                'catatan_verifikator_pengadaan' => 'nullable|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validasi Gagal Saat Update.',
                'messages' => $e->errors(),
            ], 422);
        }

        try {
            // Ambil kode HANYA JIKA klasifikasi aset berubah
            $kodeAsetBase = null;
            if ($asetHead->master_aset_lv5_id != $validated['master_aset_lv5_id']) {
                $masterAsetLv5 = MasterAsetLv5::findOrFail($validated['master_aset_lv5_id']);
                $kodeAsetBase = $masterAsetLv5->kode;
            }

            DB::transaction(function () use ($asetHead, $validated, $kodeAsetBase) {
                $updateData = $validated;

                // Logika ubah status jika revisi
                if ($asetHead->status == 2) {
                    $updateData['status'] = 1;
                }

                // Simpan jumlah lama SEBELUM update
                $oldJumlah = (int) $asetHead->jumlah;
                $newJumlah = (int) $validated['jumlah'];

                // (2) Update data AsetHead (termasuk jumlah baru)
                $asetHead->update($updateData);
                // Re-load relasi masterAsetLv1 jika berubah
                if ($asetHead->wasChanged('master_aset_lv1_id')) {
                    $asetHead->load('masterAsetLv1');
                }

                // (3) Update kode_aset di detil jika klasifikasi berubah
                if ($kodeAsetBase !== null) {
                    $asetHead->details()->update(['kode_aset' => $kodeAsetBase]);
                }

                // (4) Update unit di detil jika unit berubah
                if ($asetHead->isDirty('master_unit_id')) {
                    $asetHead->details()->update(['master_unit_id' => $asetHead->master_unit_id]);
                }

                // ==== (5) PROSES PENYESUAIAN JUMLAH ====
                if ($newJumlah > $oldJumlah) {
                    // KASUS 1: Jumlah baru > lama
                    $selisih = $newJumlah - $oldJumlah;
                    $itemsToCreate = []; // AsetDetil (Umum)
                    $now = now();

                    // Ambil kode aset saat ini
                    $currentKodeAset = $kodeAsetBase ?? (optional($asetHead->masterAsetLv5)->kode ?? 'KODE_DEFAULT');

                    // Siapkan data AsetDetil baru (ambil nilai default dari AsetHead)
                    for ($i = 0; $i < $selisih; $i++) {
                        $itemsToCreate[] = [
                            'aset_head_id' => $asetHead->id,
                            'master_aset_lv1_id' => $asetHead->master_aset_lv1_id,
                            'master_aset_lv2_id' => $asetHead->master_aset_lv2_id,
                            'master_aset_lv3_id' => $asetHead->master_aset_lv3_id,
                            'master_aset_lv4_id' => $asetHead->master_aset_lv4_id,
                            'master_aset_lv5_id' => $asetHead->master_aset_lv5_id,
                            'master_unit_id' => $asetHead->master_unit_id,
                            'nup' => null,
                            'kode_aset' => $currentKodeAset,
                            'kondisi' => 'B', // Default kondisi
                            'is_boleh_pinjam' => 1, // Default status pinjam
                            'created_at' => $now,
                            'updated_at' => $now,
                            // Merk, tipe, nilai_perolehan_awal, dll akan NULL by default
                        ];
                    }
                    // Bulk insert AsetDetil baru
                    if (!empty($itemsToCreate)) {
                        AsetDetil::insert($itemsToCreate);
                    }

                    // Ambil ID AsetDetil BARU yang baru saja dibuat
                    $newlyCreatedDetilIds = AsetDetil::where('aset_head_id', $asetHead->id)->orderBy('id', 'desc')->limit($selisih)->pluck('id');

                    // Cek tipe aset dari AsetHead
                    $tipeAsetHead = optional($asetHead->masterAsetLv1)->kode;

                    // Buat record spesifik kosong/default untuk item BARU
                    if ($tipeAsetHead === config('pengadaan.lv1.gedung')) {
                        $gedungItemsToCreate = [];
                        $nowSpec = now();
                        foreach ($newlyCreatedDetilIds as $detilId) {
                            $gedungItemsToCreate[] = [
                                'aset_detil_id' => $detilId,
                                'nama_bangunan' => null,
                                'jumlah_lantai' => null,
                                'created_at' => $nowSpec,
                                'updated_at' => $nowSpec,
                            ];
                        }
                        if (!empty($gedungItemsToCreate)) {
                            DetilAsetBangunan::insert($gedungItemsToCreate);
                        }
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.tanah')) {
                        $tanahItemsToCreate = [];
                        $nowSpec = now();
                        foreach ($newlyCreatedDetilIds as $detilId) {
                            $tanahItemsToCreate[] = [
                                'aset_detil_id' => $detilId,
                                'nomor_sertifikat' => null,
                                'luas' => null,
                                'created_at' => $nowSpec,
                                'updated_at' => $nowSpec,
                            ];
                        }
                        if (!empty($tanahItemsToCreate)) {
                            DetilAsetTanah::insert($tanahItemsToCreate);
                        }
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.peralatan')) {
                        $peralatanItemsToCreate = [];
                        $nowSpec = now();
                        foreach ($newlyCreatedDetilIds as $detilId) {
                            $peralatanItemsToCreate[] = [
                                'aset_detil_id' => $detilId,
                                'tipe' => null,
                                'created_at' => $nowSpec,
                                'updated_at' => $nowSpec,
                            ];
                        }
                        if (!empty($peralatanItemsToCreate)) {
                            AsetDetilPeralatanMesin::insert($peralatanItemsToCreate);
                        }
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.jalan')) {
                        $jalanItemsToCreate = [];
                        $nowSpec = now();
                        foreach ($newlyCreatedDetilIds as $detilId) {
                            $jalanItemsToCreate[] = [
                                'aset_detil_id' => $detilId,
                                'panjang' => null,
                                'lebar' => null,
                                'created_at' => $nowSpec,
                                'updated_at' => $nowSpec,
                            ];
                        }
                        if (!empty($jalanItemsToCreate)) {
                            AsetDetilJalanJaringan::insert($jalanItemsToCreate);
                        }
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.atl')) {
                        $asettetaplainnyaItemsToCreate = [];
                        $nowSpec = now();
                        foreach ($newlyCreatedDetilIds as $detilId) {
                            $asettetaplainnyaItemsToCreate[] = [
                                'aset_detil_id' => $detilId,
                                'jenis' => null,
                                'created_at' => $nowSpec,
                                'updated_at' => $nowSpec,
                            ];
                        }
                        if (!empty($asettetaplainnyaItemsToCreate)) {
                            AsetDetilAsetTetapLainnya::insert($asettetaplainnyaItemsToCreate);
                        }
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.kdp')) {
                        $kdpItemsToCreate = [];
                        $nowSpec = now();
                        foreach ($newlyCreatedDetilIds as $detilId) {
                            $kdpItemsToCreate[] = [
                                'aset_detil_id' => $detilId,
                                'nama_proyek' => null,
                                'created_at' => $nowSpec,
                                'updated_at' => $nowSpec,
                            ];
                        }
                        if (!empty($kdpItemsToCreate)) {
                            AsetDetilKdp::insert($kdpItemsToCreate);
                        }
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.takberwujud')) {
                        $takberwujudItemsToCreate = [];
                        $nowSpec = now();
                        foreach ($newlyCreatedDetilIds as $detilId) {
                            $takberwujudItemsToCreate[] = [
                                'aset_detil_id' => $detilId,
                                'jenis' => null,
                                'created_at' => $nowSpec,
                                'updated_at' => $nowSpec,
                            ];
                        }
                        if (!empty($takberwujudItemsToCreate)) {
                            AsetDetilTakberwujud::insert($takberwujudItemsToCreate);
                        }
                    }
                } elseif ($newJumlah < $oldJumlah) {
                    // KASUS 2: Jumlah baru < lama
                    $selisih = $oldJumlah - $newJumlah;

                    // Ambil ID dari item-item "terakhir"
                    $idsToDelete = $asetHead->details()->orderBy('id', 'desc')->limit($selisih)->pluck('id');

                    // Lakukan SOFT DELETE pada AsetDetil
                    if ($idsToDelete->isNotEmpty()) {
                        AsetDetil::whereIn('id', $idsToDelete)->delete();

                        $tipeAsetHead = optional($asetHead->masterAsetLv1)->kode;

                        if ($tipeAsetHead === config('pengadaan.lv1.gedung')) {
                            DetilAsetBangunan::whereIn('aset_detil_id', $idsToDelete)->delete();
                        } elseif ($tipeAsetHead === config('pengadaan.lv1.tanah')) {
                            DetilAsetTanah::whereIn('aset_detil_id', $idsToDelete)->delete();
                        } elseif ($tipeAsetHead === config('pengadaan.lv1.peralatan')) {
                            AsetDetilPeralatanMesin::whereIn('aset_detil_id', $idsToDelete)->delete();
                        } elseif ($tipeAsetHead === config('pengadaan.lv1.jalan')) {
                            AsetDetilJalanJaringan::whereIn('aset_detil_id', $idsToDelete)->delete();
                        } elseif ($tipeAsetHead === config('pengadaan.lv1.atl')) {
                            AsetDetilAsetTetapLainnya::whereIn('aset_detil_id', $idsToDelete)->delete();
                        } elseif ($tipeAsetHead === config('pengadaan.lv1.kdp')) {
                            AsetDetilKdp::whereIn('aset_detil_id', $idsToDelete)->delete();
                        } elseif ($tipeAsetHead === config('pengadaan.lv1.takberwujud')) {
                            AsetDetilTakberwujud::whereIn('aset_detil_id', $idsToDelete)->delete();
                        }
                    }
                }
            }); // Akhir Transaction

            // MENGEMBALIKAN JSON SUKSES
            return response()->json([
                'success' => 'Data aset berhasil diperbarui.',
                'aset_head_id' => $asetHead->id
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating AsetHead: ' . $e->getMessage());
            // MENGEMBALIKAN JSON GAGAL
            return response()->json([
                'error' => 'Gagal memperbarui data.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Memproses verifikasi oleh verifikator (ACC atau Revisi).
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function verifikasi(Request $request, AsetHead $asetHead)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:2,3', // 2=Revisi, 3=ACC/Disetujui
                'catatan_verifikator_pengadaan' => 'nullable|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validasi Gagal.',
                'messages' => $e->errors(),
            ], 422);
        }

        try {
            $asetHead->status = $validated['status'];

            if ($validated['status'] == 2) {
                $asetHead->catatan_verifikator_pengadaan = $validated['catatan_verifikator_pengadaan'];
            }

            $asetHead->save();

            $message = $validated['status'] == 2 ? 'Aset telah ditandai untuk direvisi.' : 'Aset telah disetujui.';

            // MENGEMBALIKAN JSON SUKSES
            return response()->json([
                'success' => $message,
                'status' => $asetHead->status
            ]);
        } catch (\Exception $e) {
            Log::error('Error verifying AsetHead: ' . $e->getMessage());
            return response()->json([
                'error' => 'Gagal memproses verifikasi.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus data Aset Head dan detilnya (Soft Delete).
     * [AJAX Endpoint]
     * (SUDAH JSON SEBELUMNYA)
     */
    public function destroy(AsetHead $asetHead)
    {
        // PENGAMAN 1: Cek apakah Aset Head ini terikat pada paket pengadaan
        if ($asetHead->pengadaan_id !== null) {
            return response()->json(
                [
                    'error' => 'Gagal menghapus! Aset ini sedang terikat pada Paket Pengadaan (ID: ' . $asetHead->pengadaan_id . ').',
                ],
                422,
            ); // 422 Unprocessable Entity
        }

        // PENGAMAN 2: Cek status (opsional, tapi lebih aman)
        if (!in_array($asetHead->status, [1, 2, 3])) {
            return response()->json(
                [
                    'error' => 'Gagal menghapus! Aset dengan status (' . $asetHead->status_text . ') ini tidak dapat dihapus.',
                ],
                422,
            );
        }

        try {
            // Transaksi database untuk menghapus head dan semua detilnya
            DB::transaction(function () use ($asetHead) {
                $asetHead->load('masterAsetLv1'); // Pastikan relasi diload
                $idsToDelete = $asetHead->details()->pluck('id');
                $tipeAsetHead = optional($asetHead->masterAsetLv1)->kode;

                if ($idsToDelete->isNotEmpty()) {
                    // Soft delete detail spesifik
                    if ($tipeAsetHead === config('pengadaan.lv1.gedung')) {
                        DetilAsetBangunan::whereIn('aset_detil_id', $idsToDelete)->delete();
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.tanah')) {
                        DetilAsetTanah::whereIn('aset_detil_id', $idsToDelete)->delete();
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.peralatan')) {
                        AsetDetilPeralatanMesin::whereIn('aset_detil_id', $idsToDelete)->delete();
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.jalan')) {
                        AsetDetilJalanJaringan::whereIn('aset_detil_id', $idsToDelete)->delete();
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.atl')) {
                        AsetDetilAsetTetapLainnya::whereIn('aset_detil_id', $idsToDelete)->delete();
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.kdp')) {
                        AsetDetilKdp::whereIn('aset_detil_id', $idsToDelete)->delete();
                    } elseif ($tipeAsetHead === config('pengadaan.lv1.takberwujud')) {
                        AsetDetilTakberwujud::whereIn('aset_detil_id', $idsToDelete)->delete();
                    }

                    // Soft delete AsetDetil
                    $asetHead->details()->delete();
                }

                // Soft delete AsetHead
                $asetHead->delete();
            });

            // Mengembalikan JSON Sukses
            return response()->json(['success' => 'Data aset berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error("Gagal menghapus AsetHead: {$e->getMessage()}");

            // Mengembalikan JSON Error
            return response()->json(
                [
                    'error' => 'Gagal menghapus data: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Menampilkan halaman detail AsetHead.
     * (TIDAK ADA PERUBAHAN)
     */
    public function show(AsetHead $asetHead)
    {
        $asetHead->load(['details.masterUnit', 'masterAsetLv1', 'masterAsetLv2', 'masterAsetLv3', 'masterAsetLv4', 'masterAsetLv5']);

        $masterUnits = MasterUnit::where('is_active', 1)
            ->whereIn('uk_pid', [0, 1])
            ->orderBy('uk_pid')
            ->get();

        return view('aset_head.show', compact('asetHead', 'masterUnits'));
    }

    /**
     * Membatalkan verifikasi (kembali ke Revisi).
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function cancelVerifikasi(AsetHead $asetHead)
    {
        try {
            if ($asetHead->status == 3) {
                $asetHead->status = 2; // Kembalikan status ke 'Revisi'

                $cancellationNote = 'Persetujuan dibatalkan oleh verifikator. Mohon periksa kembali.';
                $existingNote = $asetHead->catatan_verifikator_pengadaan;
                $cancellationMessageWithTag = '[PEMBATALAN] ' . $cancellationNote;

                if (!Str::endsWith(trim($existingNote), $cancellationMessageWithTag)) {
                    if (!empty($existingNote)) {
                        $asetHead->catatan_verifikator_pengadaan = $existingNote . "\n\n" . $cancellationMessageWithTag;
                    } else {
                        $asetHead->catatan_verifikator_pengadaan = $cancellationMessageWithTag;
                    }
                }

                $asetHead->save();

                // MENGEMBALIKAN JSON SUKSES
                return response()->json([
                    'success' => 'Persetujuan aset berhasil dibatalkan.',
                    'status' => $asetHead->status
                ]);
            }
            // MENGEMBALIKAN JSON GAGAL (Kondisi tidak terpenuhi)
            return response()->json([
                'error' => 'Hanya aset yang berstatus disetujui yang bisa dibatalkan.',
            ], 400); // 400 Bad Request
        } catch (\Exception $e) {
            Log::error('Error canceling verification on AsetHead: ' . $e->getMessage());
            return response()->json([
                'error' => 'Gagal membatalkan persetujuan.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengubah status aset ke Realisasi.
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function realisasikan(Request $request, AsetHead $asetHead)
    {
        try {
            // Asumsi Status 4 = 'Pengadaan'
            if ($asetHead->status == 4) {
                // Set status ke 5 = 'Realisasi'
                $asetHead->status = 5;

                // Opsional: Tambahkan catatan
                $asetHead->catatan_verifikator_pengadaan = $asetHead->catatan_verifikator_pengadaan . "\n\n[SISTEM] Aset telah direalisasikan.";
                $asetHead->save();

                // MENGEMBALIKAN JSON SUKSES
                return response()->json([
                    'success' => 'Status aset berhasil diubah menjadi Realisasi.',
                    'status' => $asetHead->status
                ]);
            }

            // MENGEMBALIKAN JSON GAGAL (Kondisi tidak terpenuhi)
            return response()->json([
                'error' => 'Hanya aset dengan status "Pengadaan" yang bisa direalisasikan.',
            ], 400);
        } catch (\Exception $e) {
            Log::error('Error realizing AsetHead: ' . $e->getMessage());
            return response()->json([
                'error' => 'Gagal mengubah status menjadi Realisasi.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengubah status aset ke Diputihkan.
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function putihkan(Request $request, AsetHead $asetHead)
    {
        try {
            // Asumsi status 5 (Realisasi) dan 6 (Diputihkan) adalah status final yang tidak boleh diubah
            if ($asetHead->status != 5 && $asetHead->status != 6) {
                // Set status ke 6 = 'Diputihkan'
                $asetHead->status = 6;

                // Opsional: Tambahkan catatan
                $asetHead->catatan_verifikator_pengadaan = $asetHead->catatan_verifikator_pengadaan . "\n\n[SISTEM] Aset telah diputihkan.";
                $asetHead->save();

                // MENGEMBALIKAN JSON SUKSES
                return response()->json([
                    'success' => 'Aset berhasil diputihkan.',
                    'status' => $asetHead->status
                ]);
            }

            // MENGEMBALIKAN JSON GAGAL (Kondisi tidak terpenuhi)
            return response()->json([
                'error' => 'Aset dengan status ini tidak dapat diputihkan.',
            ], 400);
        } catch (\Exception $e) {
            Log::error('Error whitening AsetHead: ' . $e->getMessage());
            return response()->json([
                'error' => 'Gagal memutihkan aset.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mendapatkan informasi klasifikasi aset untuk mengisi kolom Tipe dan Merk.
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function getKlasifikasiInfo($id)
    {
        try {
            // Ambil data Lv5 beserta relasi ke atasnya
            $asetLv5 = MasterAsetLv5::with('masterAsetLv4.masterAsetLv3')->find($id);

            if (!$asetLv5) {
                return response()->json(['error' => 'Data tidak ditemukan'], 404);
            }

            // PERBAIKAN: Ganti 'nama_aset' menjadi 'penjelasan'
            // Cek Model MasterAsetLv3, kolomnya adalah 'penjelasan'
            $namaLv3 = $asetLv5->masterAsetLv4->masterAsetLv3->penjelasan ?? '-';

            // Cek Model MasterAsetLv5, kolomnya adalah 'penjelasan'
            $namaLv5 = $asetLv5->penjelasan;

            return response()->json([
                'tipe' => $namaLv3, // Level 3 -> Tipe
                'merk' => $namaLv5, // Level 5 -> Merk
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
