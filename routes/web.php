<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\pengadaan\PengadaanController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\PermissionController;
use App\Http\Controllers\master\MasterSdmController;
use App\Http\Controllers\master\MasterAsetController;
use App\Http\Controllers\master\MasterIdentifikasiKebutuhanController;
use App\Http\Controllers\master\MasterCaraPengadaanController;
use App\Http\Controllers\master\MasterUnitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AsetHeadController;
use App\Http\Controllers\AsetDetilController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\BlacklistController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\pengadaan\JadwalPengadaanController;
use App\Http\Controllers\portalVendor\VendorParticipationController;
use App\Http\Controllers\MasterBerkasPengadaanController;
use App\Http\Controllers\admin\MarketplaceKategoriController;
use App\Http\Controllers\portalVendor\ProdukController;
use App\Http\Controllers\SipepengController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

/// --------- Autentikasi SSO (CAS) ----------
Route::get('/login', [AuthController::class, 'loginSso'])->name('sso.login');
Route::get('/logout-sso', [AuthController::class, 'logoutSso'])->name('sso.logout');

// --------- Autentikasi Non-SSO ----------
Route::middleware('guest')->group(function () {
    Route::get('/login/non-sso', [AuthController::class, 'showLoginNonsso'])->name('login'); // Name 'login' penting agar redirect Laravel berfungsi
    Route::post('/login/non-sso', [AuthController::class, 'attemptLoginNonsso'])->name('login.attempt');
});

// // --------- Autentikasi ----------
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --------- Logout Umum (Non-SSO) ----------
    Route::post('/logout', [AuthController::class, 'logoutNonsso'])->name('logout');
});

Route::middleware(['auth', 'set.active_role_unit', 'role:admin'])->group(function () {
    // Gunakan ini untuk menangani semua aksi CRUD User
    Route::resource('users', UserController::class);

    // Route tambahan untuk role unit (jika masih diperlukan, letakkan di luar resource)
    Route::get('/users/{user}/assignments', [UserController::class, 'getUnitRoleAssignments'])->name('users.getAssignments');
    Route::put('/users/{user}/assignments', [UserController::class, 'updateUnitRoleAssignments'])->name('users.updateAssignments');
    Route::delete('/assignments/{assignment}', [UserController::class, 'destroyUnitRoleAssignment'])->name('assignments.destroy');

    // --------- Permission ----------
    Route::resource('permissions', PermissionController::class);

    // --------- Role ----------

    Route::get('/roles/{role}', [RoleController::class, 'show'])->name('roles.show');
    // routes/web.php
    Route::resource('users', UserController::class)->only(['show']);

    // Semua resource utama
    Route::resource('roles', RoleController::class)->only(['index', 'show', 'store', 'update', 'destroy']);

    // Endpoint khusus DataTables untuk daftar user di halaman show
    Route::get('/roles/{role}/users/datatable', [RoleController::class, 'usersDatatable'])->name('roles.users.datatable');

    // --- GRUP RUTE PROFIL BARU ---
});

Route::prefix('profile')
    ->name('profile.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/overview', [ProfileController::class, 'overview'])->name('overview');
        Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
        Route::post('/switch-role', [ProfileController::class, 'switchRole'])->name('switch-role');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/profile/update', [ProfileController::class, 'update'])->name('update');

        // Redirect dari URL dasar /profile ke /profile/overview
        Route::get('/', function () {
            return redirect()->route('profile.overview');
        });
    });

// --------- Master Cara Pengadaan ----------
Route::prefix('master-cara-pengadaan')
    ->name('master_cara_pengadaan.')
    ->middleware('auth')
    ->controller(MasterCaraPengadaanController::class)
    ->group(function () {
        Route::get('/', 'index')
            ->name('index')
            ->middleware('permission:pengadaan.master_cara_pengadaan.read');

        Route::post('/', 'store')
            ->name('store')
            ->middleware('permission:pengadaan.master_cara_pengadaan.create');

        Route::get('/{masterCaraPengadaan}/edit', 'edit')
            ->name('edit')
            ->middleware('permission:pengadaan.master_cara_pengadaan.update');

        Route::put('/{masterCaraPengadaan}', 'update')
            ->name('update')
            ->middleware('permission:pengadaan.master_cara_pengadaan.update');

        Route::delete('/{masterCaraPengadaan}', 'destroy')
            ->name('destroy')
            ->middleware('permission:pengadaan.master_cara_pengadaan.delete');
    });

// --------- Master Identifikasi Kebutuhan ----------
Route::prefix('master-identifikasi-kebutuhan')
    ->name('master_identifikasi_kebutuhan.')
    ->middleware('auth')
    ->controller(MasterIdentifikasiKebutuhanController::class)
    ->group(function () {
        Route::get('/', 'index')
            ->name('index')
            ->middleware('permission:pengadaan.master_identifikasi_kebutuhan.read');

        Route::post('/', 'store')
            ->name('store')
            ->middleware('permission:pengadaan.master_identifikasi_kebutuhan.create');

        Route::get('/{masterIdentifikasiKebutuhan}/edit', 'edit')
            ->name('edit')
            ->middleware('permission:pengadaan.master_identifikasi_kebutuhan.update');

        Route::put('/{masterIdentifikasiKebutuhan}', 'update')
            ->name('update')
            ->middleware('permission:pengadaan.master_identifikasi_kebutuhan.update');

        Route::delete('/{masterIdentifikasiKebutuhan}', 'destroy')
            ->name('destroy')
            ->middleware('permission:pengadaan.master_identifikasi_kebutuhan.delete');
    });

// --------- Pengadaan ----------
Route::prefix('pengadaans')
    ->name('pengadaans.') // Prefix nama otomatis ada titiknya
    ->middleware('auth')
    ->group(function () {

        // 1. Perbaikan: Hapus titik di depan nama (karena prefix sudah pakai titik)
        Route::get('/vendor-docs/{pengadaan}', [PengadaanController::class, 'vendorDocs'])
            ->name('vendor-docs')
            ->middleware('permission:pengadaan.pengadaan.read'); // Hasil: pengadaans.vendor-docs

        Route::get('/', [PengadaanController::class, 'index'])
            ->name('index')
            ->middleware('permission:pengadaan.pengadaan.read');

        Route::get('/create', [PengadaanController::class, 'create'])
            ->name('create')
            ->middleware('permission:pengadaan.pengadaan.create');

        Route::post('/', [PengadaanController::class, 'store'])
            ->name('store')
            ->middleware('permission:pengadaan.pengadaan.create');

        // Route AJAX
        Route::get('/search-aset-head', [PengadaanController::class, 'searchAsetHead'])
            ->name('search-aset-head')
            ->middleware('permission:pengadaan.pengadaan.create');

        Route::get('/{pengadaan}/edit', [PengadaanController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:pengadaan.pengadaan.update');

        Route::put('/{pengadaan}', [PengadaanController::class, 'update'])
            ->name('update')
            ->middleware('permission:pengadaan.pengadaan.update');

        Route::delete('/{pengadaan}', [PengadaanController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:pengadaan.pengadaan.delete');

        Route::put('/{pengadaan}/update-status', [PengadaanController::class, 'updateStatus'])
            ->name('updateStatus')
            ->middleware('permission:pengadaan.pengadaan.update');

        // 2. Perbaikan: Hapus '/pengadaans' di URL dan 'pengadaans.' di nama
        // Gunakan {pengadaan} atau {id} agar konsisten, sesuaikan dengan controller ($pengadaanId)
        Route::post('/{pengadaanId}/pilih-pemenang', [PengadaanController::class, 'pilihPemenang'])
            ->name('pilih-pemenang')
            ->middleware('permission:pengadaan.pengadaan.pilih_pemenang'); // Hasil: pengadaans.pilih-pemenang
    });


// --------- Master SDM ----------
Route::prefix('master-sdm')
    ->name('master.sdm.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [MasterSdmController::class, 'index'])
            ->name('index')
            ->middleware('permission:pengadaan.master_sdm.read');
        //function sync
    });

// --------- Master Unit ----------
Route::prefix('master-units')
    ->name('master.units.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [MasterUnitController::class, 'index'])
            ->name('index')
            ->middleware('permission:pengadaan.master_unit.read');
        //function sync
    });

// --------- Master Master Kode Aset ----------
Route::prefix('master-aset')
    ->name('master.aset.')
    ->middleware('auth')
    ->group(function () {
        // Route untuk menampilkan halaman index
        Route::get('level-1', [MasterAsetController::class, 'indexLv1'])
            ->name('lv1.index')
            ->middleware('permission:pengadaan.master_aset_lv1.read');
        Route::get('level-2', [MasterAsetController::class, 'indexLv2'])
            ->name('lv2.index')
            ->middleware('permission:pengadaan.master_aset_lv2.read');
        Route::get('level-3', [MasterAsetController::class, 'indexLv3'])
            ->name('lv3.index')
            ->middleware('permission:pengadaan.master_aset_lv3.read');
        Route::get('level-4', [MasterAsetController::class, 'indexLv4'])
            ->name('lv4.index')
            ->middleware('permission:pengadaan.master_aset_lv4.read');
        Route::get('level-5', [MasterAsetController::class, 'indexLv5'])
            ->name('lv5.index')
            ->middleware('permission:pengadaan.master_aset_lv5.read');
    });

Route::prefix('aset-head')
    ->name('aset-head.')
    ->middleware('auth')
    ->group(function () {
        // 1. Route Standar
        Route::get('/', [AsetHeadController::class, 'index'])
            ->name('index')
            ->middleware('permission:pengadaan.aset_head.read');
        Route::post('/', [AsetHeadController::class, 'store'])
            ->name('store')
            ->middleware('permission:pengadaan.aset_head.create');

        // 2. Route Custom (HARUS SEBELUM Route Dinamis /{asetHead})
        Route::get('/get-klasifikasi/{id}', [AsetHeadController::class, 'getKlasifikasiInfo'])
            ->name('get-klasifikasi')
            ->middleware('permission:pengadaan.aset_head.read');

        // 3. Route Dinamis (Model Binding)
        Route::get('/{asetHead}', [AsetHeadController::class, 'show'])
            ->name('show')
            ->middleware('permission:pengadaan.aset_head.read');
        Route::put('/{asetHead}', [AsetHeadController::class, 'update'])
            ->name('update')
            ->middleware('permission:pengadaan.aset_head.update');
        Route::delete('/{asetHead}', [AsetHeadController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:pengadaan.aset_head.delete');

        // 4. Route Aksi Lainnya
        Route::post('/{asetHead}/verifikasi', [AsetHeadController::class, 'verifikasi'])
            ->name('verifikasi')
            ->middleware('permission:pengadaan.aset_head.update');
        Route::patch('/{asetHead}/cancel-verifikasi', [AsetHeadController::class, 'cancelVerifikasi'])
            ->name('cancel-verifikasi')
            ->middleware('permission:pengadaan.aset_head.update');
        Route::post('/{asetHead}/realisasikan', [AsetHeadController::class, 'realisasikan'])
            ->name('realisasikan')
            ->middleware('permission:pengadaan.aset_head.update');
        Route::post('/{asetHead}/putihkan', [AsetHeadController::class, 'putihkan'])
            ->name('putihkan')
            ->middleware('permission:pengadaan.aset_head.update');
    });

Route::prefix('aset-detil') // Base URL: /aset-detil
    ->name('aset-detil.')
    ->middleware('auth')
    ->group(function () {
        // GET /aset-detil/{id}/edit (Untuk mengambil data JSON)
        Route::get('/{asetDetil}/edit', [AsetDetilController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:pengadaan.aset_detil.update');

        // POST /aset-detil (Untuk Create)
        Route::post('/', [AsetDetilController::class, 'store'])
            ->name('store')
            ->middleware('permission:pengadaan.aset_detil.create');

        // PUT /aset-detil/{id} (Untuk Update)
        Route::put('/{asetDetil}', [AsetDetilController::class, 'update'])
            ->name('update')
            ->middleware('permission:pengadaan.aset_detil.update');

        // DELETE /aset-detil/{id} (Untuk Hapus)
        Route::delete('/{asetDetil}', [AsetDetilController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:pengadaan.aset_detil.delete');

        // PATCH /aset-detil/bulk-update
        Route::patch('/bulk-update', [AsetDetilController::class, 'bulkUpdate'])
            ->name('bulk-update')
            ->middleware('permission:pengadaan.aset_detil.update');
    });

// --- MANAJEMEN VENDOR ---
Route::prefix('vendors')
    ->name('master.vendors.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [VendorController::class, 'index'])
            ->name('index')
            ->middleware('permission:pengadaan.vendor.read');
        Route::post('/', [VendorController::class, 'store'])
            ->name('store')
            ->middleware('permission:pengadaan.vendor.create');
        Route::get('/{vendor}/edit', [VendorController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:pengadaan.vendor.update');
        Route::put('/{vendor}', [VendorController::class, 'update'])
            ->name('update')
            ->middleware('permission:pengadaan.vendor.update');
        Route::delete('/{vendor}', [VendorController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:pengadaan.vendor.delete');
    });

// --- MANAJEMEN BLACKLIST VENDOR ---
Route::prefix('blacklists')
    ->name('master.blacklists.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [BlacklistController::class, 'index'])
            ->name('index')
            ->middleware('permission:pengadaan.blacklist.read');
        Route::post('/', [BlacklistController::class, 'store'])
            ->name('store')
            ->middleware('permission:pengadaan.blacklist.create');
        Route::get('/{blacklist}/edit', [BlacklistController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:pengadaan.blacklist.update');
        Route::put('/{blacklist}', [BlacklistController::class, 'update'])
            ->name('update')
            ->middleware('permission:pengadaan.blacklist.update');
        Route::delete('/{blacklist}', [BlacklistController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:pengadaan.blacklist.delete');
    });


Route::middleware(['auth'])->prefix('marketplace')->name('marketplace.')->group(function () {

    // 1. Halaman Utama (Index)
    // URL: /marketplace
    Route::get('/', [MarketplaceController::class, 'index'])
        ->name('index')
        ->middleware('permission:pengadaan.marketplace_storefront.read');

    // 2. Fitur Cart / Needs (WAJIB DITARUH SEBELUM ROUTE {slug})
    // URL: /marketplace/needs
    Route::get('/needs', [MarketplaceController::class, 'needsIndex'])
        ->name('needs.index')
        ->middleware('permission:pengadaan.marketplace_storefront.read');

    // URL: /marketplace/needs/checkout
    Route::post('/needs/checkout', [MarketplaceController::class, 'checkoutNeeds'])
        ->name('needs.checkout')
        ->middleware('permission:pengadaan.marketplace_storefront.create');

    // URL: /marketplace/needs/add/{slug}
    // Saya ubah namanya jadi 'needs.add' biar konsisten ada prefix marketplace.
    Route::post('/needs/add/{slug}', [MarketplaceController::class, 'addToNeeds'])
        ->name('needs.add')
        ->middleware('permission:pengadaan.marketplace_storefront.create');

    Route::delete('/needs/remove/{id}', [MarketplaceController::class, 'removeFromNeeds'])
        ->name('needs.remove')
        ->middleware('permission:pengadaan.marketplace_storefront.create');

    // 3. Fitur Compare (WAJIB DITARUH SEBELUM ROUTE {slug})
    Route::post('/compare/toggle', [MarketplaceController::class, 'toggleCompare'])
        ->name('compare.toggle')
        ->middleware('permission:pengadaan.marketplace_storefront.read');
    Route::delete('/compare/clear', [MarketplaceController::class, 'clearCompare'])
        ->name('compare.clear')
        ->middleware('permission:pengadaan.marketplace_storefront.read');
    Route::get('/compare/view', [MarketplaceController::class, 'compareIndex'])
        ->name('compare.index')
        ->middleware('permission:pengadaan.marketplace_storefront.read');

    // 4. Halaman Detail Produk (Dynamic Slug)
    // URL: /marketplace/{slug}
    // PENTING: Route ini HARUS ditaruh PALING BAWAH di dalam group ini.
    Route::get('/{slug}', [MarketplaceController::class, 'show'])
        ->name('show')
        ->middleware('permission:pengadaan.marketplace_storefront.read');
});

// Grup Route untuk Manajemen Jadwal Pengadaan
Route::middleware(['auth'])->prefix('manajemen-jadwal')->group(function () {

    // R (Read - Halaman Index & Endpoint DataTables)
    Route::get('jadwal-pengadaan', [JadwalPengadaanController::class, 'index'])
        ->name('jadwal-pengadaan.index')
        ->middleware('permission:pengadaan.jadwal_pengadaan.read');

    // C (Create - Menyimpan Data Baru)
    Route::post('jadwal-pengadaan', [JadwalPengadaanController::class, 'store'])
        ->name('jadwal-pengadaan.store')
        ->middleware('permission:pengadaan.jadwal_pengadaan.create');

    // E (Edit - Mengambil Data untuk Form Edit, menggunakan GET)
    Route::get('jadwal-pengadaan/{jadwalPengadaan}/edit', [JadwalPengadaanController::class, 'edit'])
        ->name('jadwal-pengadaan.edit')
        ->middleware('permission:pengadaan.jadwal_pengadaan.update');

    // U (Update - Memperbarui Data, menggunakan PUT/PATCH)
    Route::put('jadwal-pengadaan/{jadwalPengadaan}', [JadwalPengadaanController::class, 'update'])
        ->name('jadwal-pengadaan.update')
        ->middleware('permission:pengadaan.jadwal_pengadaan.update');

    // D (Delete - Menghapus Data)
    Route::delete('jadwal-pengadaan/{jadwalPengadaan}', [JadwalPengadaanController::class, 'destroy'])
        ->name('jadwal-pengadaan.destroy')
        ->middleware('permission:pengadaan.jadwal_pengadaan.delete');

    Route::get('/select/pengadaan', [JadwalPengadaanController::class, 'searchPengadaan'])
        ->name('api.select.pengadaan')
        ->middleware('permission:pengadaan.jadwal_pengadaan.create');
});

// ====================================================
// [BARU] GRUP PORTAL VENDOR - PARTISIPASI PENGADAAN
// ====================================================
Route::middleware(['auth'])
    ->prefix('portal-vendor')
    ->name('portal-vendor.')
    ->group(function () {

        // 1. Halaman Detail & Upload
        Route::get('/pengadaan/{id}', [VendorParticipationController::class, 'show'])
            ->name('pengadaan.show')
            ->middleware('permission:pengadaan.berkas_vendor_pengadaan.read');

        // 2. Proses Upload
        Route::post('/pengadaan/{id}/upload', [VendorParticipationController::class, 'upload'])
            ->name('pengadaan.upload')
            ->middleware('permission:pengadaan.berkas_vendor_pengadaan.create');

        // 3. Hapus File
        Route::delete('/pengadaan/{id}/berkas/{berkasId}', [VendorParticipationController::class, 'destroyFile'])
            ->name('pengadaan.destroy-file')
            ->middleware('permission:pengadaan.berkas_vendor_pengadaan.delete');
    });

// --- GRUP PORTAL VENDOR (Metode Manual AJAX) ---
Route::middleware(['auth'])
    ->prefix('portal-vendor/produk') // Semua URL diawali /portal-vendor/produk
    ->name('portal-vendor.produk.') // Semua nama rute diawali portal-vendor.produk.
    ->group(function () {

        // 1. Halaman Index (GET) - Menampilkan tabel DataTables
        Route::get('/', [ProdukController::class, 'index'])
            ->name('index')
            ->middleware('permission:pengadaan.marketplace_produk.read');

        // 2. Aksi Simpan (POST) - Dipanggil oleh modal-create
        Route::post('/', [ProdukController::class, 'store'])
            ->name('store')
            ->middleware('permission:pengadaan.marketplace_produk.create');

        // 3. Aksi Ambil Data Edit (GET) - Dipanggil tombol Edit
        // {produk} adalah route-model-binding
        Route::get('/{produk}/edit', [ProdukController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:pengadaan.marketplace_produk.update');

        // 4. Aksi Update (PUT) - Dipanggil oleh modal-edit
        Route::put('/{produk}', [ProdukController::class, 'update'])
            ->name('update')
            ->middleware('permission:pengadaan.marketplace_produk.update');

        // 5. Aksi Hapus (DELETE) - Dipanggil oleh modal-delete
        Route::delete('/{produk}', [ProdukController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:pengadaan.marketplace_produk.delete');
    });

Route::middleware(['auth'])
    ->prefix('admin/marketplace-kategori') // Semua URL diawali /admin/marketplace-kategori
    ->name('admin.marketplace-kategori.') // Semua nama rute diawali admin.marketplace-kategori.
    ->group(function () {

        // 1. Halaman Index (GET) - Menampilkan tabel DataTables
        Route::get('/', [MarketplaceKategoriController::class, 'index'])
            ->name('index')
            ->middleware('permission:pengadaan.marketplace_kategori.read');

        // 2. Aksi Simpan (POST) - Dipanggil oleh modal-create
        Route::post('/', [MarketplaceKategoriController::class, 'store'])
            ->name('store')
            ->middleware('permission:pengadaan.marketplace_kategori.create');

        // 3. Aksi Ambil Data Edit (GET) - Dipanggil tombol Edit
        Route::get('/{kategori}/edit', [MarketplaceKategoriController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:pengadaan.marketplace_kategori.update');

        // 4. Aksi Update (PUT) - Dipanggil oleh modal-edit
        // Kita gunakan PUT, tapi form-nya nanti POST + @method('PUT')
        Route::put('/{kategori}', [MarketplaceKategoriController::class, 'update'])
            ->name('update')
            ->middleware('permission:pengadaan.marketplace_kategori.update');

        // 5. Aksi Hapus (DELETE) - Dipanggil oleh modal-delete
        Route::delete('/{kategori}', [MarketplaceKategoriController::class, 'destroy'])
            ->name('destroy')
            ->middleware('permission:pengadaan.marketplace_kategori.delete');
    });


Route::middleware(['auth'])->group(function () {

    // Grouping agar URL lebih rapi (opsional, tapi disarankan)
    // URL nanti jadi: domain.com/master-data/berkas-pengadaan
    Route::prefix('master-data')->group(function () {

        // 1. READ (Halaman Index & Data JSON DataTables)
        // Method: GET
        // Fungsi: Menampilkan halaman awal DAN menangani request AJAX DataTables
        Route::get('/berkas-pengadaan', [MasterBerkasPengadaanController::class, 'index'])
            ->name('master-berkas.index')
            ->middleware('permission:pengadaan.master_berkas_pengadaan.read');

        // 2. CREATE (Simpan Data Baru)
        // Method: POST
        // Fungsi: Menerima data dari Modal Create
        Route::post('/berkas-pengadaan', [MasterBerkasPengadaanController::class, 'store'])
            ->name('master-berkas.store')
            ->middleware('permission:pengadaan.master_berkas_pengadaan.create');

        // 3. UPDATE (Simpan Perubahan)
        // Method: PUT (atau PATCH)
        // Fungsi: Menerima data update dari Modal Edit
        Route::put('/berkas-pengadaan/{id}', [MasterBerkasPengadaanController::class, 'update'])
            ->name('master-berkas.update')
            ->middleware('permission:pengadaan.master_berkas_pengadaan.update');

        // 4. DELETE (Hapus Data)
        // Method: DELETE
        // Fungsi: Menghapus data saat tombol tong sampah diklik
        Route::delete('/berkas-pengadaan/{id}', [MasterBerkasPengadaanController::class, 'destroy'])
            ->name('master-berkas.destroy')
            ->middleware('permission:pengadaan.master_berkas_pengadaan.delete');
    });
});


Route::get('/kosong', function () {
    return view('kosong');
})->name('kosong');

//Test Discord
