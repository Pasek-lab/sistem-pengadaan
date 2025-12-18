<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RoleUnitAssignment;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException; // Tambahkan import ini

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->with('permissions')->get();

        $allPermissions = Permission::all();
        $permissions = [];
        foreach ($allPermissions as $perm) {
            $parts = explode('.', $perm->name);

            // Pastikan nama permission memiliki setidaknya 2 bagian (modul.aksi)
            if (count($parts) >= 2) {
                // Ambil bagian terakhir sebagai 'action'
                $action = array_pop($parts);

                // Gabungkan sisa bagian di depannya menjadi nama 'module'
                $module = implode('.', $parts);

                // Kelompokkan ke dalam array untuk dikirim ke view
                $permissions[$module][$action] = $perm;
            }
        }

        // KARENA INI INDEX, KITA KEMBALIKAN VIEW
        return view('roles.index', compact('roles', 'permissions'));
    }

    public function show(Role $role)
    {
        // untuk panel kiri (nama role + permissions)
        $role->load('permissions');
        // KARENA INI SHOW, KITA KEMBALIKAN VIEW
        return view('roles.show', compact('role'));
    }

    // DataTables untuk panel kanan "Users Assigned"
    public function usersDatatable(Role $role)
    {
        // ambil user yang punya role tsb
        $query = $role->users()->select(['id', 'name', 'email', 'created_at']);

        // KARENA INI DATATABLES, KEMBALIKAN JSON
        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', fn($u) => $u->created_at->format('d M Y, H:i'))
            ->addColumn('actions', function ($u) {
                $url = route('users.index', $u->id); // jika punya halaman show user
                return '<a href="' .
                    $url .
                    '" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i> View
                    </a>';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function create()
    {
        $allPermissions = Permission::all();
        $permissions = [];
        foreach ($allPermissions as $perm) {
            $parts = explode('.', $perm->name);
            if (count($parts) == 2) {
                $module = $parts[0];
                $action = $parts[1];
                $permissions[$module][$action] = $perm;
            }
        }
        // KARENA INI CREATE (FORM), KITA KEMBALIKAN VIEW
        return view('roles.create', compact('permissions'));
    }

    /**
     * Menyimpan Role baru dan mengembalikan JSON.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|unique:roles,name',
                'permissions' => 'nullable|array',
            ]);

            $role = Role::create(['name' => $validatedData['name']]);

            if ($request->has('permissions')) {
                $role->syncPermissions($validatedData['permissions']);
            }

            // KEMBALIKAN JSON Sukses
            return response()->json(['success' => 'Role berhasil ditambahkan.', 'role_id' => $role->id]);

        } catch (ValidationException $e) {
            // Tangani kesalahan validasi
            return response()->json([
                'error' => 'Gagal membuat role karena kesalahan validasi.',
                'messages' => $e->errors(),
            ], 422); // 422 Unprocessable Entity

        } catch (\Throwable $e) {
            // Tangani kesalahan umum server
            Log::error('Gagal membuat role', ['error' => $e->getMessage(), 'request' => $request->all()]);
            return response()->json(['error' => 'Terjadi kesalahan server saat membuat role.'], 500);
        }
    }

    public function edit(Role $role)
    {
        $allPermissions = Permission::all();
        $permissions = [];
        foreach ($allPermissions as $perm) {
            $parts = explode('.', $perm->name);
            if (count($parts) == 2) {
                $module = $parts[0];
                $action = $parts[1];
                $permissions[$module][$action] = $perm;
            }
        }
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        // KARENA INI EDIT (FORM), KITA KEMBALIKAN VIEW
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Memperbarui Role yang ada dan mengembalikan JSON.
     */
    public function update(Request $request, Role $role)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|unique:roles,name,' . $role->id,
                'permissions' => 'nullable|array',
            ]);

            $role->update(['name' => $validatedData['name']]);

            // Sync permissions: jika ada di request, gunakan; jika tidak ada, hapus semua
            if ($request->has('permissions')) {
                $role->syncPermissions($validatedData['permissions']);
            } else {
                $role->syncPermissions([]);
            }

            // KEMBALIKAN JSON Sukses
            return response()->json(['success' => 'Role berhasil diperbarui.', 'role_id' => $role->id]);

        } catch (ValidationException $e) {
            // Tangani kesalahan validasi
            return response()->json([
                'error' => 'Gagal memperbarui role karena kesalahan validasi.',
                'messages' => $e->errors(),
            ], 422); // 422 Unprocessable Entity

        } catch (\Throwable $e) {
            // Tangani kesalahan umum server
            Log::error('Gagal memperbarui role', ['error' => $e->getMessage(), 'role_id' => $role->id]);
            return response()->json(['error' => 'Terjadi kesalahan server saat memperbarui role.'], 500);
        }
    }

    /**
     * Menghapus Role dan mengembalikan JSON.
     */
    public function destroy(Role $role)
    {
        // PENGAMAN 1: Mencegah penghapusan role inti (misal: 'admin')
        if (in_array(strtolower($role->name), ['admin'])) {
            return response()->json(
                [
                    'error' => 'Role inti "' . e($role->name) . '" tidak dapat dihapus.',
                ],
                403,
            ); // 403 Forbidden
        }

        // PENGAMAN 2: Cek apakah role masih dipakai oleh User (di relasi global)
        $userCount = $role->users()->count();
        if ($userCount > 0) {
            return response()->json(
                [
                    'error' => 'Gagal menghapus! Role ini masih terhubung dengan ' . $userCount . ' user.',
                ],
                422,
            ); // 422 Unprocessable Entity
        }

        // PENGAMAN 3: Cek apakah role masih dipakai di penetapan unit
        try {
            $unitAssignmentCount = RoleUnitAssignment::where('role_id', $role->id)->count();
            if ($unitAssignmentCount > 0) {
                return response()->json(
                    [
                        'error' => 'Gagal menghapus! Role ini masih digunakan di penetapan role per unit.',
                    ],
                    422,
                );
            }
        } catch (\Throwable $e) {
            // Tangani Throwable secara umum
            Log::warning('Gagal cek role_unit_assignments saat hapus role: ' . $e->getMessage());
        }

        try {
            DB::transaction(function () use ($role) {
                // 1. Lepaskan semua permission dari role ini
                $role->syncPermissions([]);

                // 2. Hapus role
                $role->delete();
            });

            // KEMBALIKAN JSON Sukses
            return response()->json(['success' => 'Role berhasil dihapus.']);
        } catch (\Throwable $e) { // <-- Diubah menjadi \Throwable
            Log::error("Gagal menghapus role: {$e->getMessage()}");

            // KEMBALIKAN JSON Error
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat menghapus role.',
                ],
                500,
            );
        }
    }
}
