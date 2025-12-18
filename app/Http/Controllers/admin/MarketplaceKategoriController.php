<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceKategori;
use App\Models\MasterAsetLv1;
use App\Models\MasterAsetLv2;
use App\Models\MasterAsetLv3;
use App\Models\MasterAsetLv4;
use App\Models\MasterAsetLv5;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class MarketplaceKategoriController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            // Gunakan with() agar query lebih efisien saat menampilkan data relasi
            $query = MarketplaceKategori::with('masterAsetLv1')->latest();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('mapping_aset', function ($row) {
                    // Tampilkan info mapping di tabel (Opsional, biar admin tau ini masuk kategori apa)
                    return $row->masterAsetLv1 ? $row->masterAsetLv1->nama : '<span class="badge bg-secondary">Belum Dimapping</span>';
                })
                ->addColumn('action', function ($kategori) {
                    $editBtn = '<button type="button" class="btn btn-sm btn-outline-success me-1 btn-edit-kategori" 
                                    data-id="' . $kategori->id . '" 
                                    title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>';

                    $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger" 
                                      data-id="' . $kategori->id . '" 
                                      data-nama="' . e($kategori->nama) . '" 
                                      data-bs-toggle="modal" 
                                      data-bs-target="#modalDeleteKategori" 
                                      title="Hapus">
                                      <i class="bi bi-trash"></i>
                                  </button>';

                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->rawColumns(['action', 'mapping_aset']) // Render HTML
                ->make(true);
        }

        // [UBAH DISINI] Ambil SEMUA data level aset
        $masterAsetLv1 = MasterAsetLv1::orderBy('kode')->get();
        $masterAsetLv2 = MasterAsetLv2::orderBy('kode')->get();
        $masterAsetLv3 = MasterAsetLv3::orderBy('kode')->get();
        $masterAsetLv4 = MasterAsetLv4::orderBy('kode')->get();
        $masterAsetLv5 = MasterAsetLv5::orderBy('kode')->get();

        // Kirim semua ke view
        return view('marketplace-kategori.index', compact(
            'masterAsetLv1',
            'masterAsetLv2',
            'masterAsetLv3',
            'masterAsetLv4',
            'masterAsetLv5'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:marketplace_kategori,nama',
            'deskripsi' => 'nullable|string',
            // [PERUBAHAN 2] Validasi inputan baru (Nullable boleh kosong)
            'master_aset_lv1_id' => 'nullable|exists:master_aset_lv1,id',
            'master_aset_lv2_id' => 'nullable|exists:master_aset_lv2,id',
            'master_aset_lv3_id' => 'nullable|exists:master_aset_lv3,id',
            'master_aset_lv4_id' => 'nullable|exists:master_aset_lv4,id',
            'master_aset_lv5_id' => 'nullable|exists:master_aset_lv5,id',
        ]);

        DB::beginTransaction();
        try {
            MarketplaceKategori::create([
                'nama' => $validated['nama'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'slug' => Str::slug($validated['nama']),

                // [PERUBAHAN 3] Simpan Data Mapping
                'master_aset_lv1_id' => $validated['master_aset_lv1_id'],
                'master_aset_lv2_id' => $validated['master_aset_lv2_id'],
                'master_aset_lv3_id' => $validated['master_aset_lv3_id'],
                'master_aset_lv4_id' => $validated['master_aset_lv4_id'],
                'master_aset_lv5_id' => $validated['master_aset_lv5_id'],
            ]);

            DB::commit();
            return response()->json(['success' => 'Kategori baru berhasil ditambahkan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal simpan kategori: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan internal.'], 500);
        }
    }

    public function edit($id)
    {
        $kategori = MarketplaceKategori::findOrFail($id);
        return response()->json(['kategori' => $kategori]);
    }

    public function update(Request $request, $id)
    {
        $kategori = MarketplaceKategori::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:marketplace_kategori,nama,' . $id,
            'deskripsi' => 'nullable|string',
            // Validasi inputan baru
            'master_aset_lv1_id' => 'nullable|exists:master_aset_lv1,id',
            'master_aset_lv2_id' => 'nullable|exists:master_aset_lv2,id',
            'master_aset_lv3_id' => 'nullable|exists:master_aset_lv3,id',
            'master_aset_lv4_id' => 'nullable|exists:master_aset_lv4,id',
            'master_aset_lv5_id' => 'nullable|exists:master_aset_lv5,id',
        ]);

        DB::beginTransaction();
        try {
            $kategori->update([
                'nama' => $validated['nama'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'slug' => Str::slug($validated['nama']),

                // [PERUBAHAN 4] Update Data Mapping
                'master_aset_lv1_id' => $validated['master_aset_lv1_id'],
                'master_aset_lv2_id' => $validated['master_aset_lv2_id'],
                'master_aset_lv3_id' => $validated['master_aset_lv3_id'],
                'master_aset_lv4_id' => $validated['master_aset_lv4_id'],
                'master_aset_lv5_id' => $validated['master_aset_lv5_id'],
            ]);

            DB::commit();
            return response()->json(['success' => 'Kategori berhasil diperbarui.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal update kategori: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan internal.'], 500);
        }
    }

    public function destroy($id)
    {
        // (Logic destroy tetap sama, tidak perlu diubah)
        $kategori = MarketplaceKategori::findOrFail($id);
        DB::beginTransaction();
        try {
            if ($kategori->produks()->exists()) {
                return response()->json(['error' => 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.'], 422);
            }
            $kategori->delete();
            DB::commit();
            return response()->json(['success' => 'Kategori berhasil dihapus.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan internal.'], 500);
        }
    }
}
