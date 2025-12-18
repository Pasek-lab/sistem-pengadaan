<?php

namespace App\Http\Controllers;

use App\Models\RoleUnitAssignment;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\MasterUnit as Unit;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Validation\ValidationException; // <-- TAMBAHKAN INI

class ProfileController extends Controller
{
    /**
     * Menampilkan tab overview profil.
     * (TIDAK ADA PERUBAHAN)
     */
    public function overview()
    {
        $user = User::with('roleUnitAssignments.role', 'roleUnitAssignments.unit')->find(Auth::id());

        $activeRole = Role::find(session('active_role_id'));
        $activeUnit = Unit::find(session('active_unit_id'));

        return view('profile.index', compact('user', 'activeRole', 'activeUnit'));
    }

    /**
     * Menampilkan tab settings profil.
     * (TIDAK ADA PERUBAHAN)
     */
    public function settings()
    {
        $user = User::with('roleUnitAssignments.role', 'roleUnitAssignments.unit')->find(Auth::id());

        $activeRole = Role::find(session('active_role_id'));
        $activeUnit = Unit::find(session('active_unit_id'));

        return view('profile.index', compact('user', 'activeRole', 'activeUnit'));
    }

    /**
     * Memproses aksi penggantian role aktif.
     * (SUDAH BENAR MENGGUNAKAN JSON)
     */
    public function switchRole(Request $request)
    {
        // 1. Validasi
        $request->validate(
            [
                'unit_role_id' => 'required|exists:role_unit_assignment,id',
            ],
            [
                'unit_role_id.required' => 'Anda harus memilih satu role.',
            ],
        );

        try {
            // Ambil data assignment dari database
            $unitRole = RoleUnitAssignment::with(['role', 'unit'])
                ->where('user_id', Auth::id())
                ->findOrFail($request->unit_role_id);

            // Simpan semua session key yang relevan
            session([
                'active_role_id' => $unitRole->role->id,
                'active_unit_id' => $unitRole->unit->id,
                'active_unit_role_id' => $unitRole->id,
            ]);

            // Kembalikan JSON Sukses
            return response()->json(
                [
                    'success' => 'Role berhasil diganti!',
                ],
                200,
            );
        } catch (\Exception $e) {
            // Kembalikan JSON Error
            return response()->json(
                [
                    'message' => 'Terjadi kesalahan internal: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * Memproses pembaruan data profil.
     * PERUBAHAN: Mengembalikan JSON Response.
     */
    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                // Cek unique email, kecuali untuk diri sendiri
                'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            ]);
        } catch (ValidationException $e) {
            // Tangkap dan kembalikan JSON untuk error Validasi
            return response()->json([
                'error' => 'Validasi Gagal.',
                'messages' => $e->errors(),
            ], 422); // 422 Unprocessable Content
        }

        try {
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->save();

            // GANTI DARI REDIRECT KE JSON
            return response()->json([
                'success' => 'Profil berhasil diperbarui!',
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email
                ]
            ]);
        } catch (\Exception $e) {
            // Tangkap error lainnya dan kembalikan JSON
            return response()->json([
                'error' => 'Gagal memperbarui profil.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}