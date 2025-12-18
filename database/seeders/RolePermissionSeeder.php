<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Reset Cached Roles/Permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // =================================================================
        // DEFINISI RESOURCE BERDASARKAN TIPE AKSES
        // =================================================================

        // GROUP A: Full CRUD (Read, Create, Update, Delete)
        // Resource standar untuk manajemen Admin/Operator
        $resourcesFullCrud = [
            'aset_head',
            'aset_detil',
            'blacklist',
            'jadwal_pengadaan',
            'master_berkas_pengadaan', // Master data jenis berkas (Admin)
            'master_cara_pengadaan',
            'master_identifikasi_kebutuhan',
            'pengadaan',
            'vendor', // Data vendor di sisi admin
            
            // Marketplace
            'marketplace_kategori', // Admin mengatur kategori
            'marketplace_produk',   // Vendor/Admin mengatur produk
        ];

        // GROUP B: Read Only
        // Resource yang hanya boleh dilihat, tidak boleh diubah via aplikasi
        $resourcesReadOnly = [
            'master_aset_lv1',
            'master_aset_lv2',
            'master_aset_lv3',
            'master_aset_lv4',
            'master_aset_lv5',
        ];

        // GROUP C: Read & Sync Only
        // Resource yang datanya disinkronisasi (mungkin dari API eksternal/HRIS)
        $resourcesReadSync = [
            'master_unit',
            'master_sdm',
        ];

        // GROUP D: Custom Berkas Vendor (Portal Vendor)
        // Mapping: Show -> read, Upload -> create, Hapus -> delete, (Tidak ada edit)
        $resourcesBerkasVendor = [
            'berkas_vendor_pengadaan',
        ];

        // GROUP E: Marketplace Storefront (Fitur Belanja User)
        // Mapping: Lihat Katalog -> read, Checkout/Add to Cart -> create
        $resourcesStorefront = [
            'marketplace_storefront',
        ];

        // =================================================================
        // EKSEKUSI PEMBUATAN PERMISSION
        // =================================================================

        // 1. Loop Full CRUD
        foreach ($resourcesFullCrud as $resource) {
            $actions = ['read', 'create', 'update', 'delete'];
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "pengadaan.{$resource}.{$action}"]);
            }
        }

        // 2. Loop Read Only
        foreach ($resourcesReadOnly as $resource) {
            Permission::firstOrCreate(['name' => "pengadaan.{$resource}.read"]);
        }

        // 3. Loop Read & Sync
        foreach ($resourcesReadSync as $resource) {
            Permission::firstOrCreate(['name' => "pengadaan.{$resource}.read"]);
            Permission::firstOrCreate(['name' => "pengadaan.{$resource}.sync"]);
        }

        // 4. Loop Berkas Vendor (Read, Create, Delete)
        foreach ($resourcesBerkasVendor as $resource) {
            $actions = ['read', 'create', 'delete'];
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "pengadaan.{$resource}.{$action}"]);
            }
        }

        // 5. Loop Storefront (Read, Create)
        foreach ($resourcesStorefront as $resource) {
            $actions = ['read', 'create'];
            foreach ($actions as $action) {
                Permission::firstOrCreate(['name' => "pengadaan.{$resource}.{$action}"]);
            }
        }

        // Permission Tambahan (Miscellaneous)
        Permission::firstOrCreate(['name' => 'pengadaan.pengadaan.verify']); // Contoh tombol verifikasi
        Permission::firstOrCreate(['name' => 'pengadaan.pengadaan.pilih_pemenang']); 


        // =================================================================
        // MANAJEMEN ROLE & ASSIGNMENT
        // =================================================================

        // Buat Role jika belum ada
        $admin       = Role::firstOrCreate(['name' => 'admin']);
        $user        = Role::firstOrCreate(['name' => 'user']);
        $operator    = Role::firstOrCreate(['name' => 'operator']);
        $verifikator = Role::firstOrCreate(['name' => 'verifikator']);
        $vendor      = Role::firstOrCreate(['name' => 'vendor']);

        // --- 1. ADMIN, OPERATOR, VERIFIKATOR ---
        // Mendapatkan SEMUA permission (Super user levels)
        $admin->syncPermissions(Permission::all());
        $operator->syncPermissions(Permission::all());
        $verifikator->syncPermissions(Permission::all());


        // --- 2. USER (Pegawai Biasa) ---
        // Logic: 
        // - Boleh Read semua data (Global Read).
        // - Boleh Belanja/Checkout di Marketplace (Storefront Create).
        // - TIDAK BOLEH manage produk/kategori (CRUD Backend).
        
        // Ambil semua permission 'read'
        $userPermissions = Permission::where('name', 'like', '%.read')->get();
        
        // Ambil permission 'create' KHUSUS untuk marketplace storefront (Checkout)
        $shoppingPermissions = Permission::where('name', 'like', 'pengadaan.marketplace_storefront.create')->get();
        
        // Gabungkan dan Sync
        $user->syncPermissions($userPermissions->merge($shoppingPermissions));


        // --- 3. VENDOR ---
        // Logic:
        // - Boleh kelola berkas vendor (Upload/Create, Lihat/Read, Hapus/Delete).
        // - Boleh kelola produk mereka sendiri (CRUD Marketplace Produk).
        
        $vendorPermissions = Permission::where('name', 'like', 'pengadaan.berkas_vendor_pengadaan.%') // Akses Berkas
                                     ->orWhere('name', 'like', 'pengadaan.marketplace_produk.%') // Akses Produk
                                     ->get();
                                     
        $vendor->syncPermissions($vendorPermissions);


        // =================================================================
        // BUAT USER DEFAULT (SysAdmin)
        // =================================================================
        
        $adminUser = User::firstOrCreate(
            ['username' => 'sysAdmin'], // Kunci pencarian agar tidak duplikat
            [
                'name'      => 'system admin',
                'email'     => 'admin@gmail.com',
                'password'  => Hash::make('changeme123'),
                'category'  => 'Other',
                'identitas' => null,
                'status'    => 1,
            ]
        );

        // Assign Role
        $adminUser->assignRole('admin');
        // $adminUser->assignRole('user'); // Opsional jika admin mau tes fitur user juga
    }
}