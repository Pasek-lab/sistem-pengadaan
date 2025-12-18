<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MasterUnit;
use App\Models\RoleUnitAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use App\Models\MasterSdm;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Menampilkan halaman manajemen user dan menangani request DataTables.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            // Query dasar dengan relasi yang dibutuhkan
            $query = User::with('roles', 'roleUnitAssignments.role', 'roleUnitAssignments.unit')->select('users.*');

            // --- FILTERING LOGIC ---
            if ($request->filled('fNama')) {
                $query->where('name', 'like', '%' . $request->fNama . '%');
            }
            if ($request->filled('fIdentitas')) {
                $query->where('identitas', 'like', '%' . $request->fIdentitas . '%');
            }
            if ($request->filled('fEmail')) {
                $query->where('email', 'like', '%' . $request->fEmail . '%');
            }
            if ($request->filled('fCategory')) {
                $query->where('category', $request->fCategory);
            }
            if ($request->filled('fStatus') && $request->fStatus !== '') {
                $query->where('status', $request->fStatus);
            }
            if ($request->filled('fRole')) {
                $query->whereHas('roles', fn($q) => $q->whereIn('name', $request->fRole));
            }
            if ($request->filled('fUnit')) {
                $query->whereHas('roleUnitAssignments', function ($q) use ($request) {
                    $q->where('unit_id', $request->fUnit);
                });
            }
            if ($request->filled('fUnitRole')) {
                $query->whereHas('roleUnitAssignments.role', function ($q) use ($request) {
                    $q->where('name', $request->fUnitRole);
                });
            }
            $query->distinct();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('roles_formatted', fn($user) => $user->roles->pluck('name')->map(fn($role) => '<span class="badge bg-primary-subtle text-primary-emphasis">' . e($role) . '</span>')->implode(' '))
                ->addColumn('unit_roles_formatted', function ($user) {
                    if ($user->roleUnitAssignments->isEmpty()) {
                        return '<span class="badge bg-secondary-subtle text-secondary-emphasis">N/A</span>';
                    }
                    return $user->roleUnitAssignments
                        ->map(function ($assignment) use ($user) {
                            $url = route('assignments.destroy', $assignment->id);
                            return '<span class="badge bg-info-subtle text-info-emphasis me-1 mb-1 position-relative">' .
                                e($assignment->role->name) .
                                ' @ ' .
                                e($assignment->unit->nama_unit) .
                                '<a href="#" class="btn-close-xs ms-1" title="Hapus role ini"
                                data-url="' .
                                $url .
                                '"
                                data-role-name="' .
                                e($assignment->role->name) .
                                '"
                                data-unit-name="' .
                                e($assignment->unit->nama_unit) .
                                '"
                                data-user-name="' .
                                e($user->name) .
                                '"
                                onclick="event.preventDefault(); confirmDeleteUnitRole(this);">&times;</a></span>';
                        })
                        ->implode(' ');
                })
                ->addColumn('action_unit_roles', function ($user) {
                    $editUrl = route('users.getAssignments', $user->id);
                    return '<button class="btn btn-outline-info btn-sm btn-edit-unit-roles"
                                data-url="' .
                                $editUrl .
                                '" data-user-id="' .
                                $user->id .
                                '" data-user-name="' .
                                e($user->name) .
                                '"
                                title="Edit Roles per Unit"><i class="bi bi-pencil-square "></i></button>';
                })
                ->addColumn('status_formatted', function ($user) {
                    $statusClass = $user->status ? 'success' : 'danger';
                    $statusText = $user->status ? 'Aktif' : 'Nonaktif';
                    return '<span class="badge bg-' . $statusClass . '-subtle text-' . $statusClass . '-emphasis">' . $statusText . '</span>';
                })
                ->addColumn('action', function ($user) {
                    $editUrl = route('users.edit', $user->id);
                    $deleteUrl = route('users.destroy', $user->id);
                    return '<div class="d-flex justify-content-center gap-1">
                                <button class="btn btn-outline-success btn-sm btn-edit" data-url="' .
                        $editUrl .
                        '" title="Edit User"><i class="bi bi-pencil "></i></button>
                                <button class="btn btn-outline-danger btn-sm" data-action="' .
                        $deleteUrl .
                        '" data-name="' .
                        e($user->name) .
                        '" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" title="Hapus User"><i class="bi bi-trash"></i></button>
                            </div>';
                })
                ->rawColumns(['roles_formatted', 'unit_roles_formatted', 'status_formatted', 'action_unit_roles', 'action'])
                ->make(true);
        }

        $roles = Role::orderBy('name')->get();
        $categories = ['Dosen', 'Pegawai', 'Mahasiswa', 'Other'];
        $master_sdm = MasterSdm::all();

        return view('users.index', compact('roles', 'categories', 'master_sdm'));
    }

    /**
     * Menyimpan user baru.
     * DIUBAH: Mengembalikan JSON Response.
     */
    public function store(Request $request)
    {
        try {
            // Cek mode pembuatan user yang dipilih dari form
            if ($request->input('creation_mode') === 'manual') {
                // === MODE MANUAL ===
                $request->validate([
                    'name' => ['required', 'string', 'max:255'],
                    'username' => ['required', 'string', 'max:255', 'unique:users'],
                    'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                    'password' => ['required', 'string', 'min:8'],
                    'roles' => ['nullable', 'array'],
                    'roles.*' => ['exists:roles,name'],
                    'category' => ['nullable', 'string'],
                    'identitas' => ['nullable', 'string'],
                ]);

                $data = [
                    'name' => $request->name,
                    'username' => $request->username,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'category' => $request->category,
                    'identitas' => $request->identitas,
                    'status' => 1,
                ];

                $user = User::create($data);

                // Assign role dari form jika ada, jika tidak default 'User'
                $rolesToAssign = $request->roles ?? ['User'];
                $user->assignRole($rolesToAssign);
            } else {
                // === MODE DARI MASTER DATA ===
                $request->validate([
                    'master_sdm_id' => 'required|exists:master_sdm,id',
                    'category' => 'required|in:Dosen,Pegawai,Mahasiswa,Other',
                ]);

                $sdm = MasterSdm::findOrFail($request->master_sdm_id);

                // Buat data user berdasarkan data SDM
                $data = [
                    'name' => $sdm->nama,
                    // Gunakan NIP/NIR, jika tidak ada gunakan nomor induk, jika tidak ada juga buat random
                    'username' => $sdm->nip_nir ?? ($sdm->nomor_induk ?? Str::lower(Str::random(8))),
                    // Gunakan email asli, jika tidak ada buat email dummy
                    'email' => $sdm->email ?? ($sdm->nip_nir ?? Str::random(10)) . '@gmail.com',
                    'password' => Hash::make(Str::random(12)), // Password acak
                    'category' => $request->category,
                    'identitas' => $sdm->nik,
                    'status' => 1,
                ];

                // Cek duplikasi sebelum membuat user
                if (User::where('username', $data['username'])->exists() || User::where('email', $data['email'])->exists()) {
                    return response()->json(['error' => 'Gagal menambahkan! Username atau Email yang dihasilkan sudah terdaftar.'], 409); // 409 Conflict
                }

                $user = User::create($data);
                $user->assignRole('User'); // Default role adalah 'User'
            }

            // DIUBAH: Kembalikan JSON Sukses
            return response()->json(['success' => 'User berhasil ditambahkan.', 'data' => $user], 201); // 201 Created
        } catch (QueryException $e) {
            // Penanganan error jika data sudah ada (username/email duplikat)
            if ($e->errorInfo[1] == 1062) {
                return response()->json(['error' => 'Gagal menambahkan! Username atau Email sudah terdaftar.'], 409);
            }
            Log::error("Query Exception: {$e->getMessage()}");
            return response()->json(['error' => 'Terjadi kesalahan database.'], 500);
        } catch (ValidationException $e) {
            // Tangani error validasi
            return response()->json(['error' => 'Gagal dalam validasi data.', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error("Error saat menyimpan user: {$e->getMessage()}");
            return response()->json(['error' => 'Terjadi error saat memproses permintaan.'], 500);
        }
    }

    /**
     * Mengambil data user untuk modal edit.
     */
    public function edit(User $user)
    {
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'category' => $user->category,
            'identitas' => $user->identitas,
            'status' => $user->status,
            'roles' => $user->getRoleNames(),
        ]);
    }

    /**
     * Memperbarui data user.
     * DIUBAH: Mengembalikan JSON Response.
     */
    public function update(Request $request, User $user)
    {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
                'password' => ['nullable', 'string', 'min:8'],
                'roles' => ['nullable', 'array'],
                'roles.*' => ['exists:roles,name'],
                'status' => ['required', 'boolean'],
                'category' => ['nullable', 'string'],
                'identitas' => ['nullable', 'string'],
            ]);

            $data = $request->except('password', 'roles');
            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);
            $user->syncRoles($request->roles ?? []);
            $user->refresh();
            $this->syncUnitRolesFromGlobal($user);

            // DIUBAH: Kembalikan JSON Sukses
            return response()->json(['success' => 'User berhasil diperbarui.', 'data' => $user]);
        } catch (ValidationException $e) {
            return response()->json(['error' => 'Gagal dalam validasi data.', 'errors' => $e->errors()], 422);
        } catch (QueryException $e) {
            Log::error("Query Exception (Update): {$e->getMessage()}");
            return response()->json(['error' => 'Terjadi kesalahan database.'], 500);
        } catch (\Exception $e) {
            Log::error("Error saat memperbarui user: {$e->getMessage()}");
            return response()->json(['error' => 'Terjadi error saat memproses permintaan.'], 500);
        }
    }

    /**
     * Menghapus user.
     */
    public function destroy(User $user)
    {
        // PENGAMAN 1: Mencegah user menghapus akunnya sendiri
        if (Auth::id() === $user->id) {
            return response()->json(
                [
                    'error' => 'Anda tidak dapat menghapus akun Anda sendiri.',
                ],
                403,
            ); // 403 Forbidden
        }

        // PENGAMAN 2: Mencegah user 'admin' dihapus (opsional tapi disarankan)
        if ($user->hasRole('admin')) {
            return response()->json(
                [
                    'error' => 'Akun dengan role "admin" tidak dapat dihapus.',
                ],
                403,
            );
        }

        try {
            DB::transaction(function () use ($user) {
                // Hapus relasi di unit
                $user->roleUnitAssignments()->delete();

                // Hapus relasi global roles (penting!)
                $user->syncRoles([]);

                // Hapus user
                $user->delete();
            });

            // DIUBAH: Kembalikan JSON Sukses
            return response()->json(['success' => 'User berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error("Gagal menghapus user: {$e->getMessage()}");

            // DIUBAH: Kembalikan JSON Error
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan server saat menghapus user.',
                ],
                500,
            );
        }
    }

    /**
     * Mengambil data untuk modal "Edit Roles per Unit".
     */
    public function getUnitRoleAssignments(User $user)
    {
        $units = MasterUnit::orderBy('nama_unit')->get(['id', 'nama_unit']);
        $roles = Role::orderBy('name')->get(['id', 'name']);
        $assignments = RoleUnitAssignment::where('user_id', $user->id)->get()->groupBy('master_unit_id')->map(fn($items) => $items->pluck('role_id'));

        return response()->json(compact('units', 'roles', 'assignments'));
    }

    /**
     * Memperbarui penetapan role per unit untuk seorang user.
     */
    public function updateUnitRoleAssignments(Request $request, User $user)
    {
        try {
            // 1. Validasi input dari form
            $request->validate([
                'unit_id' => 'required|exists:master_unit,id', // Pastikan unit yang dikirim valid
                'roles' => 'required|array',
                'roles.*' => 'exists:roles,id', // Pastikan semua ID role yang dikirim valid
            ]);

            $unitId = $request->input('unit_id');
            $newRoleIds = $request->input('roles', []); // Ambil role baru, default array kosong jika tidak ada

            DB::transaction(function () use ($user, $unitId, $newRoleIds) {
                // 2. Ambil semua assignment LAMA untuk user ini DI UNIT INI SAJA
                $oldAssignments = RoleUnitAssignment::where('user_id', $user->id)->where('master_unit_id', $unitId)->get();

                $oldRoleIds = $oldAssignments->pluck('role_id')->toArray();

                // 3. Hapus role yang sudah tidak ada lagi
                $rolesToRemove = array_diff($oldRoleIds, $newRoleIds);
                if (!empty($rolesToRemove)) {
                    RoleUnitAssignment::where('user_id', $user->id)->where('master_unit_id', $unitId)->whereIn('role_id', $rolesToRemove)->delete();
                }

                // 4. Tambahkan role yang baru (yang belum ada sebelumnya)
                $rolesToAdd = array_diff($newRoleIds, $oldRoleIds);
                foreach ($rolesToAdd as $roleId) {
                    RoleUnitAssignment::create([
                        'user_id' => $user->id,
                        'master_unit_id' => $unitId,
                        'role_id' => $roleId,
                    ]);
                }

                // 5. Selalu sinkronkan role global setelah ada perubahan
                $this->syncGlobalRolesFromUnit($user);
            });

            // Mengembalikan response JSON karena ini dipanggil via AJAX dari modal
            return response()->json(['success' => 'Roles untuk unit tersebut berhasil diperbarui.']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Gagal dalam validasi data.', 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            Log::error('Gagal memperbarui role unit assignments', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Terjadi kesalahan server saat memperbarui role unit.'], 500);
        }
    }

    /**
     * Menghapus satu penetapan role-unit.
     */
    public function destroyUnitRoleAssignment(RoleUnitAssignment $assignment)
    {
        try {
            DB::transaction(function () use ($assignment) {
                $user = $assignment->user;
                $assignment->delete();
                // Sinkronkan kembali roles global setelah satu role unit dihapus
                $this->syncGlobalRolesFromUnit($user);
            });
            return response()->json(['success' => 'Role unit berhasil dihapus.']);
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus role unit assignment', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Gagal menghapus role unit.'], 500);
        }
    }

    /**
     * Helper untuk sinkronisasi roles global user dari semua roles unit yang dimilikinya.
     */
    protected function syncGlobalRolesFromUnit(User $user)
    {
        // 1. Ambil semua nama role yang berasal dari penetapan di unit
        $unitRoleIds = RoleUnitAssignment::where('user_id', $user->id)->pluck('role_id')->unique();
        $roleNamesFromUnits = Role::whereIn('id', $unitRoleIds)->pluck('name')->toArray();

        $alwaysKeepRoles = [];

        // Jaring pengaman hanya aktif jika admin mengedit dirinya sendiri
        if (Auth::id() === $user->id) {
            // Jaga role 'admin' jika user saat ini memilikinya
            $alwaysKeepRoles = $user->roles()->where('name', 'admin')->pluck('name')->toArray();
        }

        $finalRoles = array_unique(array_merge($alwaysKeepRoles, $roleNamesFromUnits));
        $user->syncRoles($finalRoles);
    }

    protected function syncUnitRolesFromGlobal(User $user)
    {
        // 1. Ambil semua NAMA role global yang dimiliki user SAAT INI
        $globalRoleNames = $user->getRoleNames()->toArray();

        // 2. Cari ID role dari nama-nama tersebut
        $globalRoleIds = Role::whereIn('name', $globalRoleNames)->pluck('id');

        // 3. Hapus semua assignment di role_unit_assignments
        //    yang role_id-nya SUDAH TIDAK ADA LAGI di daftar role global.
        RoleUnitAssignment::where('user_id', $user->id)->whereNotIn('role_id', $globalRoleIds)->delete();
    }
}
