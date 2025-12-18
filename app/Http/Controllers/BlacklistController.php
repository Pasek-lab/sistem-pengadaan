<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blacklist;
use App\Models\Vendor; // Penting untuk dropdown
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\ValidationException; // <-- TAMBAHKAN INI

class BlacklistController extends Controller
{
    /**
     * Menampilkan halaman index Blacklist.
     * (TIDAK ADA PERUBAHAN)
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            // 2. Query DataTables
            // Eager load 'vendor' agar tidak terjadi N+1 query
            $query = Blacklist::with('vendor');

            return DataTables::of($query)
                ->addIndexColumn()

                // Kolom kustom untuk Nama Vendor
                ->addColumn('vendor_nama', function ($blacklist) {
                    // Jika vendor ada, tampilkan nama, jika tidak, tampilkan 'Vendor Dihapus'
                    return $blacklist->vendor->nama ?? '<span class="text-danger fst-italic">Vendor Dihapus</span>';
                })

                // Kolom kustom untuk Status
                ->addColumn('status_formatted', function ($blacklist) {
                    return match ((int) $blacklist->status) {
                        0 => '<span class="badge bg-danger">Ditayangkan</span>',
                        1 => '<span class="badge bg-warning text-dark">Ditangguhkan</span>',
                        2 => '<span class="badge bg-secondary">Berakhir</span>',
                        default => '<span class="badge bg-light text-dark">N/A</span>',
                    };
                })

                // Kolom kustom untuk Durasi
                ->addColumn('durasi_formatted', function ($blacklist) {
                    return $blacklist->durasi_bulan . ' Bulan';
                })

                // Kolom Aksi (Edit & Delete)
                ->addColumn('action', function ($blacklist) {
                    $editUrl = route('master.blacklists.edit', $blacklist->id);
                    $updateUrl = route('master.blacklists.update', $blacklist->id);
                    $deleteUrl = route('master.blacklists.destroy', $blacklist->id);

                    // Tombol Edit (untuk modal)
                    $editBtn =
                        '<button type="button" class="btn btn-sm btn-outline-success me-1 btn-edit"
                                         data-url="' .
                        $editUrl .
                        '"
                                         data-update-url="' .
                        $updateUrl .
                        '"
                                         title="Edit">
                                         <i class="bi bi-pencil"></i>
                                     </button>';

                    // Tombol Hapus (AJAX)
                    $deleteBtn =
                        '<button type="button" class="btn btn-sm btn-outline-danger"
                                         data-bs-toggle="modal"
                                         data-bs-target="#modalDeleteBlacklist"
                                         data-url="' .
                        $deleteUrl .
                        '"
                                         data-name="Blacklist untuk ' .
                        htmlspecialchars($blacklist->vendor->nama ?? 'Vendor N/A') .
                        '"
                                         title="Hapus">
                                         <i class="bi bi-trash"></i>
                                     </button>';

                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->rawColumns(['vendor_nama', 'status_formatted', 'action'])
                ->make(true);
        }
        // 1. Ambil ID vendor yang sudah di-blacklist (status 0=Tayang, 1=Tangguh)
        $blacklistedVendorIds = Blacklist::whereIn('status', [0, 1])
            ->whereNull('deleted_at') // Asumsi pakai SoftDeletes
            ->pluck('vendor_id')
            ->toArray();

        // 2. Ambil data Vendor untuk dropdown MODAL CREATE (HANYA YANG BELUM diblacklist)
        $vendorsForCreate = Vendor::whereNotIn('id', $blacklistedVendorIds)->orderBy('nama', 'asc')->get();

        // 3. Kita HAPUS $allVendors, karena modal edit akan di-handle AJAX

        // Tampilkan view dan kirim HANYA data untuk modal create
        return view('blacklist.index', [
            'vendorsForCreate' => $vendorsForCreate,
            // 'allVendors' => $allVendors, // <-- HAPUS BARIS INI
        ]);
    }

    /**
     * Menyimpan data Blacklist baru.
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function store(Request $request)
    {
        try {
            // 'modal_form' digunakan untuk membedakan error di modal mana
            $validated = $request->validate(
                [
                    'vendor_id' => [
                        // <== UBAH BAGIAN INI
                        'required',
                        'integer',
                        'exists:vendor,id',
                        Rule::unique('blacklists')->where(function ($query) {
                            // Cek duplikat HANYA jika statusnya 0 (Tayang) atau 1 (Tangguh)
                            // dan belum di soft-delete (jika Anda menggunakannya)
                            return $query->whereIn('status', [0, 1])->whereNull('deleted_at');
                        }),
                    ],
                    'tgl_berlaku' => 'required|date',
                    'durasi_bulan' => 'required|integer|min:1',
                    'status' => 'required|integer|in:0,1,2',
                    'keterangan' => 'nullable|string|max:1000',
                    'modal_form' => 'required|string|in:create_blacklist', // Identifier
                ],
                [
                    // Pesan error kustom
                    'vendor_id.unique' => 'Vendor ini sudah ada dalam daftar blacklist aktif (Ditayangkan/Ditangguhkan).',
                ],
            );
        } catch (ValidationException $e) {
            // MENGEMBALIKAN JSON UNTUK ERROR VALIDASI
            return response()->json([
                'error' => 'Validasi Gagal.',
                'messages' => $e->errors(),
            ], 422); // 422 Unprocessable Content
        }

        try {
            // Tambahkan tgl_status secara otomatis
            $validated['tgl_status'] = now();

            $blacklist = Blacklist::create($validated);

            // MENGEMBALIKAN JSON SUKSES
            return response()->json([
                'success' => 'Data blacklist berhasil ditambahkan.',
                'id' => $blacklist->id,
            ], 201); // 201 Created
        } catch (\Exception $e) {
            Log::error("Gagal menyimpan blacklist: {$e->getMessage()}");
            // MENGEMBALIKAN JSON GAGAL
            return response()->json([
                'error' => 'Terjadi kesalahan saat menyimpan data.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengambil data Blacklist untuk modal edit (AJAX).
     * (TIDAK ADA PERUBAHAN)
     */
    public function edit(Blacklist $blacklist)
    {
        // 1. Ambil ID vendor yg sedang di-blacklist di baris LAIN (status 0 atau 1)
        $otherBlacklistedVendorIds = Blacklist::whereIn('status', [0, 1])
            ->where('id', '!=', $blacklist->id) // <== KECUALI data ini sendiri
            ->whereNull('deleted_at')
            ->pluck('vendor_id')
            ->toArray();

        // 2. Ambil vendor yang "Tersedia"
        // Yaitu, semua vendor KECUALI yang ada di list $otherBlacklistedVendorIds
        $availableVendorsForEdit = Vendor::whereNotIn('id', $otherBlacklistedVendorIds)
            ->orderBy('nama', 'asc')
            ->get(['id', 'nama']); // Cukup ambil id and nama

        // Kembalikan data sebagai JSON
        return response()->json([
            'blacklist' => $blacklist,
            'vendors' => $availableVendorsForEdit, // <== KIRIM LIST VENDOR INI
        ]);
    }

    /**
     * Memperbarui data Blacklist.
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function update(Request $request, Blacklist $blacklist)
    {
        try {
            $validated = $request->validate(
                [
                    'vendor_id' => [
                        // <== UBAH BAGIAN INI
                        'required',
                        'integer',
                        'exists:vendor,id',
                        Rule::unique('blacklists')
                            ->where(function ($query) {
                                // Cek duplikat HANYA jika statusnya 0 (Tayang) atau 1 (Tangguh)
                                return $query->whereIn('status', [0, 1])->whereNull('deleted_at');
                            })
                            ->ignore($blacklist->id), // Abaikan data yg sedang diedit
                    ],
                    'tgl_berlaku' => 'required|date',
                    'durasi_bulan' => 'required|integer|min:1',
                    'status' => 'required|integer|in:0,1,2',
                    'keterangan' => 'nullable|string|max:1000',
                    'modal_form' => 'required|string|in:edit_blacklist', // Identifier
                ],
                [
                    // Pesan error kustom
                    'vendor_id.unique' => 'Vendor ini sudah ada dalam daftar blacklist aktif (Ditayangkan/Ditangguhkan).',
                ],
            );
        } catch (ValidationException $e) {
            // MENGEMBALIKAN JSON UNTUK ERROR VALIDASI
            return response()->json([
                'error' => 'Validasi Gagal Saat Update.',
                'messages' => $e->errors(),
            ], 422); // 422 Unprocessable Content
        }

        try {
            // Perbarui tgl_status jika statusnya berubah
            if ($blacklist->status != $validated['status']) {
                $validated['tgl_status'] = now();
            }

            $blacklist->update($validated);

            // MENGEMBALIKAN JSON SUKSES
            return response()->json([
                'success' => 'Data blacklist berhasil diperbarui.',
                'id' => $blacklist->id,
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal memperbarui blacklist: {$e->getMessage()}");
            // MENGEMBALIKAN JSON GAGAL
            return response()->json([
                'error' => 'Terjadi kesalahan saat memperbarui data.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Menghapus data Blacklist (AJAX).
     * (TIDAK ADA PERUBAHAN)
     */
    public function destroy(Blacklist $blacklist)
    {
        try {
            // Tidak ada pengecekan relasi, langsung hapus
            $blacklist->delete(); // Soft delete (sesuai Model Anda)

            return response()->json([
                'success' => 'Data blacklist berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal menghapus blacklist: {$e->getMessage()}");
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat menghapus data.',
                    'message' => $e->getMessage(),
                ],
                500,
            );
        }
    }
}