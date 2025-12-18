<?php

namespace App\Http\Controllers;

// MODEL-MODEL
use App\Models\AsetHead;
use App\Models\AsetDetil;
use App\Models\DetilAsetBangunan;
use App\Models\DetilAsetTanah;
use App\Models\MasterUnit;
use App\Models\AsetDetilJalanJaringan;
use App\Models\AsetDetilPeralatanMesin;
use App\Models\AsetDetilAsetTetapLainnya;
use App\Models\AsetDetilKdp;
use App\Models\AsetDetilTakberwujud;

// FACADES & HELPERS
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AsetDetilController extends Controller
{
    /**
     * Menyimpan data AsetDetil baru beserta data spesifiknya (Tanah/Gedung).
     * MENGEMBALIKAN JSON.
     */
    public function store(Request $request)
    {
        // 1. Ambil AsetHead terkait dan tipe asetnya
        $asetHead = AsetHead::with(['masterAsetLv1', 'masterAsetLv5'])->findOrFail($request->aset_head_id);
        $tipeAset = optional($asetHead->masterAsetLv1)->kode;

        // 2. Definisikan aturan validasi dasar (umum)
        $rules = [
            'aset_head_id' => 'required|exists:aset_head,id',
            'merk' => 'required|string|max:255',
            'tipe' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'nilai_perolehan_awal' => 'required|numeric|min:0',
            'kondisi' => 'required|in:B,RR,RB',
            'is_boleh_pinjam' => 'required|boolean',
            'master_unit_id' => 'required|exists:master_unit,id',
            'catatan_pengisi' => 'nullable|string',
            'link_foto_terkini' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'form_type' => 'required|string', // Untuk identifikasi error
        ];

        // 3. Tambahkan aturan validasi spesifik berdasarkan tipe aset
        if ($tipeAset === config('pengadaan.lv1.tanah')) {
            $rules = array_merge($rules, [
                'nomor_sertifikat' => 'required|string|max:255',
                'status_sertifikat' => 'nullable|string|max:255',
                'no_psp' => 'nullable|string|max:255',
                'luas' => 'required|numeric|min:0',
                'penggunaan' => 'nullable|string|max:255',
                'provinsi' => 'nullable|string|max:255',
                'kab_kota' => 'nullable|string|max:255',
                'kecamatan' => 'nullable|string|max:255',
                'kel_desa' => 'nullable|string|max:255',
                'alamat' => 'nullable|string',
                'koordinat' => 'nullable|string|max:255',
                'link_sertifikat' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            ]);
        } elseif ($tipeAset === config('pengadaan.lv1.gedung')) {
            $rules = array_merge($rules, [
                'nama_bangunan' => 'required|string|max:255',
                'type' => 'nullable|string|max:255',
                'luas_bangunan' => 'required|numeric|min:0',
                'jumlah_lantai' => 'required|integer|min:1',
                'tahun_bangun' => 'nullable|digits:4',
                'konstruksi' => 'nullable|string|max:255',
                'no_sk_psp' => 'nullable|string|max:255',
                'tgl_perolehan' => 'nullable|date',
                'umur_ekonomis' => 'nullable|integer|min:0',
                'fungsi' => 'nullable|string|max:255',
                'koordinat' => 'nullable|string|max:255',
            ]);
        } elseif ($tipeAset === config('pengadaan.lv1.peralatan')) {
            $rules = array_merge($rules, [
                'pm_tipe' => 'nullable|string|max:255',
                'tahun_buat' => 'nullable|digits:4',
                'pm_nomor_seri' => 'nullable|string|max:255',
                'pabrikan' => 'nullable|string|max:255',
                'kapasitas' => 'nullable|string|max:255',
                'no_rangka' => 'nullable|string|max:255',
                'no_mesin' => 'nullable|string|max:255',
                'no_polisi' => 'nullable|string|max:255',
                'kapasitas_mesin' => 'nullable|string|max:255',
                'warna' => 'nullable|string|max:100',
                'no_bpkb' => 'nullable|string|max:255',
                'no_stnk' => 'nullable|string|max:255',
                'processor' => 'nullable|string|max:255',
                'ram' => 'nullable|string|max:255',
                'storage' => 'nullable|string|max:255',
                'os' => 'nullable|string|max:255',
                'spesifikasi_teknis' => 'nullable|string',
            ]);
        } elseif ($tipeAset === config('pengadaan.lv1.jalan')) {
            $rules = array_merge($rules, [
                'panjang' => 'nullable|numeric|min:0',
                'lebar' => 'nullable|numeric|min:0',
                'jenis_konstruksi' => 'nullable|string|max:255',
                'jj_kondisi' => 'nullable|string|max:255',
                'tahun_bangun' => 'nullable|digits:4',
            ]);
        } elseif ($tipeAset === config('pengadaan.lv1.atl')) {
            $rules = array_merge($rules, [
                'jenis' => 'nullable|string|max:255',
                'identifikasi_khusus' => 'nullable|string|max:255',
                'pencipta' => 'nullable|string|max:255',
                'tahun_terbit' => 'nullable|digits:4',
                'deskripsi' => 'nullable|string',
            ]);
        } elseif ($tipeAset === config('pengadaan.lv1.kdp')) {
            $rules = array_merge($rules, [
                'nama_proyek' => 'nullable|string|max:255',
                'tahun_anggaran' => 'nullable|digits:4',
                'nilai_kontrak' => 'nullable|numeric|min:0',
                'progres' => 'nullable|numeric|min:0|max:100',
                'kontraktor' => 'nullable|string|max:255',
                'rencana_selesai' => 'nullable|date',
            ]);
        } elseif ($tipeAset === config('pengadaan.lv1.takberwujud')) {
            $rules = array_merge($rules, [
                'tb_jenis' => 'nullable|string|max:255',
                'nomor_registrasi' => 'nullable|string|max:255',
                'pemegang_hak' => 'nullable|string|max:255',
                'masa_berlaku' => 'nullable|date',
                'tb_deskripsi' => 'nullable|string',
            ]);
        }

        // 4. Lakukan validasi
        try {
            $validatedData = $request->validate($rules);
        } catch (ValidationException $e) {
            // MENGEMBALIKAN JSON GAGAL VALIDASI
            Log::warning('Validation failed during asset detail creation: ' . $e->getMessage());
            return response()->json([
                'error' => 'Validasi gagal. Mohon periksa kembali input Anda.',
                'messages' => $e->errors(),
            ], 422); // HTTP 422 Unprocessable Entity
        }

        try {
            // 5. Gunakan Transaction
            DB::transaction(function () use ($validatedData, $request, $asetHead, $tipeAset) {

                // --- Siapkan data untuk tabel aset_detil (umum) ---
                $asetDetilData = [
                    'aset_head_id' => $asetHead->id,
                    'master_aset_lv1_id' => $asetHead->master_aset_lv1_id,
                    'master_aset_lv2_id' => $asetHead->master_aset_lv2_id,
                    'master_aset_lv3_id' => $asetHead->master_aset_lv3_id,
                    'master_aset_lv4_id' => $asetHead->master_aset_lv4_id,
                    'master_aset_lv5_id' => $asetHead->master_aset_lv5_id,
                    'master_unit_id' => $validatedData['master_unit_id'],
                    'nup' => null, // Akan diisi di logic lain atau di-update belakangan
                    'kode_aset' => optional($asetHead->masterAsetLv5)->kode ?? 'KODE_DEFAULT',
                    'merk' => $validatedData['merk'] ?? null,
                    'tipe' => $validatedData['tipe'] ?? null,
                    'serial_number' => $validatedData['serial_number'] ?? null,
                    'nilai_perolehan_awal' => $validatedData['nilai_perolehan_awal'] ?? null,
                    'kondisi' => $validatedData['kondisi'],
                    'is_boleh_pinjam' => $validatedData['is_boleh_pinjam'],
                    'catatan_pengisi' => $validatedData['catatan_pengisi'] ?? null,
                ];

                // Handle upload foto umum jika ada
                if ($request->hasFile('link_foto_terkini')) {
                    $asetDetilData['link_foto_terkini'] = $request->file('link_foto_terkini')->store('aset_fotos', 'public');
                }

                // (A) Buat record AsetDetil (umum)
                $asetDetil = AsetDetil::create($asetDetilData);

                // (B) Buat record spesifik (Gedung/Tanah/dll)
                if ($tipeAset === config('pengadaan.lv1.gedung')) {
                    DetilAsetBangunan::create([
                        'aset_detil_id' => $asetDetil->id,
                        'nama_bangunan' => $validatedData['nama_bangunan'],
                        'type' => $validatedData['type'] ?? null,
                        'luas_bangunan' => $validatedData['luas_bangunan'],
                        'jumlah_lantai' => $validatedData['jumlah_lantai'],
                        'tahun_bangun' => $validatedData['tahun_bangun'] ?? null,
                        'konstruksi' => $validatedData['konstruksi'] ?? null,
                        'no_sk_psp' => $validatedData['no_sk_psp'] ?? null,
                        'tgl_perolehan' => $validatedData['tgl_perolehan'] ?? null,
                        'umur_ekonomis' => $validatedData['umur_ekonomis'] ?? null,
                        'fungsi' => $validatedData['fungsi'] ?? null,
                        'koordinat' => $validatedData['koordinat'] ?? null,
                    ]);
                } elseif ($tipeAset === config('pengadaan.lv1.tanah')) {
                    // Handle upload sertifikat
                    $linkSertifikatPath = null;
                    if ($request->hasFile('link_sertifikat')) {
                        $linkSertifikatPath = $request->file('link_sertifikat')->store('sertifikat_tanah', 'public');
                    }

                    DetilAsetTanah::create([
                        'aset_detil_id' => $asetDetil->id,
                        'nomor_sertifikat' => $validatedData['nomor_sertifikat'],
                        'luas' => $validatedData['luas'],
                        'status_sertifikat' => $validatedData['status_sertifikat'] ?? null,
                        'no_psp' => $validatedData['no_psp'] ?? null,
                        'penggunaan' => $validatedData['penggunaan'] ?? null,
                        'provinsi' => $validatedData['provinsi'] ?? null,
                        'kab_kota' => $validatedData['kab_kota'] ?? null,
                        'kecamatan' => $validatedData['kecamatan'] ?? null,
                        'kel_desa' => $validatedData['kel_desa'] ?? null,
                        'alamat' => $validatedData['alamat'] ?? null,
                        'koordinat' => $validatedData['koordinat'] ?? null,
                        'link_sertifikat' => $linkSertifikatPath,
                    ]);
                } elseif ($tipeAset === config('pengadaan.lv1.peralatan')) {
                    AsetDetilPeralatanMesin::create([
                        'aset_detil_id' => $asetDetil->id,
                        'tipe' => $validatedData['pm_tipe'] ?? null,
                        'tahun_buat' => $validatedData['tahun_buat'] ?? null,
                        'nomor_seri' => $validatedData['pm_nomor_seri'] ?? null,
                        'pabrikan' => $validatedData['pabrikan'] ?? null,
                        'kapasitas' => $validatedData['kapasitas'] ?? null,
                        'no_rangka' => $validatedData['no_rangka'] ?? null,
                        'no_mesin' => $validatedData['no_mesin'] ?? null,
                        'no_polisi' => $validatedData['no_polisi'] ?? null,
                        'kapasitas_mesin' => $validatedData['kapasitas_mesin'] ?? null,
                        'warna' => $validatedData['warna'] ?? null,
                        'no_bpkb' => $validatedData['no_bpkb'] ?? null,
                        'no_stnk' => $validatedData['no_stnk'] ?? null,
                        'processor' => $validatedData['processor'] ?? null,
                        'ram' => $validatedData['ram'] ?? null,
                        'storage' => $validatedData['storage'] ?? null,
                        'os' => $validatedData['os'] ?? null,
                        'spesifikasi_teknis' => $validatedData['spesifikasi_teknis'] ?? null,
                    ]);
                } elseif ($tipeAset === config('pengadaan.lv1.jalan')) {
                    AsetDetilJalanJaringan::create([
                        'aset_detil_id' => $asetDetil->id,
                        'panjang' => $validatedData['panjang'] ?? null,
                        'lebar' => $validatedData['lebar'] ?? null,
                        'jenis_konstruksi' => $validatedData['jenis_konstruksi'] ?? null,
                        'kondisi' => $validatedData['jj_kondisi'] ?? null,
                        'tahun_bangun' => $validatedData['tahun_bangun'] ?? null,
                    ]);
                } elseif ($tipeAset === config('pengadaan.lv1.atl')) {
                    AsetDetilAsetTetapLainnya::create([
                        'aset_detil_id' => $asetDetil->id,
                        'jenis' => $validatedData['jenis'] ?? null,
                        'identifikasi_khusus' => $validatedData['identifikasi_khusus'] ?? null,
                        'pencipta' => $validatedData['pencipta'] ?? null,
                        'tahun_terbit' => $validatedData['tahun_terbit'] ?? null,
                        'deskripsi' => $validatedData['deskripsi'] ?? null,
                    ]);
                } elseif ($tipeAset === config('pengadaan.lv1.kdp')) {
                    AsetDetilKdp::create([
                        'aset_detil_id' => $asetDetil->id,
                        'nama_proyek' => $validatedData['nama_proyek'] ?? null,
                        'tahun_anggaran' => $validatedData['tahun_anggaran'] ?? null,
                        'nilai_kontrak' => $validatedData['nilai_kontrak'] ?? null,
                        'progres' => $validatedData['progres'] ?? null,
                        'kontraktor' => $validatedData['kontraktor'] ?? null,
                        'rencana_selesai' => $validatedData['rencana_selesai'] ?? null,
                    ]);
                } elseif ($tipeAset === config('pengadaan.lv1.takberwujud')) {
                    AsetDetilTakberwujud::create([
                        'aset_detil_id' => $asetDetil->id,
                        'jenis' => $validatedData['tb_jenis'] ?? null,
                        'nomor_registrasi' => $validatedData['nomor_registrasi'] ?? null,
                        'pemegang_hak' => $validatedData['pemegang_hak'] ?? null,
                        'masa_berlaku' => $validatedData['masa_berlaku'] ?? null,
                        'deskripsi' => $validatedData['tb_deskripsi'] ?? null,
                    ]);
                }

                // (C) Update jumlah di head
                $asetHead->increment('jumlah');
            }); // Akhir Transaction

            // MENGEMBALIKAN JSON SUKSES
            return response()->json([
                'success' => 'Berhasil menambahkan 1 detail aset baru.',
                'aset_head_id' => $request->aset_head_id
            ], 201); // HTTP 201 Created
        } catch (\Exception $e) {
            Log::error('Error storing asset detail: ' . $e->getMessage());
            // MENGEMBALIKAN JSON GAGAL
            return response()->json([
                'error' => 'Gagal menyimpan data detail. Silakan coba lagi.',
                'message' => $e->getMessage()
            ], 500); // HTTP 500 Internal Server Error
        }
    }

    public function edit(AsetDetil $asetDetil) // Laravel Model Binding otomatis menemukan data
    {
        // Eager load semua relasi spesifik yang mungkin dibutuhkan untuk mengisi form edit
        $asetDetil->load([
            'masterUnit',
            'detailTanah',
            'detailBangunan',
            'detailJalanJaringan',
            'detailPeralatanMesin',
            'detailAsetTetapLainnya',
            'detailKdp',
            'detailTakberwujud',
        ]);

        // Kembalikan data sebagai JSON
        return response()->json([
            'success' => true,
            'data' => $asetDetil,
            // Optional: Anda bisa mengirim tipe aset LV1 untuk memudahkan JS
            'tipeAset' => optional($asetDetil->asetHead->masterAsetLv1)->kode,
        ]);
    }

    /**
     * Memperbarui AsetDetil.
     * MENGEMBALIKAN JSON.
     */
    public function update(Request $request, AsetDetil $asetDetil)
    {
        $asetHead = $asetDetil->asetHead->load('masterAsetLv1');
        $tipeAset = optional($asetHead->masterAsetLv1)->kode;

        // 1. Definisikan aturan validasi dasar (umum)
        $rulesUmum = [
            'merk' => 'nullable|string|max:255',
            'tipe' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'nilai_perolehan_awal' => 'nullable|numeric|min:0',
            'kondisi' => 'required|in:B,RR,RB',
            'is_boleh_pinjam' => 'required|boolean',
            'master_unit_id' => 'required|exists:master_unit,id',
            'catatan_pengisi' => 'nullable|string',
            'link_foto_terkini' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];

        $rulesSpesifik = [];
        // 2. Tambahkan aturan validasi spesifik berdasarkan tipe aset
        if ($tipeAset === config('pengadaan.lv1.tanah')) {
            $rulesSpesifik = [
                'nomor_sertifikat' => 'required|string|max:255',
                'status_sertifikat' => 'nullable|string|max:255',
                'no_psp' => 'nullable|string|max:255',
                'luas' => 'required|numeric|min:0',
                'penggunaan' => 'nullable|string|max:255',
                'provinsi' => 'nullable|string|max:255',
                'kab_kota' => 'nullable|string|max:255',
                'kecamatan' => 'nullable|string|max:255',
                'kel_desa' => 'nullable|string|max:255',
                'alamat' => 'nullable|string',
                'koordinat' => 'nullable|string|max:255',
                'link_sertifikat' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            ];
        } elseif ($tipeAset === config('pengadaan.lv1.gedung')) {
            $rulesSpesifik = [
                'nama_bangunan' => 'required|string|max:255',
                'type' => 'nullable|string|max:255',
                'luas_bangunan' => 'required|numeric|min:0',
                'jumlah_lantai' => 'required|integer|min:1',
                'tahun_bangun' => 'nullable|digits:4',
                'konstruksi' => 'nullable|string|max:255',
                'no_sk_psp' => 'nullable|string|max:255',
                'tgl_perolehan' => 'nullable|date',
                'umur_ekonomis' => 'nullable|integer|min:0',
                'fungsi' => 'nullable|string|max:255',
                'koordinat' => 'nullable|string|max:255',
            ];
        } elseif ($tipeAset === config('pengadaan.lv1.peralatan')) {
            $rulesSpesifik = [
                'pm_tipe' => 'nullable|string|max:255',
                'tahun_buat' => 'nullable|digits:4',
                'pm_nomor_seri' => 'nullable|string|max:255',
                'pabrikan' => 'nullable|string|max:255',
                'kapasitas' => 'nullable|string|max:255',
                'no_rangka' => 'nullable|string|max:255',
                'no_mesin' => 'nullable|string|max:255',
                'no_polisi' => 'nullable|string|max:255',
                'kapasitas_mesin' => 'nullable|string|max:255',
                'warna' => 'nullable|string|max:100',
                'no_bpkb' => 'nullable|string|max:255',
                'no_stnk' => 'nullable|string|max:255',
                'processor' => 'nullable|string|max:255',
                'ram' => 'nullable|string|max:255',
                'storage' => 'nullable|string|max:255',
                'os' => 'nullable|string|max:255',
                'spesifikasi_teknis' => 'nullable|string',
            ];
        } elseif ($tipeAset === config('pengadaan.lv1.jalan')) {
            $rulesSpesifik = [
                'panjang' => 'nullable|numeric|min:0',
                'lebar' => 'nullable|numeric|min:0',
                'jenis_konstruksi' => 'nullable|string|max:255',
                'jj_kondisi' => 'nullable|string|max:50',
                'tahun_bangun' => 'nullable|digits:4',
            ];
        } elseif ($tipeAset === config('pengadaan.lv1.atl')) {
            $rulesSpesifik = [
                'jenis' => 'nullable|string|max:255',
                'identifikasi_khusus' => 'nullable|string|max:255',
                'pencipta' => 'nullable|string|max:255',
                'tahun_terbit' => 'nullable|digits:4',
                'deskripsi' => 'nullable|string',
            ];
        } elseif ($tipeAset === config('pengadaan.lv1.kdp')) {
            $rulesSpesifik = [
                'nama_proyek' => 'nullable|string|max:255',
                'tahun_anggaran' => 'nullable|digits:4',
                'nilai_kontrak' => 'nullable|numeric|min:0',
                'progres' => 'nullable|numeric|min:0|max:100',
                'kontraktor' => 'nullable|string|max:255',
                'rencana_selesai' => 'nullable|date',
            ];
        } elseif ($tipeAset === config('pengadaan.lv1.takberwujud')) {
            $rulesSpesifik = [
                'tb_jenis' => 'nullable|string|max:255',
                'nomor_registrasi' => 'nullable|string|max:255',
                'pemegang_hak' => 'nullable|string|max:255',
                'masa_berlaku' => 'nullable|date',
                'tb_deskripsi' => 'nullable|string',
            ];
        }

        // 3. Gabungkan aturan dan siapkan data untuk validasi dengan prefix 'edit_'
        $allRules = $rulesUmum + $rulesSpesifik;
        $prefixedRules = [];
        $validated = [];
        $validatedSpesifik = [];
        $prefix = 'edit_';

        foreach ($allRules as $key => $rule) {
            $prefixedKey = $prefix . $key;
            $prefixedRules[$prefixedKey] = $rule;

            if ($request->has($prefixedKey) || $request->hasFile($prefixedKey)) {
                $value = $request->hasFile($prefixedKey) ? $request->file($prefixedKey) : $request->input($prefixedKey);

                if (array_key_exists($key, $rulesUmum)) {
                    $validated[$key] = $value;
                } elseif (array_key_exists($key, $rulesSpesifik)) {
                    $validatedSpesifik[$key] = $value;
                }
            }
        }

        // 4. Lakukan Validasi
        try {
            $request->validate($prefixedRules);
        } catch (ValidationException $e) {
            // MENGEMBALIKAN JSON GAGAL VALIDASI
            Log::warning('Validation failed during asset detail update: ' . $e->getMessage());
            return response()->json([
                'error' => 'Validasi gagal saat update.',
                'messages' => $e->errors(),
                'aset_detil_id' => $asetDetil->id
            ], 422); // HTTP 422 Unprocessable Entity
        }

        try {
            DB::transaction(function () use ($validated, $validatedSpesifik, $request, $asetDetil, $tipeAset, $prefix) {
                // 5. Handle update foto umum
                if ($request->hasFile($prefix . 'link_foto_terkini')) {
                    if ($asetDetil->link_foto_terkini) {
                        Storage::disk('public')->delete($asetDetil->link_foto_terkini);
                    }
                    $path = $request->file($prefix . 'link_foto_terkini')->store('aset_photos', 'public');
                    $validated['link_foto_terkini'] = $path;
                }

                // Update data umum
                $asetDetil->update($validated);

                // 6. Update atau buat data spesifik
                if ($tipeAset === config('pengadaan.lv1.tanah')) {
                    $detailTanah = $asetDetil->detailTanah ?? new DetilAsetTanah(['aset_detil_id' => $asetDetil->id]);
                    if ($request->hasFile($prefix . 'link_sertifikat')) {
                        if ($detailTanah->link_sertifikat) {
                            Storage::disk('public')->delete($detailTanah->link_sertifikat);
                        }
                        $path = $request->file($prefix . 'link_sertifikat')->store('aset_sertifikat', 'public');
                        $validatedSpesifik['link_sertifikat'] = $path;
                    }
                    $detailTanah->fill($validatedSpesifik);
                    $detailTanah->save();
                } elseif ($tipeAset === config('pengadaan.lv1.gedung')) {
                    $detailGedung = $asetDetil->detailGedung ?? new DetilAsetBangunan(['aset_detil_id' => $asetDetil->id]);
                    $detailGedung->fill($validatedSpesifik);
                    $detailGedung->save();
                } elseif ($tipeAset === config('pengadaan.lv1.peralatan')) {
                    // Remap
                    $validatedSpesifik['tipe'] = $validatedSpesifik['pm_tipe'] ?? null;
                    $validatedSpesifik['nomor_seri'] = $validatedSpesifik['pm_nomor_seri'] ?? null;
                    unset($validatedSpesifik['pm_tipe'], $validatedSpesifik['pm_nomor_seri']);

                    $detailPM = $asetDetil->detailPeralatanMesin ?? new AsetDetilPeralatanMesin(['aset_detil_id' => $asetDetil->id]);
                    $detailPM->fill($validatedSpesifik);
                    $detailPM->save();
                } elseif ($tipeAset === config('pengadaan.lv1.jalan')) {
                    $validatedSpesifik['kondisi'] = $validatedSpesifik['jj_kondisi'] ?? null;
                    unset($validatedSpesifik['jj_kondisi']);

                    $detailJJ = $asetDetil->detailJalanJaringan ?? new AsetDetilJalanJaringan(['aset_detil_id' => $asetDetil->id]);
                    $detailJJ->fill($validatedSpesifik);
                    $detailJJ->save();
                } elseif ($tipeAset === config('pengadaan.lv1.atl')) {
                    $detailLainnya = $asetDetil->detailAsetTetapLainnya ?? new AsetDetilAsetTetapLainnya(['aset_detil_id' => $asetDetil->id]);
                    $detailLainnya->fill($validatedSpesifik);
                    $detailLainnya->save();
                } elseif ($tipeAset === config('pengadaan.lv1.kdp')) {
                    $detailKDP = $asetDetil->detailKdp ?? new AsetDetilKdp(['aset_detil_id' => $asetDetil->id]);
                    $detailKDP->fill($validatedSpesifik);
                    $detailKDP->save();
                } elseif ($tipeAset === config('pengadaan.lv1.takberwujud')) {
                    // Remap
                    $validatedSpesifik['jenis'] = $validatedSpesifik['tb_jenis'] ?? null;
                    $validatedSpesifik['deskripsi'] = $validatedSpesifik['tb_deskripsi'] ?? null;
                    unset($validatedSpesifik['tb_jenis'], $validatedSpesifik['tb_deskripsi']);

                    $detailTB = $asetDetil->detailTakberwujud ?? new AsetDetilTakberwujud(['aset_detil_id' => $asetDetil->id]);
                    $detailTB->fill($validatedSpesifik);
                    $detailTB->save();
                }
            });

            // MENGEMBALIKAN JSON SUKSES
            return response()->json([
                'success' => 'Data detil aset berhasil diperbarui.',
                'aset_head_id' => $asetDetil->aset_head_id
            ]); // HTTP 200 OK (default)

        } catch (\Exception $e) {
            Log::error('Error updating asset detail: ' . $e->getMessage());
            // MENGEMBALIKAN JSON GAGAL
            return response()->json([
                'error' => 'Gagal memperbarui data detail. Silakan coba lagi.',
                'message' => $e->getMessage()
            ], 500); // HTTP 500 Internal Server Error
        }
    }

    /**
     * Memperbarui beberapa AsetDetil secara massal (Bulk Update).
     * MENGEMBALIKAN JSON.
     */
    public function bulkUpdate(Request $request)
    {
        // 1. Validasi awal
        try {
            $request->validate([
                'ids' => 'required|array|min:1',
                'ids.*' => 'integer|exists:aset_detil,id',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validasi gagal pada ID aset. Setidaknya 1 ID harus valid.',
                'messages' => $e->errors(),
            ], 422);
        }

        $ids = $request->input('ids');

        // Definisikan callback filter:
        $filterCallback = fn($value) => $value !== null && $value !== '';

        DB::beginTransaction();
        try {
            // 2. Tentukan Tipe Aset (Gedung/Tanah/Lainnya)
            $firstDetil = AsetDetil::with('asetHead.masterAsetLv1')->find($ids[0]);

            if (!$firstDetil || !$firstDetil->asetHead || !$firstDetil->asetHead->masterAsetLv1) {
                throw new \Exception('Gagal mengidentifikasi tipe aset dari data yang dipilih.');
            }

            $tipeAset = $firstDetil->asetHead->masterAsetLv1->kode;
            $asetHeadId = $firstDetil->aset_head_id;

            // 3. Proses Update Data Umum (Tabel: aset_detil)
            $dataUmum = array_filter($request->only(['merk', 'tipe', 'kondisi', 'is_boleh_pinjam', 'nilai_perolehan_awal', 'master_unit_id']), $filterCallback);

            if (!empty($dataUmum)) {
                AsetDetil::whereIn('id', $ids)->update($dataUmum);
            }

            // 4. Proses Update Data Spesifik
            if ($tipeAset === config('pengadaan.lv1.gedung')) {
                $dataGedung = array_filter($request->only(['type', 'luas_bangunan', 'jumlah_lantai', 'tahun_bangun', 'konstruksi', 'tgl_perolehan', 'umur_ekonomis', 'fungsi']), $filterCallback);

                if (!empty($dataGedung)) {
                    DetilAsetBangunan::whereIn('aset_detil_id', $ids)->update($dataGedung);
                }
            } elseif ($tipeAset === config('pengadaan.lv1.tanah')) {
                $dataTanah = array_filter($request->only(['status_sertifikat', 'no_psp', 'luas', 'penggunaan', 'provinsi', 'kab_kota', 'kecamatan', 'kel_desa', 'alamat']), $filterCallback);

                if (!empty($dataTanah)) {
                    DetilAsetTanah::whereIn('aset_detil_id', $ids)->update($dataTanah);
                }
            } elseif ($tipeAset === config('pengadaan.lv1.peralatan')) {
                $dataPeralatan = array_filter($request->only(['tipe', 'tahun_buat', 'nomor_seri', 'pabrikan', 'kapasitas', 'processor', 'ram', 'storage', 'os', 'spesifikasi_teknis']), $filterCallback);

                if (!empty($dataPeralatan)) {
                    AsetDetilPeralatanMesin::whereIn('aset_detil_id', $ids)->update($dataPeralatan);
                }
            } elseif ($tipeAset === config('pengadaan.lv1.jalan')) {
                $dataJalan = array_filter($request->only(['panjang', 'lebar', 'jenis_konstruksi', 'kondisi', 'tahun_bangun']), $filterCallback);

                // Tambahan mapping untuk 'jj_kondisi' yang mungkin dikirim dari frontend
                $kondisiSpesifik = $request->input('jj_kondisi');
                if ($kondisiSpesifik !== null && $kondisiSpesifik !== '') {
                    $dataJalan['kondisi'] = $kondisiSpesifik;
                }

                if (!empty($dataJalan)) {
                    AsetDetilJalanJaringan::whereIn('aset_detil_id', $ids)->update($dataJalan);
                }
            } elseif ($tipeAset === config('pengadaan.lv1.atl')) {
                $dataLainnya = array_filter($request->only(['jenis', 'identifikasi_khusus', 'pencipta', 'tahun_terbit', 'deskripsi']), $filterCallback);

                if (!empty($dataLainnya)) {
                    AsetDetilAsetTetapLainnya::whereIn('aset_detil_id', $ids)->update($dataLainnya);
                }
            } elseif ($tipeAset === config('pengadaan.lv1.kdp')) {
                $dataKDP = array_filter($request->only(['nama_proyek', 'tahun_anggaran', 'progres', 'kontraktor', 'rencana_selesai']), $filterCallback);

                if (!empty($dataKDP)) {
                    AsetDetilKdp::whereIn('aset_detil_id', $ids)->update($dataKDP);
                }
            } elseif ($tipeAset === config('pengadaan.lv1.takberwujud')) {
                // Catatan: Asumsi input di modal bulk-edit menggunakan nama kolom asli (bukan 'tb_jenis')
                $dataTB = array_filter($request->only(['jenis', 'nomor_registrasi', 'pemegang_hak', 'masa_berlaku', 'deskripsi']), $filterCallback);

                if (!empty($dataTB)) {
                    AsetDetilTakberwujud::whereIn('aset_detil_id', $ids)->update($dataTB);
                }
            }

            // 5. Jika semua berhasil
            DB::commit();

            // MENGEMBALIKAN JSON SUKSES
            return response()->json([
                'success' => 'Berhasil memperbarui ' . count($ids) . ' item aset secara massal.',
                'aset_head_id' => $asetHeadId
            ]); // HTTP 200 OK (default)

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error on bulk update asset detail: ' . $e->getMessage());

            // MENGEMBALIKAN JSON GAGAL
            return response()->json([
                'error' => 'Gagal memperbarui data secara massal. Silakan coba lagi.',
                'message' => $e->getMessage()
            ], 500); // HTTP 500 Internal Server Error
        }
    }
}
