<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use App\Models\MasterIdentifikasiKebutuhan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class MasterIdentifikasiKebutuhanController extends Controller
{
    /**
     * Menampilkan halaman utama dan menangani request AJAX untuk DataTables.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        // Jika request adalah AJAX (dari DataTables)
        if ($request->ajax()) {
            $query = MasterIdentifikasiKebutuhan::query();

            return DataTables::of($query)
                // Menambahkan nomor urut
                ->addIndexColumn()
                // Menambahkan kolom 'action' berisi tombol Edit dan Hapus
                ->addColumn('action', function ($kebutuhan) {
                    $editUrl = route('master_identifikasi_kebutuhan.edit', $kebutuhan->id);
                    $updateUrl = route('master_identifikasi_kebutuhan.update', $kebutuhan->id);
                    $deleteUrl = route('master_identifikasi_kebutuhan.destroy', $kebutuhan->id);

                    // Tombol Edit dengan desain baru (btn-outline-success)
                    $editBtn =
                        '<button type="button" class="btn btn-sm btn-outline-success me-1 btn-edit"
                                        data-url="' .
                        $editUrl .
                        '"
                                        data-edit-url="' .
                        $updateUrl .
                        '"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>';

                    // Tombol Hapus dengan desain baru (btn-outline-danger)
                    $deleteBtn =
                        '<button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-url="' .
                        $deleteUrl .
                        '"
                                        data-name="' .
                        htmlspecialchars($kebutuhan->penjelasan) .
                        '"
                                        title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>';

                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        // Jika bukan request AJAX, tampilkan view biasa
        return view('master_identifikasi_kebutuhan.index');
    }

    /**
     * Menyimpan data baru ke database (DIUBAH: Mengembalikan JSON).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Validasi input, akan otomatis mengembalikan respons JSON 422 pada kegagalan untuk permintaan AJAX.
        $request->validate(
            [
                'penjelasan' => ['required', 'string', 'max:255', Rule::unique('master_identifikasi_kebutuhan', 'penjelasan')],
            ],
            [
                'penjelasan.required' => 'Penjelasan harus diisi.',
                'penjelasan.unique' => 'Penjelasan ini sudah ada di database.',
            ],
        );

        try {
            $kebutuhan = MasterIdentifikasiKebutuhan::create($request->only('penjelasan'));

            // DIUBAH: Kembalikan JSON Sukses dengan status 201 Created
            return response()->json([
                'success' => 'Data identifikasi kebutuhan berhasil ditambahkan.',
                'data' => $kebutuhan,
            ], 201);
        } catch (\Exception $e) {
            Log::error("Gagal menyimpan identifikasi kebutuhan: {$e->getMessage()}");

            // DIUBAH: Kembalikan JSON Error 500
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat menyimpan data.',
                ],
                500,
            );
        }
    }

    /**
     * Mengambil data untuk ditampilkan di modal edit (dipanggil via AJAX).
     *
     * @param  \App\Models\MasterIdentifikasiKebutuhan  $masterIdentifikasiKebutuhan
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit(MasterIdentifikasiKebutuhan $masterIdentifikasiKebutuhan)
    {
        // $masterIdentifikasiKebutuhan sudah otomatis di-resolve oleh Laravel (Route Model Binding)
        return response()->json([
            'kebutuhan' => $masterIdentifikasiKebutuhan,
        ]);
    }

    /**
     * Memperbarui data yang sudah ada di database (DIUBAH: Mengembalikan JSON).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MasterIdentifikasiKebutuhan  $masterIdentifikasiKebutuhan
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, MasterIdentifikasiKebutuhan $masterIdentifikasiKebutuhan)
    {
        // Validasi input, pastikan 'penjelasan' unik kecuali untuk data itu sendiri
        $request->validate(
            [
                'penjelasan' => ['required', 'string', 'max:255', Rule::unique('master_identifikasi_kebutuhan', 'penjelasan')->ignore($masterIdentifikasiKebutuhan->id)],
            ],
            [
                'penjelasan.required' => 'Penjelasan harus diisi.',
                'penjelasan.unique' => 'Penjelasan ini sudah ada di database.',
            ],
        );

        try {
            $masterIdentifikasiKebutuhan->update($request->only('penjelasan'));

            // DIUBAH: Kembalikan JSON Sukses
            return response()->json([
                'success' => 'Data identifikasi kebutuhan berhasil diperbarui.',
                'data' => $masterIdentifikasiKebutuhan->fresh(),
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal memperbarui identifikasi kebutuhan: {$e->getMessage()}");

            // DIUBAH: Kembalikan JSON Error 500
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat memperbarui data.',
                ],
                500,
            );
        }
    }

    /**
     * Menghapus data dari database.
     * [AJAX Endpoint] (Sudah mengembalikan JSON)
     *
     * @param  \App\Models\MasterIdentifikasiKebutuhan  $masterIdentifikasiKebutuhan
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(MasterIdentifikasiKebutuhan $masterIdentifikasiKebutuhan)
    {
        try {
            // Pengecekan relasi (Logika ini sudah benar)
            // Menggunakan relasi 'pengadaan' yang sudah didefinisikan di model
            if (method_exists($masterIdentifikasiKebutuhan, 'pengadaan') && $masterIdentifikasiKebutuhan->pengadaan()->exists()) {
                // Kembalikan JSON Error 422
                return response()->json(
                    [
                        'error' => 'Data tidak dapat dihapus karena sedang digunakan di tabel Pengadaan.',
                    ],
                    422,
                );
            }

            // Lakukan penghapusan
            $masterIdentifikasiKebutuhan->delete();

            // Kembalikan JSON Sukses
            return response()->json([
                'success' => 'Data identifikasi kebutuhan berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            // Tangkap error tak terduga
            Log::error("Gagal menghapus identifikasi kebutuhan: {$e->getMessage()}");

            // Kembalikan JSON Error 500
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat menghapus data.',
                ],
                500,
            );
        }
    }
}
