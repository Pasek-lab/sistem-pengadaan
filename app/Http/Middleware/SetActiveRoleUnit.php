<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetActiveRoleUnit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user) {
            $activeUnitRoleId = session('active_unit_role_id');

            // Cek session dengan nama relasi Anda
            // UBAH DI SINI: dari unitRoles() menjadi roleUnitAssignments()
            $unitRole = $activeUnitRoleId ? $user->roleUnitAssignments()->with(['role','unit'])->find($activeUnitRoleId) : null;

            if (!$unitRole) {
                session()->forget(['active_role_id', 'active_unit_id', 'active_unit_role_id']);

                // Ambil default pertama dari relasi Anda
                // UBAH DI SINI: dari unitRoles() menjadi roleUnitAssignments()
                $unitRole = $user->roleUnitAssignments()->with(['role','unit'])->first();
                if ($unitRole) {
                    session([
                        'active_role_id' => $unitRole->role->id,
                        'active_unit_id' => $unitRole->unit->id, // Pastikan relasi 'unit' ada di RoleUnitAssignment.php
                        'active_unit_role_id' => $unitRole->id,
                    ]);
                }
            }
        }

        return $next($request);
    }
}