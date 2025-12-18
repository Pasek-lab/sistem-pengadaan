<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role_admin = Role::updateOrCreate(['name' => 'admin'], ['name' => 'admin']);
        $role_user = Role::updateOrCreate(['name' => 'user'], ['name' => 'user']);
        $role_operator = Role::updateOrCreate(['name' => 'operator'], ['name' => 'operator']);
        $role_verifikator = Role::updateOrCreate(['name' => 'verifikator'], ['name' => 'verifikator']);
        $role_pimpinan = Role::updateOrCreate(['name' => 'pimpinan'], ['name' => 'pimpinan']);
        $role_chairman = Role::updateOrCreate(['name' => 'chairman'], ['name' => 'chairman']);
        
        $permissions = Permission::updateOrCreate(['name' => 'view.dashboard'], ['name' => 'view.dashboard']);
        $permissions2 = Permission::updateOrCreate(['name' => 'view.user'], ['name' => 'view.user']);

        $role_admin->givePermissionTo($permissions);
        $role_admin->givePermissionTo($permissions2);
        $role_operator->givePermissionTo($permissions2);

        $user = User::find(1); // Ganti 1 dengan ID user yang sesuai

        $user->assignRole('admin', 'operator');
    }
}
