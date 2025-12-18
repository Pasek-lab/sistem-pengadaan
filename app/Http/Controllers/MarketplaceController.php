<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // Tambahkan ini jika menggunakan Storage::url di controller (opsional)

// MODEL MARKETPLACE & PENGADAAN
use App\Models\MarketplaceProduk;
use App\Models\MarketplaceKategori;
use App\Models\Vendor;
use App\Models\Pengadaan;
use App\Models\MasterIdentifikasiKebutuhan;
use App\Models\MasterCaraPengadaan;

// MODEL ASET
use App\Models\AsetHead;
use App\Models\AsetDetil;
use App\Models\DetilAsetBangunan;
use App\Models\DetilAsetTanah;
use App\Models\AsetDetilJalanJaringan;
use App\Models\AsetDetilPeralatanMesin;
use App\Models\AsetDetilAsetTetapLainnya;
use App\Models\AsetDetilKdp;
use App\Models\AsetDetilTakberwujud;
use App\Models\MasterAsetLv5;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q', '');
        $selectedKategori = $request->input('kategori', '');
        $selectedVendor = $request->input('vendor', '');

        // Ambil data produk ASLI dari database
        $query = MarketplaceProduk::with(['kategori', 'vendor'])
            ->whereNotNull('vendor_id')
            ->latest();

        // Filter Pencarian
        $query->when($q, function ($qBuilder) use ($q) {
            $qBuilder->where(function ($sub) use ($q) {
                $sub->where('nama', 'LIKE', "%{$q}%")
                    ->orWhere('merk', 'LIKE', "%{$q}%")
                    ->orWhere('tipe', 'LIKE', "%{$q}%")
                    ->orWhere('deskripsi', 'LIKE', "%{$q}%");
            });
        });

        // Filter Kategori
        $query->when($selectedKategori, function ($qBuilder) use ($selectedKategori) {
            $qBuilder->whereHas('kategori', function ($sub) use ($selectedKategori) {
                $sub->where('nama', $selectedKategori);
            });
        });

        // Filter Vendor
        $query->when($selectedVendor, function ($qBuilder) use ($selectedVendor) {
            $qBuilder->whereHas('vendor', function ($sub) use ($selectedVendor) {
                $sub->where('nama', $selectedVendor);
            });
        });

        $daftarKategori = MarketplaceKategori::whereHas('produks')->orderBy('nama')->pluck('nama')->unique();
        $daftarVendor = Vendor::whereHas('marketplaceProduks')->orderBy('nama')->pluck('nama')->unique();

        $produk = $query->paginate(12)->withQueryString();

        return view('marketplace.index', compact(
            'produk',
            'q',
            'selectedKategori',
            'selectedVendor',
            'daftarKategori',
            'daftarVendor'
        ));
    }

    public function show($slug)
    {
        // 1. Ambil detail produk (Object)
        $item = MarketplaceProduk::with(['kategori', 'vendor'])
            ->where('slug', $slug)
            ->firstOrFail();

        // 2. Ambil produk serupa
        $others = MarketplaceProduk::with(['kategori', 'vendor'])
            ->where('marketplace_kategori_id', $item->marketplace_kategori_id) // Kategori sama
            ->where('id', '!=', $item->id) // Bukan produk yang sedang dilihat
            ->latest()
            ->take(4)
            ->get();

        // 3. Helper Rupiah
        $rupiah = function ($angka) {
            return 'Rp ' . number_format($angka, 0, ',', '.');
        };

        return view('marketplace.show', compact('item', 'others', 'rupiah'));
    }

    // 1. MASUKKAN KE DAFTAR KEBUTUHAN (SESSION)
    public function addToNeeds(Request $request, string $slug)
    {
        $item = MarketplaceProduk::with('vendor')->where('slug', $slug)->firstOrFail();

        $qtyRequested = (int) $request->input('qty', 1);

        if ($item->stok < $qtyRequested) {
            return back()->with('error', "Stok tidak mencukupi. Tersisa: {$item->stok} {$item->satuan}");
        }

        // Ambil keranjang saat ini
        $needs = collect(session('marketplace_needs', []));

        // Cek duplicate
        if (!$needs->contains('slug', $slug)) {
            $needs->push([
                'slug'   => $item->slug,
                'id'     => $item->id, // Penting disimpan untuk tracking
                'nama'   => $item->nama,
                'harga'  => $item->harga,
                'gambar' => $item->gambar,
                'vendor' => $item->vendor->nama ?? '-',
                'qty'    => $qtyRequested,
                'satuan' => $item->satuan,
            ]);
        } else {
            // [OPSIONAL] Logic update qty jika sudah ada bisa ditambahkan di sini
        }

        session(['marketplace_needs' => $needs->all()]);

        return redirect()->route('marketplace.needs.index')
            ->with('success', 'Produk berhasil masuk daftar kebutuhan.');
    }

    // 2. LIHAT DAFTAR KEBUTUHAN (HALAMAN CART)
    public function needsIndex()
    {
        $needs = collect(session('marketplace_needs', []));

        // Helper Rupiah
        $rupiah = function ($angka) {
            return 'Rp ' . number_format($angka, 0, ',', '.');
        };

        // --- DATA UNTUK MODAL CHECKOUT ---
        $identifikasiKebutuhans = MasterIdentifikasiKebutuhan::orderBy('penjelasan')->get();
        $caraPengadaans = MasterCaraPengadaan::orderBy('penjelasan')->get();

        // Cari default 'Marketplace' atau 'E-Purchasing'
        $defaultCara = $caraPengadaans->filter(function ($item) {
            return stripos($item->penjelasan, 'Marketplace') !== false || stripos($item->penjelasan, 'E-Purchasing') !== false;
        })->first();

        // Opsi Statis Sumber Aset
        $sumberAsetOptions = [
            'PNBP/BLU',
            'RM BOPTN',
            'RM'
        ];

        return view('marketplace.needs', compact('needs', 'rupiah', 'identifikasiKebutuhans', 'caraPengadaans', 'defaultCara', 'sumberAsetOptions'));
    }

    // 3. CHECKOUT (SIMPAN KE PENGADAAN + ASET HEAD + DETIL)
    public function checkoutNeeds(Request $request)
    {
        $needs = collect(session('marketplace_needs', []));

        if ($needs->isEmpty()) {
            return back()->with('error', 'Daftar kebutuhan kosong.');
        }

        $request->validate([
            'master_kebutuhan_id' => 'required|exists:master_identifikasi_kebutuhan,id',
            'master_cara_pengadaan_id' => 'required|exists:master_cara_pengadaan,id',
            'sumber_aset' => 'required|in:PNBP/BLU,RM BOPTN,RM',
        ], [
            'master_kebutuhan_id.required' => 'Wajib memilih Identifikasi Kebutuhan.',
            'master_cara_pengadaan_id.required' => 'Wajib memilih Cara Pengadaan.',
            'sumber_aset.required' => 'Wajib memilih Sumber Aset.',
            'sumber_aset.in' => 'Pilihan Sumber Aset tidak valid.',
        ]);

        // Ambil Unit ID dari Session
        $activeUnitId = session('active_unit_id');

        if (!$activeUnitId) {
            return back()->with('error', 'Sesi Unit berakhir atau belum dipilih. Silakan pilih Role/Unit ulang di Dashboard.');
        }

        DB::beginTransaction();
        try {
            $now = now();

            // --- 1. BUAT DATA PENGADAAN ---
            $pengadaan = Pengadaan::create([
                'master_kebutuhan_id'      => $request->master_kebutuhan_id,
                'master_cara_pengadaan_id' => $request->master_cara_pengadaan_id,
                'status'                   => 0,
                'winner_vendor_id'         => null,
                'file_bast'                => null,
                'created_at'               => $now,
                'updated_at'               => $now,
            ]);

            $listVendorIds = []; // Untuk menampung vendor unik

            foreach ($needs as $itemSession) {
                // Ambil Data Produk + Relasi Penting
                $produk = MarketplaceProduk::with(['kategori.masterAsetLv1', 'vendor'])
                    ->lockForUpdate()
                    ->find($itemSession['id']);

                if (!$produk) continue;

                if ($produk->stok < $itemSession['qty']) {
                    throw new \Exception("Gagal Checkout: Stok produk '{$produk->nama}' tidak mencukupi. Sisa: {$produk->stok}.");
                }

                // Simpan ID Vendor
                if ($produk->vendor_id) {
                    $listVendorIds[] = $produk->vendor_id;
                }

                $kategori = $produk->kategori;

                // Validasi Safety Kategori Mapping
                if (!$kategori || !$kategori->master_aset_lv1_id) {
                    throw new \Exception("Produk '{$produk->nama}' kategori belum dimapping ke Master Aset. Hubungi Admin.");
                }

                // 2. Tentukan Kode Aset Base (Ambil dari Lv5 jika ada)
                $kodeAsetBase = 'KODE_DEFAULT';
                if ($kategori->master_aset_lv5_id) {
                    $lv5 = MasterAsetLv5::find($kategori->master_aset_lv5_id);
                    if ($lv5) $kodeAsetBase = $lv5->kode;
                }

                // --- 3. SIMPAN ASET HEAD (LINK KE PENGADAAN) ---
                $asetHead = AsetHead::create([
                    'pengadaan_id'         => $pengadaan->id, // <--- Relasi ke Pengadaan
                    'nama_aset'            => $kategori->nama,
                    'jumlah'               => $itemSession['qty'],
                    'tahun_aset'           => date('Y'),
                    'sumber_aset'          => $request->sumber_aset, // <--- Input User
                    'keterangan'           => 'Pembelian Marketplace. Vendor: ' . ($produk->vendor->nama ?? '-'),
                    'link_foto_awal'       => $produk->gambar,
                    'status'               => 3, // Status: Disetujui/Proses
                    'is_boleh_pinjam'      => 0, // Default: Tidak Boleh
                    'master_unit_id'       => $activeUnitId,
                    'master_aset_lv1_id'   => $kategori->master_aset_lv1_id,
                    'master_aset_lv2_id'   => $kategori->master_aset_lv2_id,
                    'master_aset_lv3_id'   => $kategori->master_aset_lv3_id,
                    'master_aset_lv4_id'   => $kategori->master_aset_lv4_id,
                    'master_aset_lv5_id'   => $kategori->master_aset_lv5_id,
                ]);

                // 4. SIAPKAN TEMPLATE ASET DETIL
                $templateDetil = [
                    'aset_head_id'         => $asetHead->id,
                    'master_unit_id'       => $activeUnitId,
                    'master_aset_lv1_id'   => $asetHead->master_aset_lv1_id,
                    'master_aset_lv2_id'   => $asetHead->master_aset_lv2_id,
                    'master_aset_lv3_id'   => $asetHead->master_aset_lv3_id,
                    'master_aset_lv4_id'   => $asetHead->master_aset_lv4_id,
                    'master_aset_lv5_id'   => $asetHead->master_aset_lv5_id,
                    'kode_aset'            => $kodeAsetBase,
                    'merk'                 => $produk->merk,
                    'tipe'                 => $produk->tipe,
                    'nilai_perolehan_awal' => $produk->harga,
                    'kondisi'              => 'B', // B = Baik
                    'is_boleh_pinjam'      => 0,
                    'nup'                  => null,
                    'catatan_pengisi'      => 'Pembelian Marketplace. Vendor: ' . ($produk->vendor->nama ?? '-'),
                    'created_at'           => $now,
                    'updated_at'           => $now,
                ];

                // 5. LOOPING CREATE DETIL
                $itemsToCreate = [];
                for ($i = 0; $i < $asetHead->jumlah; $i++) {
                    $itemsToCreate[] = $templateDetil;
                }

                AsetDetil::insert($itemsToCreate);

                // 6. AMBIL ID DETIL YANG BARU DIBUAT
                $createdDetilIds = AsetDetil::where('aset_head_id', $asetHead->id)
                    ->orderBy('id', 'asc')
                    ->pluck('id');

                // 7. INSERT TABEL SPESIFIK (Sesuai Tipe Aset Lv1)
                $tipeAsetHead = optional($kategori->masterAsetLv1)->kode;

                if ($tipeAsetHead === config('pengadaan.lv1.gedung')) {
                    $gedungData = [];
                    foreach ($createdDetilIds as $detilId) {
                        $gedungData[] = ['aset_detil_id' => $detilId, 'created_at' => $now, 'updated_at' => $now];
                    }
                    if ($gedungData) DetilAsetBangunan::insert($gedungData);
                } elseif ($tipeAsetHead === config('pengadaan.lv1.tanah')) {
                    $tanahData = [];
                    foreach ($createdDetilIds as $detilId) {
                        $tanahData[] = ['aset_detil_id' => $detilId, 'created_at' => $now, 'updated_at' => $now];
                    }
                    if ($tanahData) DetilAsetTanah::insert($tanahData);
                } elseif ($tipeAsetHead === config('pengadaan.lv1.peralatan')) {
                    $peralatanData = [];
                    foreach ($createdDetilIds as $detilId) {
                        $peralatanData[] = ['aset_detil_id' => $detilId, 'created_at' => $now, 'updated_at' => $now];
                    }
                    if ($peralatanData) AsetDetilPeralatanMesin::insert($peralatanData);
                } elseif ($tipeAsetHead === config('pengadaan.lv1.jalan')) {
                    $jalanData = [];
                    foreach ($createdDetilIds as $detilId) {
                        $jalanData[] = ['aset_detil_id' => $detilId, 'created_at' => $now, 'updated_at' => $now];
                    }
                    if ($jalanData) AsetDetilJalanJaringan::insert($jalanData);
                } elseif ($tipeAsetHead === config('pengadaan.lv1.atl')) {
                    $atlData = [];
                    foreach ($createdDetilIds as $detilId) {
                        $atlData[] = ['aset_detil_id' => $detilId, 'created_at' => $now, 'updated_at' => $now];
                    }
                    if ($atlData) AsetDetilAsetTetapLainnya::insert($atlData);
                } elseif ($tipeAsetHead === config('pengadaan.lv1.kdp')) {
                    $kdpData = [];
                    foreach ($createdDetilIds as $detilId) {
                        $kdpData[] = ['aset_detil_id' => $detilId, 'created_at' => $now, 'updated_at' => $now];
                    }
                    if ($kdpData) AsetDetilKdp::insert($kdpData);
                } elseif ($tipeAsetHead === config('pengadaan.lv1.takberwujud')) {
                    $tbwData = [];
                    foreach ($createdDetilIds as $detilId) {
                        $tbwData[] = ['aset_detil_id' => $detilId, 'created_at' => $now, 'updated_at' => $now];
                    }
                    if ($tbwData) AsetDetilTakberwujud::insert($tbwData);
                }

                // Kurangi Stok Produk
                $produk->decrement('stok', $itemSession['qty']);
            }

            // --- 6. SYNC PESERTA VENDOR KE PENGADAAN ---
            if (!empty($listVendorIds)) {
                $pengadaan->vendors()->sync(array_unique($listVendorIds));
            }

            session()->forget('marketplace_needs');
            DB::commit();

            // Redirect ke Halaman Pengadaan
            return redirect()->route('pengadaans.index')
                ->with('success', 'Pengajuan Marketplace berhasil! Paket pengadaan telah dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal proses checkout: ' . $e->getMessage());
        }
    }

    public function toggleCompare(Request $request)
    {
        $id = (int)$request->input('id');
        $item = MarketplaceProduk::with(['kategori', 'vendor'])->find($id);

        if (!$item) return back();

        $compare = collect(session('marketplace_compare', []));

        if ($compare->contains('id', $id)) {
            $compare = $compare->reject(fn($x) => $x['id'] === $id)->values();
        } else {
            if ($compare->count() >= 4) {
                return back()->with('warning', 'Maksimal 4 item untuk perbandingan.');
            }
            $compare->push([
                'id' => $item->id,
                'nama' => $item->nama,
                'vendor' => $item->vendor->nama ?? 'N/A',
                'kategori' => $item->kategori->nama ?? 'N/A',
                'harga' => $item->harga,
            ]);
        }

        session(['marketplace_compare' => $compare->all()]);
        return back();
    }

    public function clearCompare()
    {
        session()->forget('marketplace_compare');
        return back()->with('success', 'Daftar perbandingan dibersihkan.');
    }

    public function compareIndex()
    {
        // 1. Ambil data dari session
        $compareSession = collect(session('marketplace_compare', []));

        if ($compareSession->isEmpty()) {
            return redirect()->route('marketplace.index')->with('warning', 'Pilih produk untuk dibandingkan terlebih dahulu.');
        }

        // 2. Ambil ID produk
        $ids = $compareSession->pluck('id');

        // 3. Query data lengkap dari DB (pastikan urutannya sesuai, atau tidak masalah acak)
        $products = MarketplaceProduk::with(['kategori', 'vendor'])
            ->whereIn('id', $ids)
            ->get();

        return view('marketplace.compare', compact('products'));
    }

    public function removeFromNeeds($id)
    {
        $needs = collect(session('marketplace_needs', []));

        $updatedNeeds = $needs->reject(function ($item) use ($id) {
            return $item['id'] == $id;
        });

        session(['marketplace_needs' => $updatedNeeds->values()->all()]);

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
