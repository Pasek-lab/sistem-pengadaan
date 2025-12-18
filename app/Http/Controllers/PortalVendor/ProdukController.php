<?php

namespace App\Http\Controllers\PortalVendor;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceProduk;
use App\Models\MarketplaceKategori;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ProdukController extends Controller
{

    /**
     * Helper: Cek apakah user adalah Admin
     */
    private function isAdmin()
    {
        return Auth::user()->hasRole('admin');
    }

    /**
     * Helper: Ambil ID Vendor. 
     * Jika Admin, return null (karena admin tidak punya vendor_id sendiri).
     * Jika Vendor, return ID-nya.
     */
    private function getVendorId()
    {
        if ($this->isAdmin()) {
            return null; // Admin bebas
        }

        $vendor = Auth::user()->vendor;
        if (!$vendor) {
            abort(403, 'Akses ditolak. Akun Anda bukan Vendor.');
        }
        return $vendor->id;
    }

    public function index(Request $request)
    {
        // 1. Cek User
        $isAdmin = $this->isAdmin();
        $vendorId = $this->getVendorId();

        // 2. AJAX DataTables
        if ($request->ajax()) {
            $query = MarketplaceProduk::with(['kategori', 'vendor']); // Load relasi vendor juga

            // Jika BUKAN admin, filter berdasarkan vendor yg login
            if (!$isAdmin) {
                $query->where('vendor_id', $vendorId);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('kategori_nama', fn($p) => $p->kategori->nama ?? '-')

                // Tambahan: Kolom Nama Vendor (Khusus Admin)
                ->addColumn('vendor_nama', fn($p) => $p->vendor->nama ?? '-')

                ->addColumn('stok_info', function ($p) {
                    $badge = $p->stok > 0 ? 'bg-success' : 'bg-danger';
                    return '<span class="badge ' . $badge . '">' . $p->stok . '</span> ' . $p->satuan;
                })
                ->addColumn('merk_tipe', fn($p) => $p->merk . ' / ' . ($p->tipe ?? '-'))
                ->addColumn('harga_formatted', fn($p) => 'Rp ' . number_format($p->harga, 0, ',', '.'))
                ->addColumn('gambar_url', fn($p) => $p->gambar ? Storage::url($p->gambar) : 'https://picsum.photos/600/400')
                ->addColumn('action', function ($p) {
                    // Tombol Edit & Hapus sama saja
                    $html = '<div class="d-flex justify-content-center gap-1">';
                    $html .= '<button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalEditProduk" data-id="' . $p->id . '" title="Edit"><i class="bi bi-pencil"></i></button>';
                    $html .= '<button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDeleteProduk" data-id="' . $p->id . '" data-nama="' . $p->nama . '" title="Hapus"><i class="bi bi-trash"></i></button>';
                    $html .= '</div>';
                    return $html;
                })
                ->filterColumn('merk_tipe', function ($query, $keyword) {
                    $query->whereRaw("CONCAT(merk, ' / ', tipe) like ?", ["%{$keyword}%"]);
                })
                ->filterColumn('nama', function ($query, $keyword) {
                    $query->where(function ($q) use ($keyword) {
                        $q->where('nama', 'LIKE', "%{$keyword}%")
                            ->orWhere('merk', 'LIKE', "%{$keyword}%")
                            ->orWhere('tipe', 'LIKE', "%{$keyword}%")
                            // --- TAMBAHAN KODE: Enable Search by Vendor Name ---
                            ->orWhereHas('vendor', function ($v) use ($keyword) {
                                $v->where('nama', 'LIKE', "%{$keyword}%");
                            });
                        // ----------------------------------------------------
                    });
                })
                ->rawColumns(['action', 'stok_info'])
                ->make(true);
        }

        $kategori = MarketplaceKategori::all();

        // Kirim data list vendor (Hanya untuk Admin, agar bisa pilih vendor saat create)
        $vendors = $isAdmin ? Vendor::select('id', 'nama')->get() : [];

        return view('portal-vendor.produk.index', compact('kategori', 'vendors', 'isAdmin'));
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $isAdmin = $this->isAdmin();

            // Aturan Validasi
            $rules = [
                'nama' => 'required|string|max:255',
                'merk' => 'required|string|max:100',
                'tipe' => 'required|string|max:100',
                'stok'   => 'required|integer|min:0',
                'satuan' => 'required|string|max:50',
                'marketplace_kategori_id' => 'required|exists:marketplace_kategori,id',
                'harga' => 'required|numeric|min:0',
                'deskripsi' => 'nullable|string',
                'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            ];

            // Jika Admin, WAJIB pilih vendor_id dari input
            if ($isAdmin) {
                $rules['vendor_id'] = 'required|exists:vendor,id';
            }

            $validated = $request->validate($rules);

            // Tentukan Vendor ID
            if ($isAdmin) {
                // Ambil dari input
                $finalVendorId = $validated['vendor_id'];
            } else {
                // Ambil dari User Login
                $finalVendorId = $this->getVendorId();
            }

            // Tambahkan data
            $validated['vendor_id'] = $finalVendorId;
            $validated['slug'] = Str::slug($validated['nama']) . '-' . uniqid();

            if ($request->hasFile('gambar')) {
                $validated['gambar'] = $request->file('gambar')->store('produk_marketplace', 'public');
            }

            MarketplaceProduk::create($validated);

            DB::commit();
            return response()->json(['success' => 'Produk berhasil ditambahkan.']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal simpan produk: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan internal.'], 500);
        }
    }

    /**
     * Tampilkan data produk yang akan diedit (via AJAX untuk modal)
     */
    public function edit(string $id)
    {
        try {
            $isAdmin = $this->isAdmin();

            // Query Dasar
            $query = MarketplaceProduk::query();

            // Jika Vendor biasa, filter where vendor_id
            if (!$isAdmin) {
                $query->where('vendor_id', $this->getVendorId());
            }

            $produk = $query->findOrFail($id);
            $produk->gambar_url = $produk->gambar ? Storage::url($produk->gambar) : null;

            $kategoris = MarketplaceKategori::pluck('nama', 'id');
            // List Vendor untuk dropdown edit (opsional, jika admin mau pindahkan kepemilikan)
            $vendors = $isAdmin ? Vendor::select('id', 'nama')->get() : [];

            return response()->json([
                'produk' => $produk,
                'kategoris' => $kategoris,
                'vendors' => $vendors, // Kirim list vendor ke JS
                'isAdmin' => $isAdmin
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Produk tidak ditemukan.'], 404);
        }
    }

    /**
     * Perbarui produk
     */
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();
        try {
            $isAdmin = $this->isAdmin();

            $query = MarketplaceProduk::query();
            if (!$isAdmin) {
                $query->where('vendor_id', $this->getVendorId());
            }
            $produk = $query->findOrFail($id);

            $rules = [
                'nama' => 'required|string|max:255',
                'merk' => 'required|string|max:100',
                'tipe' => 'required|string|max:100',
                'stok'   => 'required|integer|min:0',
                'satuan' => 'required|string|max:50',
                'marketplace_kategori_id' => 'required|exists:marketplace_kategori,id',
                'harga' => 'required|numeric|min:0',
                'deskripsi' => 'nullable|string',
                'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ];

            // Jika Admin mau ubah kepemilikan vendor (opsional)
            if ($isAdmin) {
                $rules['vendor_id'] = 'required|exists:vendor,id';
            }

            $validated = $request->validate($rules);

            if ($validated['nama'] !== $produk->nama) {
                $validated['slug'] = Str::slug($validated['nama']) . '-' . uniqid();
            } else {
                unset($validated['slug']);
            }

            if ($request->hasFile('gambar')) {
                $oldImage = $produk->gambar;
                $validated['gambar'] = $request->file('gambar')->store('produk_marketplace', 'public');
                if ($oldImage) Storage::disk('public')->delete($oldImage);
            } else {
                unset($validated['gambar']);
            }

            $produk->update($validated);
            DB::commit();
            return response()->json(['success' => 'Produk berhasil diperbarui.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Gagal update produk.'], 500);
        }
    }

    /**
     * Hapus (soft delete) produk
     */
    public function destroy(string $id)
    {
        try {
            $isAdmin = $this->isAdmin();

            $query = MarketplaceProduk::query();
            if (!$isAdmin) {
                $query->where('vendor_id', $this->getVendorId());
            }
            $produk = $query->findOrFail($id);

            $produk->delete();

            return response()->json(['success' => 'Produk berhasil dinonaktifkan.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal delete produk.'], 500);
        }
    }
}
