<?php

namespace App\Http\Controllers\pengadaan;

use App\Http\Controllers\Controller;
use App\Models\MasterCaraPengadaan;
use App\Models\MasterIdentifikasiKebutuhan;
use App\Models\Pengadaan;
use App\Models\AsetHead;
use App\Models\Vendor;
use App\Models\Blacklist;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use App\Models\JadwalPengadaan;
use App\Models\BerkasVendorPengadaan;
use Carbon\Carbon;


class PengadaanController extends Controller
{
    /**
     * Menampilkan halaman index data pengadaan dan menyediakan data untuk modal.
     */
    public function index(Request $request)
    {

        // 1. LOGIKA CEK ROLE (LEMBAGA VS UNIT) - Mengadopsi dari AsetHead
        $activeUnitId = session('active_unit_id');
        $unitPusatId  = config('pengadaan.unit.pusat'); // Pastikan config ini ada

        // Jika Active Unit ID == Unit Pusat, maka dia adalah LEMBAGA
        // (Bisa juga ditambah cek role 'admin' jika admin otomatis dianggap lembaga)
        $isLembaga = ($activeUnitId == $unitPusatId) || Auth::user()->hasRole('admin');

        if ($request->ajax()) {
            // Load relasi 'pemenang' agar kita bisa ambil nama vendor pemenang
            $query = Pengadaan::select('pengadaan.*')->with([
                'masterCaraPengadaan',
                'masterKebutuhan',
                'asetHeads.masterUnit',
                'asetHeads.detilSummary',
                'vendors',
                'pemenang', // <--- PENTING: Relasi ke model Vendor (winner_vendor_id)
                'jadwals',
            ]);

            // FILTER DATA: Unit hanya melihat datanya sendiri
            if (!$isLembaga) {
                $query->whereHas('asetHeads', function ($q) use ($activeUnitId) {
                    $q->where('master_unit_id', $activeUnitId);
                });
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->addColumn('master_kebutuhan', function ($pengadaan) {
                    return $pengadaan->masterKebutuhan->penjelasan ?? '-';
                })
                ->addColumn('master_cara_pengadaan', function ($pengadaan) {
                    return $pengadaan->masterCaraPengadaan->penjelasan ?? '-';
                })
                // ====== DATA MENTAH UNTUK CHILD ROW ======
                ->addColumn('aset_items', function ($pengadaan) {
                    if ($pengadaan->asetHeads->isEmpty()) return [];

                    return $pengadaan->asetHeads->map(function ($aset) {
                        return [
                            'nama_aset' => $aset->nama_aset ?? '-',
                            'unit'      => optional($aset->masterUnit)->nama_unit ?? 'N/A',
                            'volume'    => $aset->volume ?? null,
                            'detil_summary' => $aset->detilSummary->map(function ($d) {
                                return [
                                    'merk'                 => $d->merk,
                                    'tipe'                 => $d->tipe,
                                    'jumlah_aset'          => $d->jumlah_aset,
                                    'nilai_perolehan_awal' => $d->nilai_perolehan_awal,
                                ];
                            })->values()->toArray(),
                        ];
                    })->values()->toArray();
                })
                ->addColumn('vendor_items', function ($pengadaan) {
                    if ($pengadaan->vendors->isEmpty()) return [];
                    return $pengadaan->vendors->map(function ($v) {
                        return [
                            'id'   => $v->id,
                            'nama' => $v->nama ?? '-',
                            'npwp' => $v->npwp ?? null,
                            'telp' => $v->telp ?? null,
                        ];
                    })->values()->toArray();
                })
                ->addColumn('jadwal_items', function ($pengadaan) {
                    if ($pengadaan->jadwals->isEmpty()) return [];
                    return $pengadaan->jadwals->map(function ($j) {
                        return [
                            'urutan' => $j->urutan,
                            'kegiatan' => $j->kegiatan,
                            'waktu_mulai_formatted'   => optional($j->timestamp_start)->format('d M Y, H:i'),
                            'waktu_selesai_formatted' => optional($j->timestamp_end)->format('d M Y, H:i'),
                            'timestamp_start' => $j->timestamp_start,
                            'timestamp_end'   => $j->timestamp_end,
                        ];
                    })->values()->toArray();
                })
                ->addColumn('status_formatted', function ($pengadaan) {
                    $badge = match ($pengadaan->status) {
                        0 => '<span class="badge bg-secondary">Dibuat</span>',
                        1 => '<span class="badge bg-primary">Diajukan</span>',
                        2 => '<span class="badge bg-warning text-dark">Revisi</span>',
                        3 => '<span class="badge bg-info">Disetujui</span>',
                        4 => '<span class="badge bg-light text-dark">BAST-0</span>',
                        5 => '<span class="badge bg-dark">BAST</span>',
                        6 => '<span class="badge bg-success">Selesai</span>',
                        default => '<span class="badge bg-light text-dark">Unknown</span>',
                    };
                    return '<div class="text-center">' . $badge . '</div>';
                })
                ->addColumn('file_bast_download', function ($pengadaan) {
                    if ($pengadaan->file_bast && Storage::disk('public')->exists($pengadaan->file_bast)) {
                        return '<a href="' . Storage::url($pengadaan->file_bast) . '" target="_blank" class="btn btn-sm btn-light">
                                    <i class="bi bi-download"></i>
                                </a>';
                    }
                    return '<span class="text-secondary">Tidak ada file</span>';
                })
                // Helper kolom untuk JS (Optional)
                ->addColumn('pemenang_info', function ($pengadaan) {
                    return [
                        'id' => $pengadaan->winner_vendor_id,
                        'nama' => $pengadaan->pemenang->nama ?? '-'
                    ];
                })
                // ====== KOLOM ACTION (LOGIKA BUTTONS) ======
                ->addColumn('action', function ($pengadaan) use ($isLembaga) { // <--- Tambahkan use ($isLembaga)
                    if (!$isLembaga) {

                        return ''; // Kosongkan kolom aksi
                    }

                    $buttons = '<div class="d-flex justify-content-center gap-1">';
                    $bolehMemilihPemenang =
                        auth()->user()->hasRole('admin') ||
                        session('active_unit_id') == config('pengadaan.unit.pusat');

                    // 1. TOMBOL PILIH PEMENANG (Muncul jika status Disetujui (3) & Belum ada pemenang)
                    if ($pengadaan->status == 3 && !$pengadaan->winner_vendor_id && $bolehMemilihPemenang) {
                        // Encode data vendor peserta ke JSON
                        $vendorsJson = htmlspecialchars($pengadaan->vendors->toJson(), ENT_QUOTES, 'UTF-8');
                        $judul = htmlspecialchars($pengadaan->masterKebutuhan->penjelasan ?? '-', ENT_QUOTES, 'UTF-8');

                        $buttons .= '<button type="button" class="btn btn-sm btn-outline-warning btn-pilih-pemenang"
                                        data-pengadaan-id="' . $pengadaan->id . '"         
                                        data-pengadaan-text="' . $judul . '"               
                                        data-vendors=\'' . $vendorsJson . '\'
                                        title="Pilih Pemenang">
                                        <i class="bi bi-trophy"></i>
                                    </button>';
                    }


                    // 3. TOMBOL UPDATE STATUS (Untuk status 1,3,4,5,6)
                    if (in_array($pengadaan->status, [1, 3, 4, 5, 6])) {
                        $updateStatusUrl = route('pengadaans.updateStatus', $pengadaan->id);
                        $jadwalJson = htmlspecialchars($pengadaan->jadwals->toJson(), ENT_QUOTES, 'UTF-8');
                        $fileBastUrl = ($pengadaan->file_bast ? Storage::url($pengadaan->file_bast) : '');

                        $buttons .= '<button type="button" class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalUpdateStatus"
                                        data-action="' . $updateStatusUrl . '"
                                        data-current-status="' . $pengadaan->status . '"
                                        data-file-bast="' . $fileBastUrl . '"
                                        data-jadwal="' . $jadwalJson . '"
                                        title="Update Status">
                                        <i class="bi bi-check-square"></i>
                                    </button>';
                    }

                    // 4. TOMBOL EDIT & DELETE (Hanya untuk status Dibuat(0) atau Revisi(2))
                    if (in_array($pengadaan->status, [0, 2])) {
                        // Tombol Edit
                        $buttons .= '<button type="button" class="btn btn-sm btn-outline-success"
                                        onclick="openEditModal(' . $pengadaan->id . ')"
                                        title="Edit Paket">
                                        <i class="bi bi-pencil"></i>
                                    </button>';

                        // Tombol Delete
                        $deleteUrl = route('pengadaans.destroy', $pengadaan->id);
                        $buttons .= '<button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-url="' . $deleteUrl . '"
                                        data-name="Paket Pengadaan ID ' . $pengadaan->id . '"
                                        title="Hapus Paket">
                                        <i class="bi bi-trash"></i>
                                    </button>';
                    }

                    $buttons .= '</div>';
                    return $buttons;
                })
                ->rawColumns(['master_kebutuhan', 'status_formatted', 'file_bast_download', 'action'])
                ->make(true);
        }

        $identifikasiKebutuhans = MasterIdentifikasiKebutuhan::select('id', 'penjelasan')->orderBy('penjelasan')->get();
        $caraPengadaans = MasterCaraPengadaan::select('id', 'penjelasan')->orderBy('penjelasan')->get();
        $kebutuhans = AsetHead::where('status', 3)->whereNull('pengadaan_id')->with('masterUnit')->get();
        $vendors = Vendor::whereDoesntHave('blacklists', function ($query) {
            $query->whereIn('status', [0, 1]);
        })->orderBy('nama')->get();

        return view('pengadaans.index', compact('kebutuhans', 'caraPengadaans', 'vendors', 'identifikasiKebutuhans', 'isLembaga'));
    }

    /**
     * Menyimpan data "Paket Pengadaan" baru ke database.
     * Mengembalikan respons JSON.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'master_kebutuhan_id' => 'required|exists:master_identifikasi_kebutuhan,id',
            'master_cara_pengadaan_id' => 'required|exists:master_cara_pengadaan,id',
            'aset_head_ids' => 'required|array|min:1',
            'aset_head_ids.*' => 'required|integer|exists:aset_head,id',
            'vendor_ids' => 'required|array|min:1',
            'vendor_ids.*' => 'required|integer|exists:vendor,id',
        ]);

        DB::beginTransaction();
        try {
            $pengadaan = Pengadaan::create([
                'master_kebutuhan_id' => $validated['master_kebutuhan_id'],
                'master_cara_pengadaan_id' => $validated['master_cara_pengadaan_id'],
                'status' => 0, // Dibuat
            ]);
            $pengadaan->vendors()->attach($validated['vendor_ids']);
            AsetHead::whereIn('id', $validated['aset_head_ids'])->update([
                'pengadaan_id' => $pengadaan->id,
                'status' => 4, // Menjadi BAST-0
            ]);

            DB::commit();

            // Mengembalikan respons JSON sukses
            return response()->json(['success' => 'Paket Pengadaan berhasil dibuat.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal membuat paket pengadaan: ' . $e->getMessage());

            // Mengembalikan respons JSON error
            return response()->json([
                'error' => 'Terjadi kesalahan saat menyimpan paket pengadaan.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * [API ENDPOINT]
     * Mengambil data sebuah paket pengadaan untuk di-edit dan dikirim sebagai JSON.
     */
    public function edit(Pengadaan $pengadaan)
    {
        // Muat relasi + detil aset
        $pengadaan->load([
            'asetHeads.masterUnit',
            'asetHeads.detilSummary',
            'vendors:id,nama',
            'jadwals',
        ]);

        // ID aset & vendor yang sudah dipilih
        $selectedAsetHeadIds = $pengadaan->asetHeads->pluck('id');
        $selectedVendorIds   = $pengadaan->vendors->pluck('id');

        // ==================== ASET HEAD ====================
        // Aset status 3 & belum punya pengadaan_id + aset yang sudah termasuk paket ini
        $availableAsetHeads = AsetHead::where(function ($query) {
            $query->where('status', 3)->whereNull('pengadaan_id');
        })
            ->orWhere(function ($query) use ($pengadaan) {
                $query->where('pengadaan_id', $pengadaan->id);
            })
            ->with(['masterUnit:id,nama_unit', 'detilSummary'])
            ->select('id', 'nama_aset', 'pengadaan_id', 'status', 'master_unit_id')
            ->get();

        // Bentuk JSON aset head (TANPA asumsi total_nilai di DB)
        $availableAsetHeadsJson = $availableAsetHeads->map(function ($a) {
            return [
                'id'        => $a->id,
                'nama_aset' => $a->nama_aset,
                'nama_unit' => $a->masterUnit->nama_unit ?? '-',

                // detil untuk dihitung di FE: jumlah_aset * nilai_perolehan_awal
                'detil_summary' => $a->detilSummary->map(function ($d) {
                    return [
                        'merk'                 => $d->merk,
                        'tipe'                 => $d->tipe,
                        'jumlah_aset'          => $d->jumlah_aset,
                        'nilai_perolehan_awal' => $d->nilai_perolehan_awal,
                        // ❌ TIDAK ADA 'total_nilai' di sini, FE yang hitung
                    ];
                })->values(),
            ];
        })->values();

        // Kalau kamu butuh detil aset yang SUDAH dipilih, bisa pakai pola yang sama:
        $selectedAsetHeadsJson = $pengadaan->asetHeads->map(function ($a) {
            return [
                'id'        => $a->id,
                'nama_aset' => $a->nama_aset,
                'nama_unit' => $a->masterUnit->nama_unit ?? '-',
                'detil_summary' => $a->detilSummary->map(function ($d) {
                    return [
                        'merk'                 => $d->merk,
                        'tipe'                 => $d->tipe,
                        'jumlah_aset'          => $d->jumlah_aset,
                        'nilai_perolehan_awal' => $d->nilai_perolehan_awal,
                    ];
                })->values(),
            ];
        })->values();

        // ==================== VENDOR ====================
        $allVendors = Vendor::where(function ($query) {
            $query->whereDoesntHave('blacklists', function ($subQuery) {
                $subQuery->whereIn('status', [0, 1]);
            });
        })
            ->orWhere(function ($query) use ($selectedVendorIds) {
                $query->whereIn('id', $selectedVendorIds);
            })
            ->orderBy('nama')
            ->select('id', 'nama')
            ->get();

        // ==================== RESPONSE JSON ====================
        return response()->json([
            'pengadaan'              => $pengadaan,
            'selected_aset_head_ids' => $selectedAsetHeadIds,
            'selected_vendor_ids'    => $selectedVendorIds,

            // aset untuk dropdown / list di FE
            'available_aset_heads'   => $availableAsetHeadsJson,

            // opsional: kalau FE mau langsung pakai detil aset yang sudah dipilih
            'selected_aset_heads'    => $selectedAsetHeadsJson,

            'all_vendors'            => $allVendors,
            'kebutuhan_id'           => $pengadaan->master_kebutuhan_id,
            'cara_pengadaan'         => $pengadaan->master_cara_pengadaan_id,
            'status'                 => $pengadaan->status,
            'jadwals'                => $pengadaan->jadwals,
        ]);
    }


    /**
     * Memperbarui data "Paket Pengadaan" di database.
     * Mengembalikan respons JSON.
     */
    public function update(Request $request, Pengadaan $pengadaan)
    {
        $validated = $request->validate([
            'master_kebutuhan_id' => 'required|exists:master_identifikasi_kebutuhan,id',
            'master_cara_pengadaan_id' => 'required|exists:master_cara_pengadaan,id',
            'file_bast' => 'nullable|file|mimes:pdf|max:2048',
            'status' => 'required|integer|in:0,1,2,3,4,5,6', // Diperlukan untuk form edit
            'aset_head_ids' => 'required|array|min:1',
            'aset_head_ids.*' => 'required|integer|exists:aset_head,id',
            'vendor_ids' => 'required|array|min:1',
            'vendor_ids.*' => 'required|integer|exists:vendor,id',

            // Validasi baru untuk jadwal (sama seperti di updateStatus)
            'with_schedule' => 'required|in:0,1',
            'jadwal' => 'nullable|required_if:with_schedule,1|array',
            'jadwal.*.id' => 'nullable|integer',
            'jadwal.*.urutan' => 'required_with:jadwal|integer|min:1',
            'jadwal.*.kegiatan' => 'required_with:jadwal|string|max:255',
            'jadwal.*.timestamp_start' => 'required_with:jadwal|date',
            'jadwal.*.timestamp_end' => 'nullable|date|after_or_equal:jadwal.*.timestamp_start',
        ]);

        DB::beginTransaction();
        try {
            // 1. Update data pengadaan dasar
            $pengadaan->update([
                'master_kebutuhan_id' => $validated['master_kebutuhan_id'],
                'master_cara_pengadaan_id' => $validated['master_cara_pengadaan_id'],
                'status' => $validated['status'],
            ]);

            // 2. Sinkronisasi Vendor
            $pengadaan->vendors()->sync($validated['vendor_ids']);

            // 3. Update AsetHead (Detach & Attach)
            $currentAsetHeadIds = $pengadaan->asetHeads()->pluck('id')->toArray();
            $newAsetHeadIds = $validated['aset_head_ids'];

            // Aset yang dihapus dari paket: Kembalikan status ke 'Disetujui' (3) dan pengadaan_id = null
            $removedAsetIds = array_diff($currentAsetHeadIds, $newAsetHeadIds);
            if (!empty($removedAsetIds)) {
                AsetHead::whereIn('id', $removedAsetIds)->update(['pengadaan_id' => null, 'status' => 3]);
            }

            // Aset yang ditambahkan ke paket: Ubah status ke 'BAST-0' (4) dan set pengadaan_id
            $addedAsetIds = array_diff($newAsetHeadIds, $currentAsetHeadIds);
            if (!empty($addedAsetIds)) {
                AsetHead::whereIn('id', $addedAsetIds)->update(['pengadaan_id' => $pengadaan->id, 'status' => 4]);
            }

            // 4. Kelola file BAST
            if ($request->hasFile('file_bast')) {
                if ($pengadaan->file_bast) {
                    Storage::disk('public')->delete($pengadaan->file_bast);
                }
                $path = $request->file('file_bast')->store('bast_files', 'public');
                $pengadaan->update(['file_bast' => $path]);
            }

            if ($validated['with_schedule'] == '1' && in_array($validated['status'], [3, 4, 5])) {
                $jadwals = $request->input('jadwal', []);
                $submittedIds = [];

                foreach ($jadwals as $item) {
                    if (empty($item['kegiatan']) || empty($item['urutan']) || empty($item['timestamp_start'])) {
                        continue;
                    }

                    $jadwalId = $item['id'] ?? null; // 'id' mungkin tidak ada di template HTML, tambahkan jika perlu

                    $startDate = Carbon::parse($item['timestamp_start'])->startOfDay(); // Set ke 00:00:00
                    $endDate = !empty($item['timestamp_end'])
                        ? Carbon::parse($item['timestamp_end'])->endOfDay() // Set ke 23:59:59
                        : null;

                    $jadwal = JadwalPengadaan::updateOrCreate(
                        [
                            'id' => $jadwalId,
                            'pengadaan_id' => $pengadaan->id
                        ],
                        [
                            'pengadaan_id' => $pengadaan->id,
                            'kegiatan' => $item['kegiatan'],
                            'urutan' => $item['urutan'],
                            'timestamp_start' => $startDate, // Gunakan variabel baru
                            'timestamp_end' => $endDate,     // Gunakan variabel baru
                        ]
                    );

                    $submittedIds[] = $jadwal->id;
                }

                // Hapus jadwal yang dihapus user
                JadwalPengadaan::where('pengadaan_id', $pengadaan->id)
                    ->whereNotIn('id', $submittedIds)
                    ->delete();
            }
            // Jika status diubah *DARI* 3 (Disetujui) menjadi status lain (misal Revisi),
            // hapus semua jadwal terkait.
            elseif ($validated['with_schedule'] == '0' || !in_array($validated['status'], [3, 4, 5])) {
                JadwalPengadaan::where('pengadaan_id', $pengadaan->id)->delete();
            }

            DB::commit();

            // Mengembalikan respons JSON sukses
            return response()->json(['success' => 'Paket Pengadaan berhasil diperbarui.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal memperbarui paket pengadaan: ' . $e->getMessage());

            // Mengembalikan respons JSON error
            return response()->json([
                'error' => 'Terjadi kesalahan saat memperbarui paket pengadaan.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus "Paket Pengadaan" dari database dan membebaskan AsetHead terkait.
     * Mengembalikan respons JSON.
     */
    public function destroy(Pengadaan $pengadaan)
    {
        // Pastikan hanya status tertentu yang boleh dihapus
        if (!in_array($pengadaan->status, [0, 2])) {
            return response()->json([
                'error' => 'Gagal menghapus: Paket ini tidak dalam status "Dibuat" atau "Revisi".'
            ], 422); // 422 Unprocessable Entity
        }

        DB::beginTransaction();
        try {
            // 1. Bebaskan semua AsetHead yang terkait
            AsetHead::where('pengadaan_id', $pengadaan->id)->update([
                'pengadaan_id' => null,
                'status' => 3 // Kembalikan status aset menjadi "Disetujui"
            ]);

            // 2. Lepaskan relasi vendor
            $pengadaan->vendors()->detach();

            // 3. Hapus file BAST jika ada
            if ($pengadaan->file_bast) {
                Storage::disk('public')->delete($pengadaan->file_bast);
            }

            // 4. Hapus paket pengadaan
            $pengadaan->delete();

            DB::commit();

            // 5. Kembalikan respons JSON SUKSES
            return response()->json(['success' => 'Paket Pengadaan berhasil dihapus.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menghapus paket pengadaan: ' . (string) $e); // Log error dengan lebih baik

            // 6. Kembalikan respons JSON ERROR
            return response()->json([
                'error' => 'Terjadi kesalahan server saat menghapus: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Memperbarui status Pengadaan (termasuk upload BAST jika diperlukan).
     * [MODIFIKASI] Sekarang juga menangani update jadwal.
     * Mengembalikan respons JSON.
     */
    public function updateStatus(Request $request, Pengadaan $pengadaan)
    {
        // [PERBAIKAN] Tambahkan validasi untuk 'with_schedule' dan 'jadwal'
        $validated = $request->validate([
            // Validasi lama (sudah benar)
            'status' => 'required|integer|in:0,1,2,3,4,5,6',
            'file_bast' => 'nullable|file|mimes:pdf|max:2048',

            // Validasi input tersembunyi
            'with_schedule' => 'required|in:0,1',

            // Validasi array jadwal, HANYA JIKA with_schedule == 1
            'jadwal' => 'nullable|required_if:with_schedule,1|array',
            'jadwal.*.id' => 'nullable|integer', // ID (jika sudah ada, untuk update)
            'jadwal.*.urutan' => 'required_with:jadwal|integer|min:1',
            'jadwal.*.kegiatan' => 'required_with:jadwal|string|max:255',
            'jadwal.*.timestamp_start' => 'required_with:jadwal|date',
            'jadwal.*.timestamp_end' => 'nullable|date|after_or_equal:jadwal.*.timestamp_start',
        ]);

        DB::beginTransaction();
        try {
            $updateData = ['status' => $validated['status']];

            // 1. Kelola file BAST (Ini sudah benar dari kode lama)
            if ($request->hasFile('file_bast')) {
                // Hapus file lama jika ada
                if ($pengadaan->file_bast) {
                    Storage::disk('public')->delete($pengadaan->file_bast);
                }
                // Simpan file baru
                $path = $request->file('file_bast')->store('bast_files', 'public');
                $updateData['file_bast'] = $path;
            }

            // 2. Update status dan file BAST
            $pengadaan->update($updateData);


            // 3. [PERBAIKAN] LOGIKA SIMPAN JADWAL
            // Kelola Jadwal (HANYA JIKA formnya dikirim: with_schedule == 1)
            // Kita juga cek jika statusnya 3 (Disetujui)
            if ($validated['with_schedule'] == '1' && in_array($validated['status'], [3, 4, 5])) {
                $jadwals = $request->input('jadwal', []);
                $submittedIds = []; // Untuk melacak ID yang dikirim

                foreach ($jadwals as $item) {
                    // Validasi minimal (pastikan baris tidak kosong)
                    if (empty($item['kegiatan']) || empty($item['urutan']) || empty($item['timestamp_start'])) {
                        continue; // Lewati baris yang tidak lengkap
                    }

                    // Ambil ID dari form (bisa null jika baris baru)
                    $jadwalId = $item['id'] ?? null;

                    // updateOrCreate:
                    // 1. Jika $jadwalId ada, dia akan UPDATE baris itu.
                    // 2. Jika $jadwalId null, dia akan CREATE baris baru.
                    $startDate = Carbon::parse($item['timestamp_start'])->startOfDay(); // Set ke 00:00:00
                    $endDate = !empty($item['timestamp_end'])
                        ? Carbon::parse($item['timestamp_end'])->endOfDay() // Set ke 23:59:59
                        : null;

                    $jadwal = JadwalPengadaan::updateOrCreate(
                        [
                            'id' => $jadwalId,
                            'pengadaan_id' => $pengadaan->id
                        ],
                        [
                            'pengadaan_id' => $pengadaan->id,
                            'kegiatan' => $item['kegiatan'],
                            'urutan' => $item['urutan'],
                            'timestamp_start' => $startDate, // Gunakan variabel baru
                            'timestamp_end' => $endDate,     // Gunakan variabel baru
                        ]
                    );

                    // Kumpulkan ID yang berhasil disimpan/diupdate
                    $submittedIds[] = $jadwal->id;
                }

                // 4. [PERBAIKAN] Hapus jadwal yang dihapus user dari form
                // Hapus semua jadwal di 'pengadaan' ini 
                // YANG ID-nya TIDAK ADA di $submittedIds
                JadwalPengadaan::where('pengadaan_id', $pengadaan->id)
                    ->whereNotIn('id', $submittedIds)
                    ->delete();
            }

            // 5. Update status AsetHead terkait (Ini sudah benar dari kode lama)
            // (Tidak perlu diubah)
            if ($validated['status'] == 5 || $validated['status'] == 6) {
                // BAST (5) -> AsetHead status 5 (BAST)
                // Selesai (6) -> AsetHead status 6 (Selesai)
                $newAsetStatus = ($validated['status'] == 5) ? 5 : 6;
                AsetHead::where('pengadaan_id', $pengadaan->id)->update(['status' => $newAsetStatus]);
            }
            // Jika status pengadaan adalah Revisi (2), AsetHead kembali ke status BAST-0 (4)
            elseif ($validated['status'] == 2) {
                AsetHead::where('pengadaan_id', $pengadaan->id)->update(['status' => 4]);
            }


            DB::commit();

            // Mengembalikan respons JSON sukses
            return response()->json(['success' => 'Status Pengadaan berhasil diperbarui.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal memperbarui status pengadaan: ' . $e->getMessage());

            // Mengembalikan respons JSON error
            return response()->json([
                'error' => 'Terjadi kesalahan saat memperbarui status pengadaan.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Searching aset head for select2 dropdown.
     */
    public function searchAsetHead(Request $request)
    {
        $q = $request->q;

        $items = AsetHead::query()
            ->with(['masterUnit', 'detilSummary']) // penting
            ->where('nama_aset', 'like', "%{$q}%")
            ->limit(20)
            ->get();

        return response()->json([
            'data' => $items->map(function ($a) {
                return [
                    'id'        => $a->id,
                    'nama_aset' => $a->nama_aset,
                    'nama_unit' => $a->masterUnit->nama_unit ?? '-',

                    // ---- DETAIL YANG DIPAKAI DI DROPDOWN ----
                    'detil_summary' => $a->detilSummary->map(function ($d) {
                        return [
                            'merk'                  => $d->merk,
                            'tipe'                  => $d->tipe,
                            'jumlah_aset'           => $d->jumlah_aset,
                            'nilai_perolehan_awal'  => $d->nilai_perolehan_awal,
                        ];
                    })->values(),
                ];
            }),
        ]);
    }

    /**
     * API: Ambil dokumen vendor (Bisa Pemenang atau Peserta Lain)
     */
    public function vendorDocs(Request $request, Pengadaan $pengadaan)
    {
        // 1. LOGIKA CEK ROLE (LEMBAGA VS UNIT)
        $activeUnitId = session('active_unit_id');
        $unitPusatId  = config('pengadaan.unit.pusat');
        $isLembaga    = ($activeUnitId == $unitPusatId) || Auth::user()->hasRole('admin');

        // Ambil target vendor (bisa dari request param, atau default ke pemenang)
        $targetVendorId = $request->query('vendor_id') ?? $pengadaan->winner_vendor_id;

        if (!$targetVendorId) {
            return response()->json([
                'status' => false,
                'message' => 'Belum ada vendor yang dipilih.'
            ], 404);
        }

        // 2. VALIDASI AKSES
        if (!$isLembaga) {
            // Jika Operator UNIT (Bukan Lembaga), HANYA boleh lihat dokumen milik Pemenang
            if ($targetVendorId != $pengadaan->winner_vendor_id) {
                return response()->json([
                    'status' => false,
                    'message' => 'Anda hanya dapat melihat dokumen vendor pemenang.'
                ], 403);
            }
        }

        // 3. QUERY DATABASE (Gunakan $targetVendorId, BUKAN winner_vendor_id)
        $berkas = BerkasVendorPengadaan::with(['masterBerkas', 'vendor']) // Load relasi vendor buat ambil nama
            ->where('pengadaan_id', $pengadaan->id)
            ->where('vendor_id', $targetVendorId) // <--- KOREKSI DISINI
            ->get();

        // Mapping Data
        $items = $berkas->map(function ($row) {
            return [
                'jenis_dokumen' => $row->masterBerkas->nama_berkas ?? 'Dokumen Lain',
                'updated_at'    => $row->updated_at->format('d M Y, H:i'),
                'file_url'      => Storage::url($row->link_berkas),
                // (Opsional) bisa kirim nama vendor per item jika perlu
            ];
        });

        // Ambil nama vendor untuk judul modal
        // Coba ambil dari item pertama query (kalau ada file)
        // Kalau kosong (belum upload), cari manual ke tabel Vendor
        $vendorName = 'Vendor';
        if ($berkas->isNotEmpty()) {
            $vendorName = $berkas->first()->vendor->nama ?? 'Vendor';
        } else {
            $v = Vendor::find($targetVendorId);
            if ($v) $vendorName = $v->nama;
        }

        return response()->json([
            'status' => true,
            'vendor_nama' => $vendorName, // <--- KOREKSI DISINI (Dinamis sesuai target)
            'items'  => $items,
        ]);
    }

    /**
     * PROSES SIMPAN PEMENANG
     */
    public function pilihPemenang(Request $request, $pengadaanId)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendor,id',
        ]);

        $pengadaan = Pengadaan::findOrFail($pengadaanId);

        // --- TAMBAHAN: CEK APAKAH VENDOR ADALAH PESERTA ---
        // Cek di tabel pivot (relasi vendors) apakah vendor_id ini terdaftar
        $isPeserta = $pengadaan->vendors()->where('vendor.id', $request->vendor_id)->exists();

        if (!$isPeserta) {
            return response()->json([
                'status' => false,
                'message' => 'Vendor yang dipilih bukan peserta dari pengadaan ini.'
            ], 422); // 422 Unprocessable Entity
        }
        // ---------------------------------------------------

        // UPDATE KOLOM WINNER_VENDOR_ID
        $pengadaan->winner_vendor_id = $request->vendor_id;
        $pengadaan->save();

        return response()->json([
            'status' => true,
            'message' => 'Pemenang berhasil dipilih.'
        ]);
    }
}
