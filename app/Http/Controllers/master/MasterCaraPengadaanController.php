<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use App\Models\MasterCaraPengadaan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class MasterCaraPengadaanController extends Controller
{
    /**
     * Menampilkan halaman index dan menangani permintaan DataTables.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = MasterCaraPengadaan::query();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($caraPengadaan) {
                    // Semua URL di sini digunakan untuk interaksi AJAX/Modal
                    $editUrl = route('master_cara_pengadaan.edit', $caraPengadaan->id);
                    $updateUrl = route('master_cara_pengadaan.update', $caraPengadaan->id);
                    $deleteUrl = route('master_cara_pengadaan.destroy', $caraPengadaan->id);

                    // Tombol Edit dengan desain baru
                    $editBtn =
                        '<button type="button" class="btn btn-sm btn-outline-success me-1 btn-edit"
                                        data-id="' .
                        $caraPengadaan->id .
                        '"
                                        data-url="' .
                        $editUrl .
                        '"
                                        data-edit-url="' .
                        $updateUrl .
                        '"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>';

                    // Tombol Hapus dengan desain baru
                    $deleteBtn =
                        '<button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#confirmDeleteModal"
                                        data-url="' .
                        $deleteUrl .
                        '"
                                        data-name="' .
                        htmlspecialchars($caraPengadaan->penjelasan) .
                        '"
                                        title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>';

                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('master_cara_pengadaan.index');
    }

    /**
     * Menyimpan data baru (DIUBAH: Mengembalikan JSON).
     */
    public function store(Request $request)
    {
        // Validasi akan otomatis mengembalikan respons JSON 422 pada kegagalan untuk permintaan AJAX.
        $request->validate(
            [
                'penjelasan' => ['required', 'string', 'max:255', Rule::unique('master_cara_pengadaan', 'penjelasan')],
            ],
            [
                'penjelasan.required' => 'Penjelasan harus diisi.',
                'penjelasan.unique' => 'Penjelasan ini sudah ada.',
            ],
        );

        try {
            $caraPengadaan = MasterCaraPengadaan::create($request->only('penjelasan'));

            // DIUBAH: Kembalikan JSON Sukses
            return response()->json([
                'success' => 'Data cara pengadaan berhasil ditambahkan.',
                'data' => $caraPengadaan,
            ], 201); // Menggunakan kode 201 Created
        } catch (\Exception $e) {
            Log::error("Gagal menyimpan cara pengadaan: {$e->getMessage()}");

            // Kembalikan JSON Error 500 (Internal Server Error)
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat menyimpan data.',
                ],
                500,
            );
        }
    }

    /**
     * Mengambil data untuk modal edit (Sudah mengembalikan JSON).
     */
    public function edit(MasterCaraPengadaan $masterCaraPengadaan)
    {
        return response()->json([
            'caraPengadaan' => $masterCaraPengadaan,
        ]);
    }

    /**
     * Memperbarui data (DIUBAH: Mengembalikan JSON).
     */
    public function update(Request $request, MasterCaraPengadaan $masterCaraPengadaan)
    {
        // Validasi akan otomatis mengembalikan respons JSON 422 pada kegagalan untuk permintaan AJAX.
        $request->validate(
            [
                'penjelasan' => ['required', 'string', 'max:255', Rule::unique('master_cara_pengadaan', 'penjelasan')->ignore($masterCaraPengadaan->id)],
            ],
            [
                'penjelasan.required' => 'Penjelasan harus diisi.',
                'penjelasan.unique' => 'Penjelasan ini sudah ada.',
            ],
        );

        try {
            $masterCaraPengadaan->update($request->only('penjelasan'));

            // DIUBAH: Kembalikan JSON Sukses
            return response()->json([
                'success' => 'Data cara pengadaan berhasil diperbarui.',
                'data' => $masterCaraPengadaan->fresh(), // Mengirim data terbaru
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal memperbarui cara pengadaan: {$e->getMessage()}");

            // Kembalikan JSON Error 500 (Internal Server Error)
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat memperbarui data.',
                ],
                500,
            );
        }
    }

    /**
     * Menghapus data (Sudah mengembalikan JSON).
     */
    public function destroy(MasterCaraPengadaan $masterCaraPengadaan)
    {
        try {
            // Pengecekan relasi sebelum menghapus
            // Asumsi relasi 'pengadaans' sudah didefinisikan di model MasterCaraPengadaan
            if (method_exists($masterCaraPengadaan, 'pengadaans') && $masterCaraPengadaan->pengadaans()->exists()) {
                // Kembalikan JSON Error 422 (Unprocessable Entity)
                return response()->json(
                    [
                        'error' => 'Data tidak dapat dihapus karena sedang digunakan di tabel Pengadaan.',
                    ],
                    422,
                );
            }

            // Lakukan penghapusan
            $masterCaraPengadaan->delete();

            // Kembalikan JSON Sukses
            return response()->json([
                'success' => 'Data cara pengadaan berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            // Tangkap error tak terduga (misal DB down, etc.)
            Log::error("Gagal menghapus cara pengadaan: {$e->getMessage()}");

            // Kembalikan JSON Error 500 (Internal Server Error)
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat menghapus data.',
                ],
                500,
            );
        }
    }
}
