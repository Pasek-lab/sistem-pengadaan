@extends('layouts.app')
@section('page_title', 'Marketplace')
@section('breadcrumb')
    <li class="breadcrumb-item active text-black" aria-current="page">Marketplace</li>
@endsection

@php
    // Fallback agar tidak undefined jika controller/route berbeda
    $q = $q ?? request('q', '');
    $selectedKategori = $selectedKategori ?? request('kategori', '');
    $selectedVendor = $selectedVendor ?? request('vendor', '');
    $daftarKategori = $daftarKategori ?? [];
    $daftarVendor = $daftarVendor ?? [];
    $compare = collect($compare ?? session('marketplace_compare', []));
    $produk = $produk ?? collect([]);
    $hasPagination = is_object($produk) && method_exists($produk, 'links');
@endphp

@section('content')
    <div class="container">

        {{-- ====== FILTER CARD ====== --}}
        <div class="card border-0 shadow-sm mt-4 mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    {{-- Pencarian --}}
                    <div class="col-12 col-md-5">
                        <label class="form-label">Cari</label>
                        <input type="text" name="q" value="{{ $q }}" class="form-control"
                            placeholder="Cari nama / deskripsi…">
                    </div>


                    {{-- Kategori --}}
                    <div class="col-6 col-md-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($daftarKategori as $k)
                                <option value="{{ $k }}" @selected($selectedKategori == $k)>{{ $k }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Vendor --}}
                    <div class="col-6 col-md-3">
                        <label class="form-label">Vendor</label>
                        <select name="vendor" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($daftarVendor as $v)
                                <option value="{{ $v }}" @selected($selectedVendor == $v)>{{ $v }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol --}}
                    <div class="col-12 col-md-1 d-grid">
                        <button class="btn btn-primary">Terapkan</button>
                    </div>

                    {{-- Chip indikator filter aktif --}}
                    @if ($q || $selectedKategori || $selectedVendor)
                        <div class="col-12">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <small class="text-muted me-1">Aktif:</small>

                                @if ($q)
                                    <span class="badge bg-light text-secondary border">Cari: <span
                                            class="fw-semibold">{{ $q }}</span></span>
                                @endif
                                @if ($selectedKategori)
                                    <span class="badge bg-light text-secondary border">Kategori: <span
                                            class="fw-semibold">{{ $selectedKategori }}</span></span>
                                @endif
                                @if ($selectedVendor)
                                    <span class="badge bg-light text-secondary border">Vendor: <span
                                            class="fw-semibold">{{ $selectedVendor }}</span></span>
                                @endif

                                <a href="{{ route('marketplace.index') }}" class="btn btn-sm btn-outline-secondary ms-auto">
                                    <i class="fa fa-rotate-left me-1"></i> Reset Filter
                                </a>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
        {{-- ====== /FILTER CARD ====== --}}

        {{-- Grid / Empty --}}
        @if (count($produk) === 0)
            <div class="text-center py-5">
                <div class="mb-3 text-secondary" style="opacity: 0.2;">
                    <i class="bi bi-search" style="font-size: 5rem;"></i>
                </div>
                <h5 class="fw-semibold">Belum ada penawaran yang cocok</h5>
                <p class="text-muted mb-0">Coba ubah filter atau kata kunci pencarian.</p>
            </div>
        @else
            <div class="row g-3">
                @foreach ($produk as $p)
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm" style="border:1px solid rgba(37,99,235,.12);">
                            <div class="card-img-top overflow-hidden d-flex align-items-center justify-content-center bg-light"
                                style="height: 220px;">
                                <img src="{{ $p->gambar ? Storage::url($p->gambar) : 'https://via.placeholder.com/600x400?text=No+Image' }}"
                                    alt="{{ $p->nama }}"
                                    style="height: 100%; width: 100%; object-fit: contain; mix-blend-mode: multiply;">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-warning text-dark fw-semibold mb-2">{{ $p->kategori->nama }}</span>
                                <h6 class="card-title mb-1 text-truncate" title="{{ $p->nama_lengkap }}">
                                    {{ $p->nama_lengkap }}
                                </h6>
                                <small class="text-muted d-block mb-2">Vendor: {{ $p->vendor->nama ?? '-' }}</small>
                                <div class="mt-auto">
                                    <div class="fw-bold fs-6 mb-2 text-primary">Rp
                                        {{ number_format($p->harga, 0, ',', '.') }}</div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('marketplace.show', $p->slug) }}" class="btn btn-sm btn-primary">
                                            Lihat Detail
                                        </a>
                                        <form action="{{ route('marketplace.compare.toggle') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $p->id }}">
                                            @php $inCompare = $compare->contains('id', $p->id); @endphp
                                            <button
                                                class="btn btn-sm {{ $inCompare ? 'btn-outline-secondary' : 'btn-outline-primary' }}">
                                                {{ $inCompare ? 'Batalkan' : 'Bandingkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($hasPagination)
                <div class="mt-4">
                    {{ $produk->withQueryString()->links() }}
                </div>
            @endif
        @endif

        {{-- Dock perbandingan --}}
        <div class="mt-4">
            @if ($compare->count() > 0)
                <div class="card shadow border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <strong>Perbandingan ({{ $compare->count() }}/4)</strong>
                                <small class="text-muted ms-2">Pilih maximal 4 produk</small>
                            </div>
                            <form method="POST" action="{{ route('marketplace.compare.clear') }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-secondary">Bersihkan</button>
                            </form>
                        </div>
                        <div class="table-responsive mt-3">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Kategori</th>
                                        <th>Vendor</th>
                                        <th>Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($compare as $c)
                                        <tr>
                                            <td class="fw-semibold">{{ $c['nama'] }}</td>
                                            <td>{{ $c['kategori'] }}</td>
                                            <td>{{ $c['vendor'] }}</td>
                                            <td class="fw-bold text-primary">Rp
                                                {{ number_format($c['harga'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mt-3">
                            <a href="{{ route('marketplace.compare.index') }}" class="btn btn-primary">
                                <i class="bi bi-layout-three-columns me-1"></i> Bandingkan Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
