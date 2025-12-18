<aside class="app-sidebar bg-white shadow-sm border-end" data-bs-theme="light" style="padding-top:8px;">
    {{-- Bagian Brand / Logo aplikasi --}}
    <div class="sidebar-brand p-3 border-bottom">
        <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('images/logo-undiksha.png') }}" alt="Logo"
                class="brand-image me-2 rounded-circle shadow-sm" style="width:40px;height:40px;object-fit:contain;">
            <span class="fw-bold text-primary">GAPURA</span>
        </a>
    </div>

    {{-- Wrapper menu sidebar --}}
    <div class="sidebar-wrapper mt-2">
        <nav>
            <ul class="nav flex-column sidebar-menu px-2 my-2">

                {{-- Menu Dashboard (tanpa child menu) --}}
                @php $isDashboard = request()->routeIs('dashboard'); @endphp
                <li class="nav-item mb-1">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                        {{ $isDashboard ? 'bg-primary-subtle text-primary fw-semibold shadow-sm' : 'text-dark' }}"
                        aria-current="{{ $isDashboard ? 'page' : '' }}">
                        <i class="nav-icon bi bi-house {{ $isDashboard ? 'text-primary' : 'text-secondary' }}"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                {{-- Menu Marketplace (tanpa child menu) --}}
                @php
                    $isMarketplace = request()->routeIs('marketplace.index', 'marketplace.show');
                @endphp
                <li class="nav-item mb-1">
                    <a href="{{ route('marketplace.index') }}"
                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                        {{ $isMarketplace ? 'bg-primary-subtle text-primary fw-semibold shadow-sm' : 'text-dark' }}"
                        aria-current="{{ $isMarketplace ? 'page' : '' }}">
                        <i class="nav-icon bi bi-cart4 {{ $isMarketplace ? 'text-primary' : 'text-secondary' }}"></i>
                        <span>Marketplace</span>
                    </a>
                </li>

                {{-- Menu Pengadaan (dropdown dengan sub-menu) --}}
                @php
                    $isPengadaanOpen = request()->routeIs('aset-head.index', 'pengadaans.index', 'aset-head.show');
                    $isNeeds = request()->routeIs('aset-head.index', 'aset-head.show'); // route untuk Daftar Kebutuhan
                    $isPengadaans = request()->routeIs('pengadaans.index'); // route untuk Daftar Pengadaan

                @endphp

                <li class="nav-item mb-1">
                    {{-- Tombol utama Pengadaan --}}
                    <a class="nav-link d-flex justify-content-between align-items-center px-3 py-2 rounded-3 text-dark"
                        data-bs-toggle="collapse" href="#menuPengadaan" role="button"
                        aria-expanded="{{ $isPengadaanOpen ? 'true' : 'false' }}" aria-controls="menuPengadaan">
                        <span class="d-flex align-items-center gap-2">
                            <i
                                class="nav-icon bi bi-box-seam {{ $isPengadaanOpen ? 'text-primary' : 'text-secondary' }}"></i>
                            Pengadaan
                        </span>
                        <i
                            class="bi {{ $isPengadaanOpen ? 'bi-chevron-up text-primary' : 'bi-chevron-down text-secondary' }}"></i>
                    </a>

                    {{-- Sub-menu Pengadaan --}}
                    <div class="collapse {{ $isPengadaanOpen ? 'show' : '' }}" id="menuPengadaan">
                        <ul class="nav flex-column ms-4 mt-2 mb-2">
                            {{-- Sub-menu Daftar Kebutuhan --}}
                            <li class="nav-item mb-1">
                                <a href="{{ route('aset-head.index') }}"
                                    class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isNeeds ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                    <i class="bi bi-list-check {{ $isNeeds ? 'text-primary' : 'text-secondary' }}"></i>
                                    Daftar Kebutuhan
                                </a>
                            </li>
                            {{-- Sub-menu Daftar Pengadaan --}}
                            <li class="nav-item">
                                <a href="{{ route('pengadaans.index') }}"
                                    class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isPengadaans ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                    <i
                                        class="bi bi-card-checklist {{ $isPengadaans ? 'text-primary' : 'text-secondary' }}"></i>
                                    Daftar Pengadaan
                                </a>
                            </li>
                            {{-- Sub-menu Jadwal Pengadaan --}}

                        </ul>
                    </div>
                </li>

                @can('pengadaan.marketplace_produk.read')
                    @php $isProdukVendor = request()->routeIs('portal-vendor.produk.index'); @endphp
                    <li class="nav-item mb-1">
                        <a href="{{ route('portal-vendor.produk.index') }}"
                            class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                            {{ $isProdukVendor ? 'bg-primary-subtle text-primary fw-semibold shadow-sm' : 'text-dark' }}"
                            aria-current="{{ $isProdukVendor ? 'page' : '' }}">
                            <i class="nav-icon bi bi-shop {{ $isProdukVendor ? 'text-primary' : 'text-secondary' }}"></i>
                            <span>Manajemen Produk</span>
                        </a>
                    </li>
                @endcan

                {{-- Menu Master Data (dropdown dengan banyak sub-menu) --}}
                @php
                    $isMasterOpen = request()->routeIs(
                        'master.sdm.index',
                        'master.aset.lv1.index',
                        'master.aset.lv2.index',
                        'master.aset.lv3.index',
                        'master.aset.lv4.index',
                        'master.aset.lv5.index',
                        'master_identifikasi_kebutuhan.index',
                        'master_cara_pengadaan.index',
                        'master-berkas.index',
                        'master.units.index',
                        'master.vendors.index',
                        'master.blacklists.index',
                        'admin.marketplace-kategori.index',
                        'kosong',
                    );
                    $isKodeAset = request()->routeIs(
                        'master.aset.lv1.index',
                        'master.aset.lv2.index',
                        'master.aset.lv3.index',
                        'master.aset.lv4.index',
                        'master.aset.lv5.index',
                    );
                    $isIdentifikasi = request()->routeIs('master_identifikasi_kebutuhan.index');
                    $isCara = request()->routeIs('master_cara_pengadaan.index');
                    $isBerkas = request()->routeIs('master-berkas.index');
                    $isSDM = request()->routeIs('master.sdm.index');
                    $isUnit = request()->routeIs('master.units.index');
                    $isVendor = request()->routeIs('master.vendors.index');
                    $isBlacklist = request()->routeIs('master.blacklists.index');
                    $isKategori = request()->routeIs('admin.marketplace-kategori.index');
                @endphp

                @if (auth()->user()->hasRole('admin') || session('active_unit_id') == config('pengadaan.unit.pusat'))
                    <li class="nav-item mb-1">
                        {{-- Tombol utama Master Data --}}
                        <a class="nav-link d-flex justify-content-between align-items-center px-3 py-2 rounded-3 text-dark"
                            data-bs-toggle="collapse" href="#menuMaster" role="button"
                            aria-expanded="{{ $isMasterOpen ? 'true' : 'false' }}" aria-controls="menuMaster">
                            <span class="d-flex align-items-center gap-2">
                                <i
                                    class="nav-icon bi bi-database {{ $isMasterOpen ? 'text-primary' : 'text-secondary' }}"></i>
                                Master Data
                            </span>
                            <i
                                class="bi {{ $isMasterOpen ? 'bi-chevron-up text-primary' : 'bi-chevron-down text-secondary' }}"></i>
                        </a>

                        {{-- Sub-menu Master Data --}}
                        <div class="collapse {{ $isMasterOpen ? 'show' : '' }}" id="menuMaster">
                            <ul class="nav flex-column ms-4 mt-2 mb-2">
                                {{-- Sub-menu Kode Aset --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('master.aset.lv1.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isKodeAset ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i
                                            class="bi bi-upc-scan {{ $isKodeAset ? 'text-primary' : 'text-secondary' }}"></i>
                                        Kode Aset
                                    </a>
                                </li>
                                {{-- Sub-menu Identifikasi Kebutuhan --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('master_identifikasi_kebutuhan.index') }}" {{-- ganti sesuai route --}}
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isIdentifikasi ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}"
                                        data-bs-toggle="tooltip" data-bs-placement="right"
                                        title="Identifikasi Kebutuhan">
                                        <i
                                            class="bi bi-ui-checks-grid {{ $isIdentifikasi ? 'text-primary' : 'text-secondary' }}"></i>
                                        <span class="label">Identifikasi Kebutuhan</span>

                                    </a>
                                </li>
                                {{-- Sub-menu Cara Pengadaan --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('master_cara_pengadaan.index') }}" {{-- ganti sesuai route --}}
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isCara ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i class="bi bi-gear {{ $isCara ? 'text-primary' : 'text-secondary' }}"></i>
                                        Cara Pengadaan
                                    </a>
                                </li>
                                {{-- Sub-menu Jenis Dokumen --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('master-berkas.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isBerkas ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i
                                            class="bi bi-file-earmark-text {{ $isBerkas ? 'text-primary' : 'text-secondary' }}"></i>
                                        Jenis Dokumen
                                    </a>
                                </li>
                                {{-- Sub-menu SDM --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('master.sdm.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isSDM ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i class="bi bi-people {{ $isSDM ? 'text-primary' : 'text-secondary' }}"></i>
                                        SDM
                                    </a>
                                </li>
                                {{-- Sub-menu Unit Kerja --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('master.units.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isUnit ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i
                                            class="bi bi-building {{ $isUnit ? 'text-primary' : 'text-secondary' }}"></i>
                                        Unit Kerja
                                    </a>
                                </li>
                                {{-- Sub-menu Vendor --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('master.vendors.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isVendor ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i
                                            class="bi bi-briefcase {{ $isVendor ? 'text-primary' : 'text-secondary' }}"></i>
                                        Vendor
                                    </a>
                                </li>
                                {{-- Sub-menu Blacklist --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('master.blacklists.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isBlacklist ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i
                                            class="bi bi-person-x {{ $isBlacklist ? 'text-primary' : 'text-secondary' }}"></i>
                                        Daftar Blacklist
                                    </a>
                                </li>
                                <li class="nav-item mb-1">
                                    <a href="{{ route('admin.marketplace-kategori.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 {{ $isKategori ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}"
                                        data-bs-toggle="tooltip" data-bs-placement="right"
                                        title="Manajemen Kategori"> {{-- Tooltip agar saat di-hover muncul teks lengkap --}}

                                        {{-- Ikon (flex-shrink: 0 agar ikon tidak gepeng) --}}
                                        <i class="bi bi-tags-fill {{ $isKategori ? 'text-primary' : 'text-secondary' }}"
                                            style="flex-shrink: 0;"></i>

                                        {{-- Teks dengan Truncate (Titik-titik) --}}
                                        <span class="text-truncate">Manajemen Kategori</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                {{-- Menu Administrator (dropdown untuk User, Role, Permission) --}}
                @role('admin')
                    @php
                        $isAdminOpen = request()->routeIs(
                            'users.index',
                            'roles.index',
                            'permissions.index',
                            'roles.show',
                        );
                        $isUsers = request()->routeIs('users.index');
                        $isRoles = request()->routeIs('roles.index', 'roles.show');
                        $isPermissions = request()->routeIs('permissions.index');
                    @endphp
                    <li class="nav-item mb-1">
                        {{-- Tombol utama Administrator --}}
                        <a class="nav-link d-flex justify-content-between align-items-center px-3 py-2 rounded-3 text-dark"
                            data-bs-toggle="collapse" href="#menuAdmin" role="button"
                            aria-expanded="{{ $isAdminOpen ? 'true' : 'false' }}" aria-controls="menuAdmin">
                            <span class="d-flex align-items-center gap-2">
                                <i
                                    class="nav-icon bi bi-gear-wide-connected {{ $isAdminOpen ? 'text-primary' : 'text-secondary' }}"></i>
                                Administrator
                            </span>
                            <i
                                class="bi {{ $isAdminOpen ? 'bi-chevron-up text-primary' : 'bi-chevron-down text-secondary' }}"></i>
                        </a>

                        {{-- Sub-menu Administrator --}}
                        <div class="collapse {{ $isAdminOpen ? 'show' : '' }}" id="menuAdmin">
                            <ul class="nav flex-column ms-4 mt-2 mb-2">
                                {{-- Sub-menu User --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('users.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isUsers ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i class="bi bi-people {{ $isUsers ? 'text-primary' : 'text-secondary' }}"></i>
                                        User
                                    </a>
                                </li>
                                {{-- Sub-menu Role --}}
                                <li class="nav-item mb-1">
                                    <a href="{{ route('roles.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isRoles ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i
                                            class="bi bi-shield-lock {{ $isRoles ? 'text-primary' : 'text-secondary' }}"></i>
                                        Role
                                    </a>
                                </li>
                                {{-- Sub-menu Permission --}}
                                <li class="nav-item">
                                    <a href="{{ route('permissions.index') }}"
                                        class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3
                                    {{ $isPermissions ? 'bg-primary-subtle text-primary fw-semibold' : 'text-dark' }}">
                                        <i class="bi bi-key {{ $isPermissions ? 'text-primary' : 'text-secondary' }}"></i>
                                        Permission
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endrole
            </ul>
        </nav>
    </div>
</aside>
