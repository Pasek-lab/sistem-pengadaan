<?php

namespace App\Http\View\Composers;

use App\Models\MasterUnit;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use App\Models\MasterUnit as Unit; // Pastikan namespace model Unit Anda benar
use Illuminate\Support\Facades\Auth;

class ActiveRoleComposer
{
    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        $activeRole = null;
        $activeUnit = null;

        // Hanya jalankan jika user sudah login
        if (Auth::check()) {
            $activeRole = Role::find(session('active_role_id'));
            $activeUnit = Unit::find(session('active_unit_id'));
        }

        // Kirim data ke view
        $view->with('activeRole', $activeRole)
             ->with('activeUnit', $activeUnit);
    }
}