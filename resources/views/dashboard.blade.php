@extends('layouts.app')
@section('page_title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active text-black" aria-current="page">
        Dashboard
    </li>
@endsection

@section('content')

    {{-- ========== LOADING SKELETON ========== --}}
    <div id="dashboard-skeleton" class="row g-3 mt-2">
        @for ($i = 0; $i < 4; $i++)
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box shadow-sm border-0 rounded-3 bg-white placeholder-glow p-3">
                    <span class="placeholder col-3 me-3 rounded-circle" style="height:50px;width:50px;"></span>
                    <div class="info-box-content flex-grow-1">
                        <div class="placeholder col-6 mb-2"></div>
                        <div class="placeholder col-4"></div>
                    </div>
                </div>
            </div>
        @endfor
    </div>


    {{-- ========== DASHBOARD UTAMA ========== --}}
    <div id="dashboard-content" style="display:none; opacity:0; transition:opacity 0.6s ease;">

        {{-- ========================================================== --}}
        {{-- === INI LOGIKA BARU UNTUK MEMILIH TAMPILAN DASHBOARD === --}}
        {{-- ========================================================== --}}

        @if (isset($activeRole) && $activeRole->name == 'operator')
            {{-- (Data ini sudah otomatis terfilter per-unit oleh Controller Anda) --}}

            <div class="row g-3 mt-2">
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100"
                        style="border-color:#e5e7eb;">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:50px; height:50px; background-color:rgba(37,99,235,0.1);">
                                <i class="bi bi-file-earmark-plus fs-4 text-primary"></i>
                            </div>
                        </div>
                        <div>
                            <div class="info-box-content">
                                <div class="info-box-text text-secondary">Kebutuhan</div>
                                <div class="info-box-number fw-bold fs-5">{{ $diajukan }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100"
                        style="border-color:#e5e7eb;">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:50px; height:50px; background-color:rgba(250,204,21,0.15);">
                                <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                            </div>
                        </div>
                        <div>
                            <div class="info-box-content">
                                <div class="info-box-text text-secondary">Revisi Kebutuhan</div>
                                <div class="info-box-number fw-bold fs-5">{{ $diverifikasi }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100"
                        style="border-color:#e5e7eb;">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:50px; height:50px; background-color:rgba(59,130,246,0.1);">
                                <i class="bi bi-box-seam fs-4 text-info"></i>
                            </div>
                        </div>
                        <div class="info-box-content">
                            <div class="info-box-text text-secondary">Pengadaan</div>
                            <div class="info-box-number fw-bold fs-5">{{ $disetujui }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100"
                        style="border-color:#e5e7eb;">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:50px; height:50px; background-color:rgba(34,197,94,0.1);">
                                <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                            </div>
                        </div>
                        <div class="info-box-content">
                            <div class="info-box-text text-secondary">Sudah Direalisasikan</div>
                            <div class="info-box-number fw-bold fs-5">{{ $revisi }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel-tabel untuk Operator --}}
            <div class="row g-3 mt-3">
                <div class="col-12 col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Daftar Aset Dengan Status: <span
                                        class="badge bg-primary text-white">Kebutuhan</span>
                                </h6>
                                <a href="{{ route('aset-head.index') }}?status=1" class="small text-decoration-none">Lihat
                                    Semua</a>
                            </div>

                            @if ($listKebutuhan->isEmpty())
                                <div class="text-muted small text-center p-3">Tidak ada aset berstatus kebutuhan.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-borderless mb-0">
                                        <thead class="small text-secondary">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Unit</th>
                                                <th class="text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($listKebutuhan as $aset)
                                                <tr>
                                                    <td class="small">{{ $loop->iteration }}</td>
                                                    <td class="small">
                                                        <div class="fw-semibold">{{ $aset->nama_aset }}</div>
                                                    </td>
                                                    <td class="small">{{ $aset->masterUnit->nama_unit ?? 'N/A' }}
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="{{ route('aset-head.show', $aset->id) }}"
                                                            class="btn btn-sm btn-outline-primary">Lihat</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Daftar Aset Dengan Status: <span
                                        class="badge bg-warning text-black">Revisi</span></h6>
                                <a href="{{ route('aset-head.index') }}?status=2" class="small text-decoration-none">Lihat
                                    Semua</a>
                            </div>

                            @if ($listRevisi->isEmpty())
                                <div class="text-muted small text-center p-3">Tidak ada aset berstatus revisi.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-borderless mb-0">
                                        <thead class="small text-secondary">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Unit</th>
                                                <th>Catatan Verifikator</th>
                                                <th class="text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($listRevisi as $aset)
                                                <tr>
                                                    <td class="small">{{ $loop->iteration }}</td>
                                                    <td class="small">
                                                        <div class="fw-semibold">{{ $aset->nama_aset }}</div>
                                                    </td>
                                                    <td class="small">{{ $aset->masterUnit->nama_unit ?? 'N/A' }}
                                                    </td>
                                                    <td class="small text-truncate" style="max-width: 200px;"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="{{ $aset->catatan_verifikator_pengadaan }}">

                                                        {{ \Illuminate\Support\Str::limit($aset->catatan_verifikator_pengadaan, 30) }}
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="{{ route('aset-head.show', $aset->id) }}"
                                                            class="btn btn-sm btn-outline-primary">Lihat</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @elseif (isset($activeRole) && ($activeRole->name == 'verifikator' || $activeRole->name == 'admin'))
            {{-- (Data ini otomatis menampilkan SEMUA unit dari Controller Anda) --}}

            <div class="row g-3 mt-2">
                {{-- Box 1: Revisi --}}
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100"
                        style="border-color:#e5e7eb;">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:50px; height:50px; background-color:rgba(37,99,235,0.1);">
                                <i class="bi bi-file-earmark-plus fs-4 text-primary"></i>
                            </div>
                        </div>
                        <div class="info-box-content">
                            <div class="info-box-text text-secondary">Diajukan (Perlu Direview)</div>
                            <div class="info-box-number fw-bold fs-5">{{ $diajukan }}</div>
                        </div>
                    </div>
                </div>

                {{-- Box 2: Revisi --}}
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100"
                        style="border-color:#e5e7eb;">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:50px; height:50px; background-color:rgba(250,204,21,0.15);">
                                <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                            </div>
                        </div>
                        <div class="info-box-content">
                            <div class="info-box-text text-secondary">Revisi (Dikembalikan)</div>
                            <div class="info-box-number fw-bold fs-5">{{ $diverifikasi }}</div>
                        </div>
                    </div>
                </div>

                {{-- Box 3: Pengadaan --}}
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100"
                        style="border-color:#e5e7eb;">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:50px; height:50px; background-color:rgba(59,130,246,0.1);">
                                <i class="bi bi-box-seam fs-4 text-info"></i>
                            </div>
                        </div>
                        <div class="info-box-content">
                            <div class="info-box-text text-secondary">Masuk Pengadaan</div>
                            <div class="info-box-number fw-bold fs-5">{{ $disetujui }}</div>
                        </div>
                    </div>
                </div>

                {{-- Box 4: Realisasi --}}
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="d-flex align-items-center p-3 bg-white border rounded-4 shadow-sm h-100"
                        style="border-color:#e5e7eb;">
                        <div class="flex-shrink-0 me-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:50px; height:50px; background-color:rgba(34,197,94,0.1);">
                                <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                            </div>
                        </div>
                        <div class="info-box-content">
                            <div class="info-box-text text-secondary">Realisasi (Selesai)</div>
                            <div class="info-box-number fw-bold fs-5">{{ $revisi }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel-tabel untuk Verifikator --}}
            <div class="row g-3 mt-3">
                <div class="col-12 col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Daftar Aset Dengan Status: <span
                                        class="badge bg-primary text-white">Diajukan</span>
                                </h6>
                                <a href="{{ route('aset-head.index') }}?status=1"
                                    class="small text-decoration-none">Lihat
                                    Semua</a>
                            </div>

                            {{-- Gunakan $listKebutuhan (dari controller) --}}
                            @if ($listKebutuhan->isEmpty())
                                <div class="text-muted small text-center p-3">Tidak ada aset berstatus diajukan.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-borderless mb-0">
                                        <thead class="small text-secondary">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Unit</th>
                                                <th>Terakhir Diubah</th>
                                                <th class="text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($listKebutuhan as $aset)
                                                <tr>
                                                    <td class="small">
                                                        {{ $loop->iteration }}
                                                    </td>
                                                    <td class="small">
                                                        <div class="fw-semibold">{{ $aset->nama_aset }}</div>
                                                    </td>
                                                    <td class="small">
                                                        {{ $aset->masterUnit->nama_unit ?? 'N/A' }}
                                                    </td>
                                                    <td class="small">
                                                        {{ $aset->updated_at->format('d M Y') }}
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="{{ route('aset-head.show', $aset->id) }}"
                                                            class="btn btn-sm btn-outline-primary">Review</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Daftar Aset Dengan Status: <span
                                        class="badge bg-warning text-black">Revisi</span>
                                </h6>
                                <a href="{{ route('aset-head.index') }}?status=2"
                                    class="small text-decoration-none">Lihat
                                    Semua</a>
                            </div>

                            {{-- Gunakan $listRevisi (dari controller) --}}
                            @if ($listRevisi->isEmpty())
                                <div class="text-muted small text-center p-3">Tidak ada aset berstatus revisi.</div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-borderless mb-0">
                                        <thead class="small text-secondary">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Unit</th>
                                                <th>Catatan Verifikator</th>
                                                <th class="text-end">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($listRevisi as $aset)
                                                <tr>
                                                    <td class="small">
                                                        {{ $loop->iteration }}
                                                    </td>
                                                    <td class="small">
                                                        <div class="fw-semibold">{{ $aset->nama_aset }}</div>
                                                    </td>
                                                    <td class="small">
                                                        {{ $aset->masterUnit->nama_unit ?? 'N/A' }}
                                                    </td>
                                                    <td class="small text-truncate" style="max-width: 200px;"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="{{ $aset->catatan_verifikator_pengadaan }}">

                                                        {{ \Illuminate\Support\Str::limit($aset->catatan_verifikator_pengadaan, 30) }}
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="{{ route('aset-head.show', $aset->id) }}"
                                                            class="btn btn-sm btn-outline-primary">Lihat</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================== VENDOR ================== --}}
        @elseif (auth()->user()->hasRole('vendor'))
            {{-- ================== TABEL UNTUK VENDOR ================== --}}
            <div class="row g-3 mt-3">
                {{-- ================== TENDER AKTIF ================== --}}
                <div class="col-12 col-xl-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-2 mb-2 justify-content-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:30px; height:30px; background: rgba(37,99,235,0.12);">
                                    <i class="bi bi-megaphone-fill text-primary"></i>
                                </div>
                                <h5 class="mb-0 fw-semibold text-dark">
                                    Pengadaan yang <span class="text-primary">Sedang Dibuka</span>
                                </h5>
                            </div>

                            <p class="text-muted small mb-3 text-center">
                                Paket pengadaan aktif yang dapat diikuti oleh vendor.
                            </p>

                            @if ($tenderAktif->isEmpty())
                                <div class="py-5 text-center text-muted small">
                                    <div class="mb-2">
                                        <i class="bi bi-archive text-secondary" style="font-size: 2rem; opacity:.4;"></i>
                                    </div>
                                    <div class="fw-semibold text-dark">Belum ada pengadaan yang sedang dibuka</div>
                                    <div class="small text-muted">Data akan muncul setelah operator membuat pengadaan.
                                    </div>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead class="small text-secondary text-uppercase">
                                            <tr>
                                                <th style="width:4%"></th>
                                                <th>Pengadaan</th>
                                                <th style="width:28%">Pemenang</th>
                                                <th style="width:18%">Tanggal</th>
                                                <th style="width:15%" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($tenderAktif as $p)
                                                @php
                                                    $title = $p->masterKebutuhan->penjelasan ?? 'Pengadaan';
                                                @endphp

                                                {{-- baris utama --}}
                                                <tr class="align-middle">
                                                    <td class="text-center">
                                                        <button class="btn btn-sm btn-outline-primary rounded-circle"
                                                            type="button" data-bs-toggle="collapse"
                                                            data-bs-target="#tender-row-{{ $p->id }}">
                                                            <i class="bi bi-chevron-down small"></i>
                                                        </button>
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold text-primary">
                                                            {{ $title }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="small text-muted fst-italic">
                                                            Belum ditentukan
                                                        </span>
                                                    </td>
                                                    <td class="small">
                                                        {{ optional($p->created_at)->format('d M Y') }}
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('portal-vendor.pengadaan.show', $p->id) }}"
                                                            class="btn btn-primary rounded-pill shadow-sm text-nowrap"
                                                            style="font-size: 0.75rem; padding: 4px 12px;">
                                                            {{-- Custom padding & font agar ramping --}}
                                                            <i class="bi bi-cloud-upload me-1"></i>Upload Berkas
                                                        </a>
                                                    </td>
                                                </tr>

                                                {{-- child row: detail aset + jadwal --}}
                                                <tr class="collapse bg-light" id="tender-row-{{ $p->id }}">
                                                    <td></td>
                                                    <td colspan="4" class="border-top">
                                                        <div class="pt-3 pb-2 text-start">
                                                            <p class="mb-2 small text-muted m-0">
                                                                Universitas Pendidikan Ganesha akan melakukan paket
                                                                pengadaan
                                                                untuk aset berikut:
                                                            </p>

                                                            {{-- daftar aset (tanpa indent berlebih) --}}
                                                            <ol class="mb-3 small list-unstyled ps-0 ms-0">
                                                                @forelse ($p->asetHeads as $ah)
                                                                    <li class="mb-2">
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-center flex-wrap">
                                                                            <div>
                                                                                <span
                                                                                    class="me-1">{{ $loop->iteration }}.</span>
                                                                                <strong>{{ $ah->nama_aset }}</strong>
                                                                                —
                                                                                {{ $ah->masterUnit->nama_unit ?? 'Unit tidak diketahui' }}
                                                                                (<strong>{{ $ah->jumlah }}</strong> unit)
                                                                            </div>
                                                                            {{-- TOMBOL MODAL DETAIL (PER ASET) --}}
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-outline-primary tw-rounded-full tw-ms-1 btn-show-detail-landing"
                                                                                data-pengadaan-json="{{ $p->toJson() }}"
                                                                                data-aset-id="{{ $ah->id }}">
                                                                                <i
                                                                                    class="fa-regular fa-file-lines me-1"></i>
                                                                                Lihat Detail
                                                                            </button>
                                                                        </div>
                                                                    </li>
                                                                @empty
                                                                    <li class="text-muted fst-italic m-0">
                                                                        Belum ada aset yang terhubung dengan paket ini.
                                                                    </li>
                                                                @endforelse
                                                            </ol>

                                                            {{-- jadwal pengadaan --}}
                                                            <p class="mb-1 small text-muted m-0">
                                                                Jadwal Pengadaan adalah sebagai berikut:
                                                            </p>

                                                            @php
                                                                $jadwalsTampil = $p->jadwals
                                                                    ->filter(
                                                                        fn($j) => $j->kegiatan !== 'Draft' &&
                                                                            !is_null($j->timestamp_start),
                                                                    )
                                                                    ->sortBy('urutan');
                                                            @endphp

                                                            @if ($jadwalsTampil->isEmpty())
                                                                <div class="small text-muted fst-italic m-0">
                                                                    Jadwal belum dipublikasikan.
                                                                </div>
                                                            @else
                                                                <ul class="list-unstyled small mb-1 ps-0 ms-0">
                                                                    @foreach ($jadwalsTampil as $j)
                                                                        <li class="mb-1">
                                                                            <strong>
                                                                                {{ $j->timestamp_start->isoFormat('D MMMM YYYY') }}
                                                                            </strong>

                                                                            @if ($j->timestamp_end)
                                                                                s/d
                                                                                <strong>
                                                                                    {{ $j->timestamp_end->isoFormat('D MMMM YYYY') }}
                                                                                </strong>
                                                                            @else
                                                                                s/d
                                                                                <strong>TBA (To Be Announced)</strong>
                                                                            @endif

                                                                            — {{ $j->kegiatan }}
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ================== TENDER SELESAI ================== --}}
                <div class="col-12 col-xl-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-2 mb-2 justify-content-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:30px; height:30px; background: rgba(34,197,94,0.12);">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                </div>
                                <h5 class="mb-0 fw-semibold text-dark">
                                    Pengadaan yang <span class="text-success">Sudah Selesai</span>
                                </h5>
                            </div>

                            <p class="text-muted small mb-3 text-center">
                                Riwayat paket pengadaan yang telah memiliki pemenang vendor.
                            </p>

                            @if ($tenderSelesai->isEmpty())
                                <div class="py-5 text-center text-muted small">
                                    <div class="mb-2">
                                        <i class="bi bi-archive text-secondary" style="font-size: 2rem; opacity:.4;"></i>
                                    </div>
                                    <div class="fw-semibold text-dark">Belum ada pengadaan yang selesai</div>
                                    <div class="small text-muted">Data akan muncul setelah proses pengadaan memiliki
                                        pemenang vendor.</div>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead class="small text-secondary text-uppercase">
                                            <tr>
                                                <th style="width:4%"></th>
                                                <th style="width:26%">Pengadaan</th>
                                                {{-- kolom status DIHAPUS --}}
                                                <th style="width:38%">Pemenang</th>
                                                <th style="width:30%">Tanggal</th>
                                                <th style="width:12%" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($tenderSelesai as $p)
                                                @php
                                                    $title = $p->masterKebutuhan->penjelasan ?? 'Pengadaan';
                                                @endphp

                                                <tr class="align-middle">
                                                    <td class="text-center">
                                                        <button class="btn btn-sm btn-outline-secondary rounded-circle"
                                                            type="button" data-bs-toggle="collapse"
                                                            data-bs-target="#tender-done-row-{{ $p->id }}">
                                                            <i class="bi bi-chevron-down small"></i>
                                                        </button>
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold text-dark">
                                                            {{ $title }}
                                                        </div>
                                                    </td>
                                                    <td class="small">
                                                        <span class="fw-semibold text-success">
                                                            {{ $p->pemenang->nama ?? '-' }}
                                                        </span>
                                                    </td>
                                                    <td class="small">
                                                        {{ optional($p->created_at)->format('d M Y') }}
                                                    </td>
                                                    <td class="text-end">
                                                        {{-- TOMBOL MODAL DETAIL (UNTUK SEMUA ASET) --}}
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-primary tw-rounded-full btn-show-detail-landing"
                                                            data-pengadaan-json="{{ $p->toJson() }}">
                                                            Detail
                                                        </button>
                                                    </td>
                                                </tr>

                                                <tr class="collapse bg-light" id="tender-done-row-{{ $p->id }}">
                                                    <td></td>
                                                    <td colspan="4" class="border-top">
                                                        <div class="pt-3 pb-2 text-start">
                                                            <p class="mb-2 small text-muted m-0">
                                                                Paket pengadaan ini telah selesai dengan pemenang:
                                                                <strong>{{ $p->pemenang->nama ?? '-' }}</strong>.
                                                            </p>

                                                            {{-- daftar aset --}}
                                                            <ol class="mb-3 small list-unstyled ps-0 ms-0">
                                                                @forelse ($p->asetHeads as $ah)
                                                                    <li class="mb-2">
                                                                        <div
                                                                            class="d-flex justify-content-between align-items-center flex-wrap">
                                                                            <div>
                                                                                <span
                                                                                    class="me-1">{{ $loop->iteration }}.</span>
                                                                                <strong>{{ $ah->nama_aset }}</strong>
                                                                                —
                                                                                {{ $ah->masterUnit->nama_unit ?? 'Unit tidak diketahui' }}
                                                                                (<strong>{{ $ah->jumlah }}</strong> unit)
                                                                            </div>
                                                                            {{-- TOMBOL MODAL DETAIL (PER ASET) --}}
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-outline-primary tw-rounded-full tw-ms-1 btn-show-detail-landing"
                                                                                data-pengadaan-json="{{ $p->toJson() }}"
                                                                                data-aset-id="{{ $ah->id }}">
                                                                                <i
                                                                                    class="fa-regular fa-file-lines me-1"></i>
                                                                                Lihat Detail
                                                                            </button>
                                                                        </div>
                                                                    </li>
                                                                @empty
                                                                    <li class="text-muted fst-italic m-0">
                                                                        Belum ada aset yang terhubung dengan paket ini.
                                                                    </li>
                                                                @endforelse
                                                            </ol>

                                                            {{-- jadwal --}}
                                                            @php
                                                                $jadwalsTampil = $p->jadwals
                                                                    ->filter(
                                                                        fn($j) => $j->kegiatan !== 'Draft' &&
                                                                            !is_null($j->timestamp_start),
                                                                    )
                                                                    ->sortBy('urutan');
                                                            @endphp

                                                            @if ($jadwalsTampil->isEmpty())
                                                                <div class="small text-muted fst-italic m-0">
                                                                    Jadwal belum dipublikasikan.
                                                                </div>
                                                            @else
                                                                <ul class="list-unstyled small mb-1 ps-0 ms-0">
                                                                    @foreach ($jadwalsTampil as $j)
                                                                        <li class="mb-1">
                                                                            <strong>
                                                                                {{ $j->timestamp_start->isoFormat('D MMMM YYYY') }}
                                                                            </strong>

                                                                            @if ($j->timestamp_end)
                                                                                s/d
                                                                                <strong>
                                                                                    {{ $j->timestamp_end->isoFormat('D MMMM YYYY') }}
                                                                                </strong>
                                                                            @else
                                                                                s/d
                                                                                <strong>TBA (To Be Announced)</strong>
                                                                            @endif

                                                                            — {{ $j->kegiatan }}
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
            {{-- ================== END VENDOR BLOCK ================== --}}
        @else
            <div class="container-fluid py-4">
                <div class="row">
                    <div class="col-12">
                        <div class="bg-white border rounded-3 shadow-sm p-4 p-md-5">
                            {{-- Header welcome --}}
                            <h4 class="mb-1 text-dark">
                                Hai, {{ Auth::user()->name ?? 'Pengguna' }} 👋
                            </h4>
                            <p class="text-muted mb-4">
                                Selamat datang di Sistem GAPURA Universitas Pendidikan Ganesha.
                            </p>

                            {{-- Info pilih role --}}
                            <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 42px; height: 42px; background: rgba(37, 99, 235, 0.08); color: #2563eb;">
                                        <i class="bi bi-shield-lock-fill fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Anda belum memilih role</h6>
                                        <p class="mb-0 text-muted small">
                                            Silakan pilih role/akses yang ingin digunakan
                                            <strong>di pojok kanan atas</strong> untuk mulai melihat data.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Area ilustrasi ringan --}}
                            <div class="row g-3">
                                <div class="col-12 col-lg-7">
                                    <div class="bg-light rounded-3 p-3 h-100">
                                        <h6 class="mb-2 text-secondary">Tips</h6>
                                        <ul class="mb-0 small text-muted">
                                            <li>Pilih role sesuai tugas Anda saat ini, misalnya: Pejabat Pengadaan, Admin,
                                                atau Operator.</li>
                                            <li>Setelah role dipilih, menu di sidebar akan menyesuaikan.</li>
                                            <li>Anda bisa ganti role kapan saja dari pojok kanan atas.</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-5">
                                    <div class="border rounded-3 p-3 h-100"
                                        style="background: radial-gradient(circle at top, #eff6ff 0%, #ffffff 55%);">
                                        <p class="small text-muted mb-2">Status dashboard</p>
                                        <p class="fw-semibold mb-1 text-dark">Menunggu role dipilih</p>
                                        <p class="small text-muted mb-3">
                                            Konten dashboard, kartu statistik, dan tabel terbaru akan muncul setelah role
                                            aktif.
                                        </p>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-exclamation-triangle me-1"></i> Belum aktif
                                            </span>
                                            <span class="small text-muted">Role diperlukan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endif


    </div>

    {{-- Modal Detail Pengadaan --}}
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
                            Pemenang: <strong id="modal-detail-pemenang-nama"></strong>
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


@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // --- BAGIAN 1: Skeleton loading ---
            setTimeout(() => {
                document.getElementById("dashboard-skeleton").style.display = "none";
                const content = document.getElementById("dashboard-content");
                content.style.display = "block";
                setTimeout(() => content.style.opacity = 1, 50);
            }, 800);

            // --- BAGIAN 2: Tooltip ---
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));

            // --- BAGIAN 3: Collapse icon toggle (tabel vendor) ---
            document.querySelectorAll('.collapse').forEach(function(c) {
                c.addEventListener('show.bs.collapse', function() {
                    const showBtn = document.querySelector(
                        `[data-bs-target="#${this.id}"]`);
                    const lessBtn = this.querySelector('.toggle-collapse-less');

                    if (showBtn) {
                        const icon = showBtn.querySelector('.bi');
                        if (icon) {
                            icon.classList.remove('bi-chevron-down');
                            icon.classList.add('bi-chevron-up');
                        }
                    }
                    if (lessBtn) lessBtn.classList.remove('d-none');
                });
                c.addEventListener('hide.bs.collapse', function() {
                    const showBtn = document.querySelector(
                        `[data-bs-target="#${this.id}"]`);
                    const lessBtn = this.querySelector('.toggle-collapse-less');

                    if (showBtn) {
                        const icon = showBtn.querySelector('.bi');
                        if (icon) {
                            icon.classList.remove('bi-chevron-up');
                            icon.classList.add('bi-chevron-down');
                        }
                    }
                    if (lessBtn) lessBtn.classList.add('d-none');
                });
            });

            // --- BAGIAN 4: LOGIKA MODAL DETAIL PENGADAAN ---
            const modalElement = document.getElementById('modalDetailPengadaanLanding');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement);
                const modalNamaKebutuhan = document.getElementById('modal-detail-nama-kebutuhan');
                const modalPemenangWrap = document.getElementById('modal-detail-pemenang-wrap');
                const modalPemenangNama = document.getElementById('modal-detail-pemenang-nama');
                const modalAsetHeadList = document.getElementById('modal-detail-asethead-list');

                document.querySelectorAll('.btn-show-detail-landing').forEach(button => {
                    button.addEventListener('click', function() {
                        const data = JSON.parse(this.getAttribute('data-pengadaan-json'));
                        const spesificAsetId = this.getAttribute('data-aset-id');

                        // reset isi modal
                        modalAsetHeadList.innerHTML = '';

                        // judul kebutuhan
                        modalNamaKebutuhan.textContent = data.master_kebutuhan?.penjelasan ||
                            'Detail Pengadaan';

                        // pemenang
                        if (data.pemenang) {
                            modalPemenangNama.textContent = data.pemenang.nama;
                            modalPemenangWrap.style.display = 'block';
                        } else {
                            modalPemenangWrap.style.display = 'none';
                        }

                        // tentukan aset yang ditampilkan
                        let asetToShow = [];
                        if (spesificAsetId) {
                            const foundAset = data.aset_heads.find(a => a.id == spesificAsetId);
                            if (foundAset) asetToShow.push(foundAset);
                        } else {
                            asetToShow = data.aset_heads;
                        }

                        // render aset head + tabel detil
                        if (asetToShow && asetToShow.length > 0) {
                            asetToShow.forEach(asetHead => {
                                let summaryHtml = '';

                                if (asetHead.detil_summary && asetHead.detil_summary
                                    .length > 0) {
                                    // === TABEL RINCIAN ASET (BARU) ===
                                    summaryHtml = `
                                        <div class="table-responsive mt-3">
                                            <table class="table table-sm align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width:6%;">No.</th>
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
                                            }).format(summary
                                            .nilai_perolehan_awal);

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

                                // kartu per asetHead
                                modalAsetHeadList.innerHTML += `
                                    <div class="bg-light border rounded-3 p-3 mb-3 shadow-sm">
                                        <h6 class="fw-bold text-primary mb-0">${asetHead.nama_aset}</h6>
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
            }
        });
    </script>

    {{-- Placeholder Glow Animation --}}
    <style>
        .placeholder {
            background-color: #e9ecef;
            border-radius: 5px;
        }

        .placeholder-glow .placeholder {
            animation: placeholder-glow 1.2s ease-in-out infinite;
        }

        @keyframes placeholder-glow {
            50% {
                opacity: .4;
            }
        }
    </style>
@endpush
