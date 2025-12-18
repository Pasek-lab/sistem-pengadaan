<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PermissionController extends Controller
{
    /**
     * Menampilkan daftar Permission dalam format DataTables atau view (Non-AJAX).
     */
    public function index(Request $request)
    {
        // Server-side DataTables: mengembalikan JSON data tabel
        if ($request->ajax()) {
            $data = Permission::with('roles:id,name')
                ->select(['id', 'name', 'created_at'])
                ->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('assigned_to', function ($permission) {
                    if ($permission->roles->isEmpty()) {
                        return '<span class="badge bg-secondary">Not Assigned</span>';
                    }
                    $colors = ['primary', 'success', 'info', 'warning', 'danger', 'dark'];
                    $badges = '';
                    foreach ($permission->roles as $i => $role) {
                        $color = $colors[$i % count($colors)];
                        $badges .= '<span class="badge bg-' . $color . '-subtle text-' . $color . ' m-1 fw-semibold">' . e($role->name) . '</span>';
                    }
                    return $badges;
                })
                ->editColumn('created_at', function ($permission) {
                    // contoh: "21 Sep 2025, 05:32 am"
                    return $permission->created_at->format('d M Y, h:i a');
                })
                ->addColumn('action', function ($row) {
                    $editBtn =
                        '<button type="button" class="btn btn-sm btn-outline-success me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPermissionModal"
                                        data-edit-permission
                                        data-id="' .
                        $row->id .
                        '"
                                        data-name="' .
                        e($row->name) .
                        '">
                                        <i class="bi bi-pencil"></i>
                                    </button>';

                    $deleteBtn =
                        '<button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deletePermissionModal"
                                        data-delete-permission
                                        data-name="' .
                        e($row->name) .
                        '"
                                        data-destroy-url="' .
                        route('permissions.destroy', $row->id) .
                        '">
                                        <i class="bi bi-trash"></i>
                                    </button>';

                    return $editBtn . $deleteBtn;
                })
                ->rawColumns(['assigned_to', 'action'])
                ->make(true);
        }

        // Non-AJAX: render view (digunakan untuk memuat halaman awal)
        return view('permissions.index');
    }

    /**
     * Menyimpan Permission baru dan mengembalikan JSON.
     */
    public function store(Request $request)
    {
        try {
            // Validasi data input
            $validatedData = $request->validate([
                'name' => 'required|unique:permissions,name',
            ]);

            // Buat Permission
            Permission::create(['name' => $validatedData['name']]);

            // Mengembalikan JSON Sukses
            return response()->json(['success' => 'Permission berhasil dibuat.']);

        } catch (ValidationException $e) {
            // Tangani kesalahan validasi
            return response()->json([
                'error' => 'Gagal membuat permission karena kesalahan validasi.',
                'messages' => $e->errors(),
            ], 422); // 422 Unprocessable Entity

        } catch (\Throwable $e) {
            // Tangani kesalahan umum server
            Log::error('Gagal membuat permission', ['error' => $e->getMessage(), 'request' => $request->all()]);
            return response()->json(['error' => 'Terjadi kesalahan server saat membuat permission.'], 500);
        }
    }

    /**
     * Memperbarui Permission yang ada dan mengembalikan JSON.
     */
    public function update(Request $request, Permission $permission)
    {
        try {
            // Validasi data input (abaikan ID permission saat ini)
            $validatedData = $request->validate([
                'name' => 'required|unique:permissions,name,' . $permission->id,
            ]);

            // Perbarui Permission
            $permission->update(['name' => $validatedData['name']]);

            // Mengembalikan JSON Sukses
            return response()->json(['success' => 'Permission berhasil diperbarui.']);

        } catch (ValidationException $e) {
            // Tangani kesalahan validasi
            return response()->json([
                'error' => 'Gagal memperbarui permission karena kesalahan validasi.',
                'messages' => $e->errors(),
            ], 422); // 422 Unprocessable Entity

        } catch (\Throwable $e) {
            // Tangani kesalahan umum server
            Log::error('Gagal memperbarui permission', ['error' => $e->getMessage(), 'permission_id' => $permission->id]);
            return response()->json(['error' => 'Terjadi kesalahan server saat memperbarui permission.'], 500);
        }
    }

    /**
     * Menghapus Permission dan mengembalikan JSON.
     * (Fungsi ini sudah sesuai dengan kebutuhan JSON, hanya perbaikan pada \Exception menjadi \Throwable untuk lebih umum)
     */
    public function destroy(Permission $permission)
    {
        // PENGAMAN 1: Cek apakah permission masih terpakai oleh Role
        $roleCount = $permission->roles()->count();
        if ($roleCount > 0) {
            return response()->json(
                [
                    'error' => 'Gagal menghapus! Permission ini masih terhubung dengan ' . $roleCount . ' role.',
                ],
                422,
            ); // 422 Unprocessable Entity
        }

        try {
            // Hapus permission
            $permission->delete();

            // Kembalikan JSON Sukses
            return response()->json(['success' => 'Permission berhasil dihapus.']);
        } catch (\Throwable $e) {
            // Tangani kesalahan server umum
            Log::error("Gagal menghapus permission: {$e->getMessage()}");

            // Kembalikan JSON Error
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat menghapus permission.',
                ],
                500,
            );
        }
    }
}
