<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\ValidationException;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Vendor::with(['blacklists', 'user']);

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('status_blacklist', function ($vendor) {
                    if ($vendor->isActivelyBlacklisted()) {
                        return '<span class="badge bg-danger">Blacklisted</span>';
                    }
                    return '<span class="badge bg-success">Clear</span>';
                })
                ->editColumn('pic', function ($vendor) {
                    return $vendor->pic ?? $vendor->user->name ?? '-';
                })
                // Menambahkan kolom no_telepon untuk ditampilkan di tabel jika perlu
                ->editColumn('no_telepon', function ($vendor) {
                    return $vendor->no_telepon ?? '-';
                })
                ->addColumn('action', function ($vendor) {
                    $editUrl = route('master.vendors.edit', $vendor->id);
                    $updateUrl = route('master.vendors.update', $vendor->id);
                    $deleteUrl = route('master.vendors.destroy', $vendor->id);

                    // Tombol Edit
                    $editBtn = '<button type="button" class="btn btn-sm btn-outline-success me-1 btn-edit"
                                    data-url="' . $editUrl . '"
                                    data-update-url="' . $updateUrl . '"
                                    title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>';

                    // Tombol Hapus
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#confirmDeleteModal" 
                                    data-url="' . $deleteUrl . '"
                                    data-name="' . htmlspecialchars($vendor->nama) . '"
                                    title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>';

                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->rawColumns(['status_blacklist', 'action'])
                ->make(true);
        }

        $roleName = 'vendor';
        $vendorUsers = User::role($roleName)
            ->whereDoesntHave('vendor', function ($query) {
                $query->withTrashed();
            })
            ->get(['id', 'name', 'username', 'identitas', 'email']);

        return view('vendor.index', compact('vendorUsers'));
    }

    public function store(Request $request)
    {
        try {
            $roleName = 'vendor';
            $vendorUserIds = User::role($roleName)->pluck('id');

            $validated = $request->validate([
                'nama'          => 'required|string|max:255|unique:vendor,nama',
                'alamat'        => 'required|string',
                'no_telepon'    => 'required|string|max:20', // Baru
                'email'         => 'required|email|max:100', // Baru
                'pic'           => 'required|string|max:255',
                'jabatan_pic'   => 'required|string|max:255',
                'jenis_jasa'    => 'required|string', // Baru
                'mou'           => 'required|string', // Baru

                // User ID Nullable sesuai migration
                'user_id'       => [
                    'nullable',
                    'integer',
                    Rule::in($vendorUserIds),
                    'unique:vendor,user_id',
                ],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validasi Gagal.',
                'messages' => $e->errors(),
            ], 422);
        }

        try {
            $vendor = Vendor::create($validated);
            return response()->json([
                'success' => 'Vendor baru berhasil ditambahkan.',
                'id' => $vendor->id,
            ], 201);
        } catch (\Exception $e) {
            Log::error("Gagal menyimpan vendor: {$e->getMessage()}");
            return response()->json([
                'error' => 'Terjadi kesalahan saat menyimpan data.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit(Vendor $vendor)
    {
        $roleName = 'vendor';
        $vendorUsers = User::role($roleName)
            ->where(function ($query) use ($vendor) {
                $query->whereDoesntHave('vendor', function ($q) {
                    $q->withTrashed();
                });
                if ($vendor->user_id) {
                    $query->orWhere('id', $vendor->user_id);
                }
            })
            // TAMBAHKAN 'email' DISINI
            ->get(['id', 'name', 'username', 'identitas', 'email']);

        return response()->json([
            'vendor' => $vendor,
            'vendorUsers' => $vendorUsers,
        ]);
    }

    public function update(Request $request, Vendor $vendor)
    {
        try {
            $roleName = 'vendor';
            $vendorUserIds = User::role($roleName)->pluck('id');

            $validated = $request->validate([
                'nama'          => ['required', 'string', 'max:255', Rule::unique('vendor', 'nama')->ignore($vendor->id)],
                'alamat'        => 'required|string',
                'no_telepon'    => 'required|string|max:20', // Baru
                'email'         => 'required|email|max:100', // Baru
                'pic'           => 'required|string|max:255',
                'jabatan_pic'   => 'required|string|max:255',
                'jenis_jasa'    => 'required|string', // Baru
                'mou'           => 'required|string', // Baru

                'user_id'       => [
                    'nullable',
                    'integer',
                    Rule::in($vendorUserIds),
                    Rule::unique('vendor', 'user_id')->ignore($vendor->id, 'id'),
                ],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'error' => 'Validasi Gagal Saat Update.',
                'messages' => $e->errors(),
            ], 422);
        }

        try {
            $vendor->update($validated);
            return response()->json([
                'success' => 'Data vendor berhasil diperbarui.',
                'id' => $vendor->id,
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal memperbarui vendor: {$e->getMessage()}");
            return response()->json([
                'error' => 'Terjadi kesalahan saat memperbarui data.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Vendor $vendor)
    {
        try {
            if ($vendor->pengadaans()->exists()) {
                return response()->json(['error' => 'Gagal menghapus! Vendor ini sedang terikat pada data Pengadaan.'], 422);
            }
            if ($vendor->blacklists()->exists()) {
                return response()->json(['error' => 'Gagal menghapus! Vendor ini memiliki histori Blacklist.'], 422);
            }

            $vendor->delete();
            return response()->json(['success' => 'Data vendor berhasil dihapus (soft delete).']);
        } catch (\Exception $e) {
            Log::error("Gagal menghapus vendor: {$e->getMessage()}");
            return response()->json(['error' => 'Terjadi kesalahan server saat menghapus data.'], 500);
        }
    }
}
