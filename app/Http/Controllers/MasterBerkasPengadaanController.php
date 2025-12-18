<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MasterBerkasPengadaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class MasterBerkasPengadaanController extends Controller
{
    /**
     * Menampilkan halaman index (Datatables).
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = MasterBerkasPengadaan::query();

            return DataTables::of($query)
                ->addIndexColumn() // Menambahkan kolom nomor urut (DT_RowIndex)
                ->editColumn('updated_at', function ($row) {
                    return $row->updated_at ? $row->updated_at->format('d M Y H:i') : '-';
                })
                ->addColumn('action', function ($row) {
                    // URL untuk aksi (Edit pakai AJAX, jadi tidak butuh route edit view)
                    $destroyUrl = route('master-berkas.destroy', $row->id);

                    // Tombol Edit (Trigger Modal via JS)
                    $editBtn = '<button type="button" class="btn btn-sm btn-outline-success me-1 btn-edit"
                        data-id="' . $row->id . '"
                        data-uraian="' . htmlspecialchars($row->uraian) . '"
                        title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>';

                    // Tombol Hapus (Trigger SweetAlert/Konfirmasi via JS)
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger btn-delete"
                        data-url="' . $destroyUrl . '"
                        data-name="' . htmlspecialchars($row->uraian) . '"
                        title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>';

                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('master-berkas.index');
    }

    /**
     * Simpan data baru (Return JSON).
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'uraian' => 'required|string|max:255|unique:master_berkas_pengadaan,uraian,NULL,id,deleted_at,NULL',
            ], [
                'uraian.required' => 'Nama dokumen wajib diisi.',
                'uraian.unique' => 'Nama dokumen ini sudah ada.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validasi Gagal.',
                'messages' => $e->errors(),
            ], 422);
        }

        try {
            MasterBerkasPengadaan::create($validated);

            return response()->json([
                'success' => 'Jenis dokumen berhasil ditambahkan.',
            ], 201);
        } catch (\Exception $e) {
            Log::error("Gagal simpan master berkas: {$e->getMessage()}");
            return response()->json([
                'error' => 'Terjadi kesalahan server.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update data (Return JSON).
     */
    public function update(Request $request, $id)
    {
        $master = MasterBerkasPengadaan::findOrFail($id);

        try {
            $validated = $request->validate([
                'uraian' => [
                    'required',
                    'string',
                    'max:255',
                    // Unique ignore ID saat ini + soft delete handling
                    Rule::unique('master_berkas_pengadaan', 'uraian')
                        ->ignore($id)
                        ->whereNull('deleted_at')
                ],
            ], [
                'uraian.required' => 'Nama dokumen wajib diisi.',
                'uraian.unique' => 'Nama dokumen ini sudah ada.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validasi Gagal.',
                'messages' => $e->errors(),
            ], 422);
        }

        try {
            $master->update($validated);

            return response()->json([
                'success' => 'Jenis dokumen berhasil diperbarui.',
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal update master berkas: {$e->getMessage()}");
            return response()->json([
                'error' => 'Terjadi kesalahan server.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus data (Return JSON).
     */
    public function destroy($id)
    {
        try {
            $master = MasterBerkasPengadaan::findOrFail($id);
            $master->delete();

            return response()->json([
                'success' => 'Jenis dokumen berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal hapus master berkas: {$e->getMessage()}");
            return response()->json([
                'error' => 'Terjadi kesalahan server.',
            ], 500);
        }
    }
}
