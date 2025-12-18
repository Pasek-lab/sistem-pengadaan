<header class="app-header-wrapper">

    {{-- NAVBAR UTAMA --}}
    <nav class="app-header navbar navbar-expand bg-body shadow-sm py-2 sticky-top"
        style="--bs-navbar-padding-y:.35rem; min-height: 64px;">
        <div class="container-fluid d-flex justify-content-between align-items-center">

            {{-- Kiri: Judul + Breadcrumb --}}
            <div class="d-flex flex-column align-items-start">
                <h1 class="h6 fw-semibold mb-0" style="color:#111827; line-height:1.25; font-size: 1.05rem;">
                    @yield('page_title', 'GAPURA')
                </h1>

                <ol class="breadcrumb mb-0 p-0 small text-muted" style="background:transparent; font-size: 0.85rem;">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Home</a>
                    </li>
                    @yield('breadcrumb')
                </ol>
            </div>

            {{-- Kanan: Profil --}}
            <ul class="navbar-nav align-items-center ms-auto">
                @auth
                    @php
                        $cartCount = count(session('marketplace_needs', []));
                    @endphp

                    <li class="nav-item me-3"> {{-- Tambah margin kanan (me-3) biar ada jarak ke profil --}}
                        <a href="{{ route('marketplace.needs.index') }}"
                            class="btn btn-light position-relative text-secondary border shadow-sm d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px; border-radius: 50%;" title="Lihat Keranjang Pengajuan">

                            <i class="bi bi-cart3 fs-5"></i>

                            @if ($cartCount > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
                                    {{ $cartCount }}
                                    <span class="visually-hidden">item</span>
                                </span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link d-flex align-items-center" data-bs-toggle="dropdown" href="#"
                            aria-expanded="false">
                            @if (Auth::user()->avatar_url)
                                <img src="{{ Auth::user()->avatar_url }}" class="rounded-circle shadow-sm" alt="avatar"
                                    width="32" height="32">
                            @else
                                <div class="avatar-fallback rounded-circle shadow-sm d-flex align-items-center justify-content-center bg-primary text-white fw-bold"
                                    style="width:32px;height:32px;font-size:.85rem;font-weight:600;">
                                    {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                </div>
                            @endif
                        </a>

                        <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 p-0"
                            style="min-width:320px;">
                            <div class="p-3 d-flex gap-3">
                                @if (Auth::user()->avatar_url)
                                    <img src="{{ Auth::user()->avatar_url }}" class="rounded-3" alt="avatar"
                                        width="56" height="56">
                                @else
                                    <div class="avatar-fallback rounded-3 d-flex align-items-center justify-content-center bg-primary text-white fw-bold"
                                        style="width:56px;height:56px;font-size:1.25rem;">
                                        {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                    </div>
                                @endif

                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <h6 class="mb-0 text-dark">{{ Auth::user()->name }}</h6>
                                        @if (Auth::user()->status == 1)
                                            <span class="badge"
                                                style="background:#e8f6ee;color:#198754;border:1px solid #bfe7d2;">Aktif</span>
                                        @else
                                            <span class="badge"
                                                style="background:#fcebea;color:#dc3545;border:1px solid #f5c6cb;">Nonaktif</span>
                                        @endif
                                    </div>
                                    <div class="small text-muted mt-1">
                                        {{ Auth::user()->identitas ?? '-' }}<br>
                                        @if ($activeRole && $activeUnit)
                                            <strong id="js-active-role-name">{{ $activeRole->name }}</strong> @ <span
                                                id="js-active-role-unit">{{ $activeUnit->nama_unit }}</span>
                                        @else
                                            {{ Auth::user()->roles->pluck('name')->join(', ') }}
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- ===================== SWITCH ROLE (ASLI) ===================== --}}
                            @php
                                // Ambil ID assignment yang aktif dari session
                                // (Ini diset di ProfileController@switchRole)
                                $activeAssignmentId = session('active_unit_role_id');
                            @endphp

                            <div class="px-3 pt-2">
                                <div class="text-muted small mb-2">Ganti Role</div>
                            </div>

                            <div class="px-2 pb-2">
                                <ul class="list-unstyled mb-0" id="js-role-list" style="max-height: 280px; overflow:auto;">

                                    {{-- Kita looping data role ASLI dari user --}}
                                    @foreach (auth()->user()->roleUnitAssignments as $assignment)
                                        @php $isActive = $assignment->id === $activeAssignmentId; @endphp

                                        <li class="mb-1">
                                            {{-- Setiap item adalah FORM --}}
                                            <form action="{{ route('profile.switch-role') }}" method="POST"
                                                class="d-grid form-switch-role">
                                                @csrf
                                                <input type="hidden" name="unit_role_id" value="{{ $assignment->id }}">

                                                <button type="submit"
                                                    class="w-100 text-start btn border-0 px-3 py-2 d-flex align-items-start gap-2 js-role-item {{ $isActive ? 'active' : '' }}"
                                                    style="{{ $isActive ? 'background:#e8f1ff;' : 'background:transparent;' }}"
                                                    {{-- Tombol yg aktif kita disable --}} {{ $isActive ? 'disabled' : '' }}>

                                                    <span class="mt-1 indicator"
                                                        style="width:18px;display:inline-flex;align-items-center;justify-content:center;">
                                                        @if ($isActive)
                                                            <i class="bi bi-check2 text-primary"></i>
                                                        @else
                                                            <span class="rounded-circle border"
                                                                style="width:14px;height:14px;display:inline-block;"></span>
                                                        @endif
                                                    </span>

                                                    <span class="flex-grow-1">
                                                        <strong
                                                            class="text-capitalize">{{ $assignment->role->name ?? 'N/A' }}</strong>
                                                        <small
                                                            class="text-muted d-block">{{ $assignment->unit->nama_unit ?? 'N/A' }}</small>
                                                    </span>

                                                    {{-- Tambahkan spinner untuk loading --}}
                                                    <span
                                                        class="spinner-border spinner-border-sm text-secondary ms-auto me-2"
                                                        role="status" style="display: none;">
                                                    </span>

                                                </button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            {{-- =================== /SWITCH ROLE =================== --}}

                            <div class="p-3 d-flex justify-content-between align-items-center gap-2 border-top">
                                <a href="{{ route('profile.overview') }}"
                                    class="btn btn-outline-secondary flex-fill d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-person-circle"></i><span>Profil</span>
                                </a>

                                @if (session('auth_method') == 'sso')
                                    <a href="{{ route('sso.logout') }}"
                                        class="btn btn-outline-danger flex-fill d-flex align-items-center justify-content-center gap-2">
                                        <i class="bi bi-box-arrow-right"></i><span>Log Out</span>
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('logout') }}" class="flex-fill m-0">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2">
                                            <i class="bi bi-box-arrow-right"></i><span>Log Out</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

</header>
