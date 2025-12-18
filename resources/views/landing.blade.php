<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GAPURA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-undiksha.png') }}" />

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

    <!-- Tailwind (prefix + no preflight agar tidak bentrok Bootstrap) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            prefix: 'tw-',
            corePlugins: {
                preflight: false
            }
        }
    </script>

    <style>
        html,
        body {
            height: 100%;
            scroll-behavior: smooth;
        }

        /* === Latar belakang gradien lembut === */
        body {
            background: linear-gradient(180deg, #f7fafc 0%, #f2f6ff 40%, #ffffff 100%);
        }

        /* === Pola doodle dari public/images/bg-doodle.svg === */
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -3;
            pointer-events: none;
            opacity: .10;
            background-repeat: repeat;
            background-size: 420px 420px;
            background-image: url("/images/bg-doodle.svg");
        }

        /* === Lapisan pola titik halus === */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -2;
            background-image:
                radial-gradient(rgba(0, 56, 130, .07) 1px, transparent 1px),
                radial-gradient(rgba(0, 56, 130, .06) 1px, transparent 1px);
            background-size: 24px 24px, 32px 32px;
            background-position: 0 0, 12px 12px;
        }

        /* === Blob dekoratif opsional === */
        .bg-blob {
            position: fixed;
            z-index: -1;
            filter: blur(8px);
            pointer-events: none;
        }

        .bg-blob.right {
            right: -180px;
            top: -120px;
            width: 520px;
            height: 520px;
            background:
                radial-gradient(circle at 30% 30%, rgba(0, 56, 130, .18), transparent 60%),
                radial-gradient(circle at 70% 70%, rgba(0, 56, 130, .12), transparent 60%);
        }

        .bg-blob.left {
            left: -140px;
            bottom: -140px;
            width: 420px;
            height: 420px;
            background:
                radial-gradient(circle at 70% 30%, rgba(0, 56, 130, .10), transparent 60%),
                radial-gradient(circle at 30% 70%, rgba(0, 56, 130, .08), transparent 60%);
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(16px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        .animate-fadeUp {
            animation: fadeUp .6s ease-out both
        }

        .animate-fadeIn {
            animation: fadeIn .8s ease-in both
        }

        /* === Scroll cue di bawah hero === */
        #hero {
            position: relative;
        }

        .scroll-cue {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 70px;
            text-decoration: none;
        }

        #hero {
            position: relative;
            padding-bottom: 100px;
            /* kasih ruang ekstra */
        }

        .card-announce:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px -12px rgba(2, 6, 23, .16);
            border-color: rgba(0, 56, 130, .25);
        }

        .mini-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .25rem .5rem;
            border-radius: .5rem;
            background: #fff;
            border: 1px solid rgba(15, 23, 42, .08);
            font-weight: 600;
        }

        @keyframes charFadeUp {
            0% {
                opacity: 0;
                transform: translateY(8px)
            }

            100% {
                opacity: 1;
                transform: translateY(0)
            }
        }

        .char {
            display: inline-block;
            opacity: 0;
            animation: charFadeUp .5s ease forwards;
            white-space: pre;
        }
    </style>
</head>

<body>
    <!-- blobs dekoratif -->
    <div class="bg-blob right"></div>
    <div class="bg-blob left"></div>

    <!-- NAVBAR -->
    <nav id="mainNav" class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top tw-bg-[#003882]">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="#">
                <img src="https://cdn.undiksha.ac.id/wp-content/uploads/2021/12/27081301/logo-undiksha.png"
                    width="40" alt="Logo" class="me-2" />
                <div class="d-flex flex-column lh-sm text-white">
                    <span class="fs-6">Ganesha Pengadaan untuk Barang dan Jasa</span>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto d-flex gap-2 align-items-center">
                    @guest
                        <a href="{{ route('sso.login') }}" class="btn btn-light tw-text-[#003882] fw-semibold">Login via
                            SSO</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light">Login Non-SSO</a>
                    @endguest

                    @auth
                        <div class="text-white text-end lh-sm d-none d-lg-block">
                            <div class="fw-semibold">{{ Auth::user()->name }}</div>
                            <div class="small opacity-75">{{ Auth::user()->email ?? Auth::user()->identitas }}</div>
                        </div>

                        @if (session('auth_method') == 'sso')
                            <a href="{{ route('sso.logout') }}" class="btn btn-outline-light">Logout SSO</a>
                        @else
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light">Logout</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO 2 KOLOM -->
    <section id="hero" class="tw-min-h-screen d-flex align-items-center py-5">
        <div class="container px-4 px-lg-5">
            <div class="row align-items-center gy-4">
                <!-- KIRI -->
                <div class="col-12 col-lg-6">
                    <h1
                        class="animate-fadeIn title fw-bold display-2 tw-bg-gradient-to-r tw-from-[#003882] tw-to-[#0052cc] tw-bg-clip-text tw-text-transparent">
                        GAPURA
                    </h1>

                    <p class="reveal-chars subtitle lead fs-3 tw-text-slate-600 tw-mt-1">Ganesha Pengadaan untuk Barang dan Jasa<br>Universitas Pendidikan Ganesha</p>

                    <div class="tw-mt-10 animate-fadeIn" style="animation-delay:.22s">
                        <a href="#berita" class="btn btn-primary me-2">
                            <i class="fa-solid fa-clipboard-list me-1"></i> Lihat Tender Aktif
                        </a>
                        <a href="#panduan" class="btn btn-outline-secondary">
                            <i class="fa-regular fa-circle-question me-1"></i> Panduan Sistem
                        </a>
                    </div>
                </div>

                <!-- KANAN -->
                <div class="col-12 col-lg-6 text-center animate-fadeUp" style="animation-delay:.1s">
                    <img src="{{ asset('images/landing-page1.png') }}" alt="Ilustrasi pengadaan"
                        class="img-fluid rounded tw-w-[120%] tw-h-auto">
                </div>
            </div>
        </div>

        <a href="#berita" class="scroll-cue">
            <div class="tw-flex tw-flex-col tw-items-center tw-gap-1">
                <span class="tw-text-slate-500 tw-text-sm tw-font-medium">Scroll ke bawah untuk melihat berita</span>
                <i class="fa-solid fa-chevron-down tw-text-slate-500 tw-text-xl tw-animate-bounce"></i>
            </div>
        </a>
    </section>

    @php
        if (!function_exists('statusPengadaanDariJadwal')) {
            function statusPengadaanDariJadwal($pengadaan)
            {
                // 1. Cek Validasi Awal
                if (!$pengadaan->jadwals || $pengadaan->jadwals->isEmpty()) {
                    return ['label' => 'Belum Dijadwalkan', 'badge' => 'secondary', 'icon' => 'fa-calendar-xmark'];
                }

                $now = now();

                // 2. Ambil jadwal valid
                $jadwals = $pengadaan->jadwals
                    ->filter(fn($j) => $j->kegiatan !== 'Draft' && $j->timestamp_start)
                    ->values();

                if ($jadwals->isEmpty()) {
                    return ['label' => 'Belum Dijadwalkan', 'badge' => 'secondary', 'icon' => 'fa-calendar-xmark'];
                }

                // -----------------------------------------------------------
                // LOGIC BARU: LAST STARTED ACTIVITY (Kegiatan Terakhir Dimulai)
                // -----------------------------------------------------------
                
                // A. Ambil semua kegiatan yang SUDAH DIMULAI (Start <= Now)
                $startedActivities = $jadwals->filter(function ($j) use ($now) {
                    return \Carbon\Carbon::parse($j->timestamp_start)->lte($now);
                });

                // B. Jika ada kegiatan yang sudah mulai
                if ($startedActivities->isNotEmpty()) {
                    
                    // Urutkan berdasarkan TANGGAL MULAI PALING BARU (Descending)
                    // Jika tanggal sama, urutkan berdasarkan URUTAN (urutan besar menang)
                    $currentParams = $startedActivities->sort(function ($a, $b) {
                        $dateA = \Carbon\Carbon::parse($a->timestamp_start)->timestamp;
                        $dateB = \Carbon\Carbon::parse($b->timestamp_start)->timestamp;
                        
                        if ($dateA === $dateB) {
                            return $b->urutan <=> $a->urutan; // Descending urutan
                        }
                        return $dateB <=> $dateA; // Descending waktu
                    })->first();

                    // C. Cek apakah kegiatan ini SUDAH BERAKHIR?
                    // (Hanya jika ada timestamp_end dan End < Now)
                    $isEnded = false;
                    if ($currentParams->timestamp_end) {
                        $end = \Carbon\Carbon::parse($currentParams->timestamp_end)->endOfDay();
                        if ($now->gt($end)) {
                            $isEnded = true;
                        }
                    }

                    // D. Tentukan Output
                    if ($isEnded) {
                        // Jika kegiatan terakhir sudah selesai, cek apakah ini kegiatan paling akhir di list?
                        // Jika ya, berarti seluruh pengadaan selesai.
                        // Jika tidak, berarti sedang menunggu tahap berikutnya (Gap).
                        
                        // Cek apakah ini jadwal paling bontot secara urutan global?
                        $lastGlobal = $jadwals->sortByDesc('timestamp_start')->first();
                        
                        if ($currentParams->id === $lastGlobal->id) {
                            return [
                                'label' => $currentParams->kegiatan . ' (Selesai)',
                                'badge' => 'success',
                                'icon'  => 'fa-flag-checkered'
                            ];
                        } else {
                            // Cari nama kegiatan berikutnya (Next Step)
                            $nextActivity = $jadwals->where('timestamp_start', '>', $currentParams->timestamp_start)
                                                    ->sortBy('timestamp_start')
                                                    ->first();
                            $nextName = $nextActivity ? $nextActivity->kegiatan : 'Tahap Selanjutnya';

                            return [
                                'label' => 'Menunggu: ' . $nextName,
                                'badge' => 'light text-dark border',
                                'icon'  => 'fa-hourglass-half'
                            ];
                        }
                    } else {
                        // SEDANG BERLANGSUNG (Active)
                        // Logic styling badge
                        $kegiatan = strtolower($currentParams->kegiatan);
                        $badge = 'info'; 
                        $icon = 'fa-spinner fa-spin';

                        if (str_contains($kegiatan, 'pengumuman')) { $badge = 'primary'; $icon = 'fa-bullhorn'; }
                        if (str_contains($kegiatan, 'evaluasi')) { $badge = 'warning'; $icon = 'fa-magnifying-glass-chart'; }
                        if (str_contains($kegiatan, 'sanggah')) { $badge = 'danger'; $icon = 'fa-gavel'; }
                        if (str_contains($kegiatan, 'penetapan') || str_contains($kegiatan, 'kontrak')) { $badge = 'success'; $icon = 'fa-file-signature'; }
                        if (str_contains($kegiatan, 'selesai') || str_contains($kegiatan, 'finish')) { 
                            $badge = 'success'; $icon = 'fa-check-double'; // Icon diam utk selesai
                        }

                        return [
                            'label' => $currentParams->kegiatan,
                            'badge' => $badge,
                            'icon'  => $icon
                        ];
                    }
                }

                // E. Jika BELUM ADA SATUPUN yang dimulai (Semua jadwal di masa depan)
                $firstUpcoming = $jadwals->sortBy('timestamp_start')->first();
                return [
                    'label' => 'Persiapan: ' . ($firstUpcoming->kegiatan ?? '-'),
                    'badge' => 'secondary',
                    'icon'  => 'fa-boxes-packing'
                ];
            }
        }
    @endphp

    <!-- PENGUMUMAN (DB-driven) -->
    <section id="berita" class="py-5 mt-10 tw-bg-gradient-to-b tw-from-blue-50 tw-to-white">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold tw-text-3xl md:tw-text-4xl tw-text-slate-900 tw-leading-tight">BERITA PENGADAAN</h3>
                <p class="tw-text-slate-600 tw-font-medium">Berita terkait dengan pengadaan yang sedang berlangsung di
                    Undiksha</p>
            </div>



            <div class="row g-4">
                {{-- KIRI: Tender Aktif --}}
                <div class="col-12 col-lg-6">
                    <article
                        class="tw-relative tw-rounded-3xl tw-bg-white tw-p-8 tw-shadow-md hover:tw-shadow-xl tw-transition-all tw-duration-300 tw-ring-1 tw-ring-slate-200 tw-h-full tw-pb-6">
                        <div
                            class="tw-absolute tw-right-6 tw-top-6 tw-flex tw-h-10 tw-w-10 tw-items-center tw-justify-center tw-rounded-full tw-bg-blue-100 tw-text-blue-600 tw-shadow-sm">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>

                        <span
                            class="tw-inline-flex tw-items-center tw-gap-2 tw-rounded-full tw-bg-blue-100 tw-text-blue-700 tw-text-xs tw-font-semibold tw-px-3 tw-py-1.5">
                            <i class="fa-solid fa-clipboard-list"></i> Tender Aktif
                        </span>

                        <h4
                            class="tw-mt-3 tw-text-2xl md:tw-text-3xl tw-font-bold tw-text-slate-900 tw-text-center tw-border-b tw-border-slate-100 tw-pb-3">
                            Pengadaan yang Sedang Dibuka
                        </h4>

                        @forelse($tenderAktif as $p)
                            <section
                                class="tw-mt-5 tw-rounded-2xl tw-bg-gradient-to-br tw-from-blue-50 tw-to-blue-100/50 tw-p-5 tw-ring-1 tw-ring-blue-200 tw-shadow-sm hover:tw-shadow-md tw-transition">
                                <div class="tw-text-blue-900 tw-text-l md:tw-text-xl tw-font-bold tw-leading-tight">
                                    Pengumuman
                                    <span class="tw-text-blue-800">{{ $p->masterKebutuhan?->penjelasan ?? '-' }}</span>
                                    <span
                                        class="tw-text-slate-500 tw-text-base">({{ $p->created_at?->format('d M Y') }})</span>
                                </div>

                                @php
                                    $st = statusPengadaanDariJadwal($p);
                                @endphp

                                <div class="tw-text-sm tw-text-slate-700 tw-mt-3 d-flex align-items-center gap-2">
                                    <span>Status Tahapan:</span>
                                    <span class="badge bg-{{ $st['badge'] }} {{ ($st['badge'] == 'warning' || $st['badge'] == 'light') ? 'text-dark' : '' }} px-3 py-2 rounded-pill d-flex align-items-center gap-2 shadow-sm">
                                        <i class="fa-solid {{ $st['icon'] ?? 'fa-circle' }}"></i>
                                        {{ $st['label'] }}
                                    </span>
                                </div>

                                <div class="tw-text-sm tw-text-slate-700">
                                    Pemenang: <em>Belum ditentukan</em>
                                </div>

                                <p class="tw-mt-4 tw-text-slate-700 tw-text-sm md:tw-text-base">
                                    Universitas Pendidikan Ganesha akan melakukan paket pengadaan untuk aset berikut:
                                </p>

                                @if ($p->asetHeads->isNotEmpty())
                                    <ol
                                        class="tw-mt-2 tw-space-y-1.5 tw-text-sm md:tw-text-base tw-text-slate-700 ps-3">
                                        @foreach ($p->asetHeads as $a)
                                            <li>
                                                <strong>{{ $a->nama_aset ?? 'Nama aset belum ada' }}</strong>
                                                —
                                                <span>{{ $a->masterUnit->nama_unit ?? 'Unit tidak diketahui' }}</span>
                                                sejumlah <strong>{{ $a->jumlah ?? '-' }}</strong>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-primary tw-rounded-full tw-ms-1 btn-show-detail-landing"
                                                    data-pengadaan-json="{{ $p->toJson() }}"
                                                    data-aset-id="{{ $a->id }}">
                                                    <i class="fa-regular fa-file-lines me-1"></i> Lihat Detail
                                                </button>
                                            </li>
                                        @endforeach
                                    </ol>
                                @endif

                                <div class="tw-mt-4">
                                    <a class="toggle-collapse tw-inline-flex tw-items-center tw-gap-2 tw-rounded-full tw-bg-white tw-px-4 tw-py-2 tw-text-sm tw-font-semibold tw-text-blue-700 tw-ring-1 tw-ring-blue-200 hover:tw-bg-blue-50 tw-transition"
                                        data-bs-toggle="collapse" href="#jadwal-{{ $p->id }}" role="button"
                                        aria-expanded="false" aria-controls="jadwal-{{ $p->id }}">
                                        Show More <i class="fa-solid fa-chevron-down"></i>
                                    </a>

                                    <div id="jadwal-{{ $p->id }}" class="collapse tw-mt-3">
                                        <p class="tw-text-slate-700 tw-text-sm md:tw-text-base mb-2">Jadwal Pengadaan
                                            adalah sebagai berikut:
                                        </p>
                                        <ul
                                            class="list-unstyled tw-text-sm md:tw-text-base tw-text-slate-700 mb-3 tw-space-y-1">
                                            @php
                                                $jadwalsTampil = $p->jadwals->filter(function ($j) {
                                                    return $j->kegiatan !== 'Draft' && !is_null($j->timestamp_start);
                                                });
                                            @endphp

                                            @forelse ($jadwalsTampil->sortBy('urutan') as $j)
                                                <li>
                                                    <i class="fa-solid fa-calendar-day me-2 tw-text-blue-500"></i>
                                                    <strong>{{ $j->timestamp_start->isoFormat('D MMMM YYYY') }}</strong>
                                                    @if ($j->timestamp_end)
                                                        s/d
                                                        <strong>{{ $j->timestamp_end->isoFormat('D MMMM YYYY') }}</strong>
                                                    @else
                                                        s/d
                                                        <span class="tw-text-gray-500">TBA (To Be Announced)</span>
                                                    @endif
                                                    - {{ $j->kegiatan }}
                                                </li>
                                            @empty
                                                <li>
                                                    <i class="fa-solid fa-clock me-2 tw-text-gray-400"></i>
                                                    <span class="tw-text-gray-500 fst-italic">Jadwal belum
                                                        dipublikasikan.</span>
                                                </li>
                                            @endforelse
                                        </ul>

                                        <a class="toggle-collapse-less d-none tw-inline-flex tw-items-center tw-gap-2 tw-text-slate-500 hover:tw-text-blue-700 tw-text-sm tw-font-medium tw-transition"
                                            data-bs-toggle="collapse" href="#jadwal-{{ $p->id }}"
                                            role="button">
                                            Less
                                        </a>
                                    </div>
                                </div>
                            </section>
                        @empty
                            <div class="alert alert-info mb-0 mt-4">Belum ada tender aktif.</div>
                        @endforelse
                    </article>
                </div>

                {{-- KANAN: Tender Selesai --}}
<div class="col-12 col-lg-6">
    <article
        class="tw-relative tw-rounded-3xl tw-bg-white tw-p-8 tw-shadow-md hover:tw-shadow-xl tw-transition-all tw-duration-300 tw-ring-1 tw-ring-slate-200 tw-h-full tw-pb-6">
        <div
            class="tw-absolute tw-right-6 tw-top-6 tw-flex tw-h-10 tw-w-10 tw-items-center tw-justify-center tw-rounded-full tw-bg-emerald-100 tw-text-emerald-600 tw-shadow-sm">
            <i class="fa-solid fa-trophy"></i>
        </div>

        <span
            class="tw-inline-flex tw-items-center tw-gap-2 tw-rounded-full tw-bg-emerald-100 tw-text-emerald-700 tw-text-xs tw-font-semibold tw-px-3 tw-py-1.5">
            <i class="fa-solid fa-circle-check"></i> Pemenang Tender
        </span>

        <h4
            class="tw-mt-3 tw-text-2xl md:tw-text-3xl tw-font-bold tw-text-slate-900 tw-text-center tw-border-b tw-border-slate-100 tw-pb-3">
            Pengadaan yang Sudah Selesai
        </h4>

        @forelse($tenderSelesai as $p)
            @php
    $st = statusPengadaanDariJadwal($p);

    // Jika sudah ada pemenang → paksa status tahapan jadi “Selesai”
    if ($p->pemenang) {
        $st['label'] = 'Selesai';
        $st['badge'] = 'success';
        $st['icon']  = 'fa-flag-checkered';
    }
@endphp


            <section
                class="tw-mt-5 tw-rounded-2xl tw-bg-gradient-to-br tw-from-emerald-50 tw-to-emerald-100/40 tw-p-5 tw-ring-1 tw-ring-emerald-200 tw-shadow-sm hover:tw-shadow-md tw-transition">
                <div class="tw-text-emerald-900 tw-text-l md:tw-text-xl tw-font-bold tw-leading-tight">
                    Pengumuman
                    <span class="tw-text-emerald-800">{{ $p->masterKebutuhan?->penjelasan ?? '-' }}</span>
                    <span class="tw-text-slate-500 tw-text-base">
                        ({{ $p->created_at?->format('d M Y') }})
                    </span>
                </div>

                {{-- Status tahapan (konsisten dengan kiri) --}}
                <div class="tw-text-sm tw-text-slate-700 tw-mt-3 d-flex align-items-center gap-2">
                    <span>Status Tahapan:</span>
                    <span
                        class="badge bg-{{ $st['badge'] }} {{ ($st['badge'] == 'warning' || $st['badge'] == 'light') ? 'text-dark' : '' }} px-3 py-2 rounded-pill d-flex align-items-center gap-2 shadow-sm">
                        <i class="fa-solid {{ $st['icon'] ?? 'fa-circle' }}"></i>
                        {{ $st['label'] }}
                    </span>
                </div>

                <div class="tw-text-sm tw-text-slate-700 tw-mt-1">
                    Pemenang: <strong>{{ $p->pemenang?->nama ?? '-' }}</strong>
                </div>

                <p class="tw-mt-4 tw-text-slate-700 tw-text-sm md:tw-text-base">
                    Universitas Pendidikan Ganesha telah menetapkan pemenang untuk paket pengadaan
                    dengan aset berikut:
                </p>

                @if ($p->asetHeads->isNotEmpty())
                    <ol class="tw-mt-2 tw-space-y-1.5 tw-text-sm md:tw-text-base tw-text-slate-700 ps-3">
                        @foreach ($p->asetHeads as $a)
                            <li>
                                <strong>{{ $a->nama_aset ?? 'Nama aset belum ada' }}</strong>
                                —
                                <span>{{ $a->masterUnit->nama_unit ?? 'Unit tidak diketahui' }}</span>
                                sejumlah <strong>{{ $a->jumlah ?? '-' }}</strong>
                                <button type="button"
                                    class="btn btn-sm btn-outline-primary tw-rounded-full tw-ms-1 btn-show-detail-landing"
                                    data-pengadaan-json="{{ $p->toJson() }}"
                                    data-aset-id="{{ $a->id }}">
                                    <i class="fa-regular fa-file-lines me-1"></i> Lihat Detail
                                </button>
                            </li>
                        @endforeach
                    </ol>
                @endif

                <div class="tw-mt-4">
                    <a class="toggle-collapse tw-inline-flex tw-items-center tw-gap-2 tw-rounded-full tw-bg-white tw-px-4 tw-py-2 tw-text-sm tw-font-semibold tw-text-emerald-700 tw-ring-1 tw-ring-emerald-200 hover:tw-bg-emerald-50 tw-transition"
                        data-bs-toggle="collapse" href="#jadwal-{{ $p->id }}" role="button"
                        aria-expanded="false" aria-controls="jadwal-{{ $p->id }}">
                        Show More <i class="fa-solid fa-chevron-down"></i>
                    </a>

                    <div id="jadwal-{{ $p->id }}" class="collapse tw-mt-3">
                        <p class="tw-text-slate-700 tw-text-sm md:tw-text-base mb-2">
                            Jadwal pelaksanaan pengadaan:
                        </p>

                        <ul
                            class="list-unstyled tw-text-sm md:tw-text-base tw-text-slate-700 mb-3 tw-space-y-1">
                            @php
                                $jadwalsTampil = $p->jadwals->filter(function ($j) {
                                    return $j->kegiatan !== 'Draft' && !is_null($j->timestamp_start);
                                });
                            @endphp

                            @forelse ($jadwalsTampil->sortBy('urutan') as $j)
                                <li>
                                    <i class="fa-solid fa-calendar-day me-2 tw-text-emerald-500"></i>
                                    <strong>{{ $j->timestamp_start->isoFormat('D MMMM YYYY') }}</strong>
                                    @if ($j->timestamp_end)
                                        s/d
                                        <strong>{{ $j->timestamp_end->isoFormat('D MMMM YYYY') }}</strong>
                                    @else
                                        s/d
                                        <span class="tw-text-gray-500">TBA (To Be Announced)</span>
                                    @endif
                                    - {{ $j->kegiatan }}
                                </li>
                            @empty
                                <li>
                                    <i class="fa-solid fa-clock me-2 tw-text-gray-400"></i>
                                    <span class="tw-text-gray-500 fst-italic">Data jadwal tidak tersedia.</span>
                                </li>
                            @endforelse
                        </ul>

                        <a class="toggle-collapse-less d-none tw-inline-flex tw-items-center tw-gap-2 tw-text-slate-500 hover:tw-text-emerald-700 tw-text-sm tw-font-medium tw-transition"
                            data-bs-toggle="collapse" href="#jadwal-{{ $p->id }}" role="button">
                            Less <i class="fa-solid fa-chevron-up"></i>
                        </a>
                    </div>
                </div>
            </section>
        @empty
            <div
                class="tw-flex tw-flex-col tw-items-center tw-justify-center tw-bg-slate-50 tw-rounded-2xl tw-border tw-border-dashed tw-border-slate-200 tw-py-10 tw-text-center tw-text-slate-500 tw-space-y-3 tw-mt-6">
                <div
                    class="tw-flex tw-h-12 tw-w-12 tw-items-center tw-justify-center tw-rounded-full tw-bg-slate-100 tw-text-blue-500 tw-shadow-inner">
                    <i class="fa-solid fa-circle-info fa-lg"></i>
                </div>
                <div>
                    <h6 class="tw-text-base tw-font-semibold tw-text-slate-700">Belum Ada Pengadaan</h6>
                    <p class="tw-text-sm tw-text-slate-500 tw-mt-1">
                        Saat ini belum ada pengadaan yang memiliki pemenang vendor.
                    </p>
                </div>
            </div>
        @endforelse
    </article>
</div>

            </div>
        </div>
    </section>

    <!-- MODAL DETAIL PENGADAAN (LANDING) -->
    <div class="modal fade" id="modalDetailPengadaanLanding" tabindex="-1"
        aria-labelledby="modalDetailPengadaanLandingLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                            style="width:44px; height:44px;">
                            <i class="bi bi-card-checklist fs-4"></i>
                        </div>
                        <h5 class="modal-title fw-semibold text-primary" id="modalCreateAsetHeadLabel">
                            Detail Pengadaan
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-3">
                    <h5 class="fw-bold mb-3" id="modal-detail-nama-kebutuhan">[Nama Kebutuhan]</h5>

                    <div id="modal-detail-pemenang-wrap" class="mb-3" style="display: none;">
                        <span class="badge bg-success-subtle text-success-emphasis fs-6 px-3 py-2 rounded-pill">
                            <i class="bi bi-trophy-fill me-2"></i>
                            Pemenang: <span id="modal-detail-pemenang-nama"></span>
                        </span>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold">Rincian Aset:</h6>
                        <div id="modal-detail-asethead-list"></div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="tw-bg-[#003882] text-white">
        <div class="container py-3 d-flex justify-content-between align-items-center">
            <strong>{{ date('Y') }} © Universitas Pendidikan Ganesha</strong>
            <a href="https://linktr.ee/upttik_undiksha" class="text-white">Butuh Bantuan?</a>
        </div>
    </footer>

    <script>
        function revealChars(selector, baseDelay = 0, step = 40) {
            document.querySelectorAll(selector).forEach(el => {
                const nodes = Array.from(el.childNodes);
                el.textContent = '';

                let i = 0;
                const addChar = ch => {
                    const span = document.createElement('span');
                    span.className = 'char';
                    span.style.animationDelay = (baseDelay + i * step) + 'ms';
                    if (ch === ' ') span.innerHTML = '&nbsp;';
                    else span.textContent = ch;
                    el.appendChild(span);
                    i++;
                };

                nodes.forEach(node => {
                    if (node.nodeType === 3) {
                        for (const ch of node.nodeValue) {
                            if (ch === '\n' || ch === '\r') {
                                el.appendChild(document.createElement('br'));
                            } else {
                                addChar(ch);
                            }
                        }
                    } else if (node.nodeType === 1 && node.tagName === 'BR') {
                        el.appendChild(document.createElement('br'));
                    } else if (node.nodeType === 1) {
                        for (const ch of node.textContent) {
                            if (ch === '\n' || ch === '\r') el.appendChild(document.createElement('br'));
                            else addChar(ch);
                        }
                    }
                });
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            revealChars('.reveal-chars.title', 0, 45);
            revealChars('.reveal-chars.subtitle', 400, 28);

            document.querySelectorAll('.collapse').forEach(function(c) {
                c.addEventListener('show.bs.collapse', function() {
                    // cari tombol "Show More" berdasarkan href, bukan data-bs-target
                    const showBtn = document.querySelector(
                        `a.toggle-collapse[href="#${this.id}"]`
                    );
                    const lessBtn = this.querySelector('.toggle-collapse-less');
                    if (showBtn) showBtn.classList.add('d-none'); // Sembunyikan "Show More"
                    if (lessBtn) lessBtn.classList.remove('d-none'); // Tampilkan "Less"
                });

                c.addEventListener('hide.bs.collapse', function() {
                    const showBtn = document.querySelector(
                        `a.toggle-collapse[href="#${this.id}"]`
                    );
                    const lessBtn = this.querySelector('.toggle-collapse-less');
                    if (showBtn) showBtn.classList.remove('d-none'); // Tampilkan lagi "Show More"
                    if (lessBtn) lessBtn.classList.add('d-none'); // Sembunyikan "Less"
                });
            });

            const modalElement = document.getElementById('modalDetailPengadaanLanding');
            if (!modalElement) return;

            const modal = new bootstrap.Modal(modalElement);

            const modalNamaKebutuhan = document.getElementById('modal-detail-nama-kebutuhan');
            const modalPemenangWrap = document.getElementById('modal-detail-pemenang-wrap');
            const modalPemenangNama = document.getElementById('modal-detail-pemenang-nama');
            const modalAsetHeadList = document.getElementById('modal-detail-asethead-list');

            document.querySelectorAll('.btn-show-detail-landing').forEach(button => {
                button.addEventListener('click', function() {
                    const data = JSON.parse(this.getAttribute('data-pengadaan-json'));
                    const spesificAsetId = this.getAttribute('data-aset-id');

                    modalAsetHeadList.innerHTML = '';

                    modalNamaKebutuhan.textContent = data.master_kebutuhan?.penjelasan ||
                        'Detail Pengadaan';

                    if (data.pemenang) {
                        modalPemenangNama.textContent = data.pemenang.nama;
                        modalPemenangWrap.style.display = 'block';
                    } else {
                        modalPemenangWrap.style.display = 'none';
                    }

                    let asetToShow = [];
                    if (spesificAsetId) {
                        const foundAset = data.aset_heads.find(a => a.id == spesificAsetId);
                        if (foundAset) asetToShow.push(foundAset);
                    } else {
                        asetToShow = data.aset_heads;
                    }

                    if (asetToShow && asetToShow.length > 0) {
                        asetToShow.forEach(asetHead => {
                            let summaryHtml = '';

                            if (asetHead.detil_summary && asetHead.detil_summary.length >
                                0) {

                                // === TABEL RINCIAN ASET (BARU) ===
                                summaryHtml = `
                                    <div class="table-responsive mt-3">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width:6%;">No</th>
                                                    <th style="width:35%">Merk / Nama</th>
                                                    <th style="width:25%;">Tipe</th>
                                                    <th style="width:14%;">Jumlah</th>
                                                    <th style="width:20%;">Nilai Perolehan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                `;

                                asetHead.detil_summary.forEach((summary, index) => {
                                    let nilaiRupiah = new Intl.NumberFormat(
                                        'id-ID', {
                                            style: 'currency',
                                            currency: 'IDR',
                                            minimumFractionDigits: 0,
                                            maximumFractionDigits: 0
                                        }).format(summary.nilai_perolehan_awal);

                                    summaryHtml += `
                                                <tr>
                                                    <td class="text-muted small">${index + 1}</td>
                                                    <td>
                                                        <span class="fw-semibold">${summary.merk || 'N/A'}</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-muted small">${summary.tipe || 'N/A'}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold">${summary.jumlah_aset} unit</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold">${nilaiRupiah}</span>
                                                    </td>
                                                </tr>
                                    `;
                                });

                                summaryHtml += `
                                            </tbody>
                                        </table>
                                    </div>
                                `;
                            } else {
                                summaryHtml =
                                    '<div class="alert alert-light text-center small mt-2 py-2">Tidak ada rincian detil.</div>';
                            }

                            modalAsetHeadList.innerHTML += `
                                <div class="bg-light border rounded-3 p-3 mb-3 shadow-sm">
                                    <h6 class="fw-bold text-primary mb-0">
                                        ${asetHead.nama_aset}
                                    </h6>
                                    ${summaryHtml}
                                </div>
                            `;
                        });
                    } else {
                        modalAsetHeadList.innerHTML =
                            '<p class="text-muted">Data aset tidak ditemukan.</p>';
                    }

                    modal.show();
                });
            });

        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
