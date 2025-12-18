@extends('layouts.app')
@section('page_title', $item->nama)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('marketplace.index') }}"
            class="text-decoration-none text-secondary">Marketplace</a></li>
    <li class="breadcrumb-item active text-black" aria-current="page">{{ $item->nama }}</li>
@endsection

@push('styles')
    <style>
        .brand-blue {
            color: #2563EB;
        }

        .btn-brand {
            background: #2563EB;
            color: #fff;
            border-color: #2563EB;
        }

        .btn-brand:hover {
            filter: brightness(0.95);
            color: #fff;
            background: #1d4fd8;
        }

        .badge-gold {
            background: #FBBF24;
            color: #1f2937;
            font-weight: 600;
        }

        .hero-img {
            border: 1px solid rgba(37, 99, 235, .12);
            border-radius: .75rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            object-fit: cover;
        }

        .detail-card {
            background: #ffffff;
            border: 1px solid rgba(37, 99, 235, .15);
            box-shadow: 0 4px 16px rgba(37, 99, 235, .08);
            border-radius: .75rem;
            padding: 1.5rem 2rem;
        }

        .detail-card h6 {
            border-left: 4px solid #2563EB;
            padding-left: .5rem;
            margin-bottom: .75rem;
        }
    </style>
@endpush

@section('content')
    <div class="container mt-4">

        {{-- Notifikasi Sukses/Error --}}
        @include('partials._toasts')

        <div class="row g-4 align-items-start">
            {{-- Gambar kiri --}}
            <div class="col-12 col-lg-6">
                {{-- Gunakan Storage::url() jika gambar diupload, atau asset() jika lokal --}}
                <img src="{{ $item->gambar ? Storage::url($item->gambar) : 'https://via.placeholder.com/800x500?text=No+Image' }}"
                    alt="{{ $item->nama }}" class="img-fluid hero-img w-100" style="max-height: 500px;">
            </div>

            {{-- Detail kanan --}}
            <div class="col-12 col-lg-6">
                <div class="detail-card h-100">
                    {{-- Menggunakan optional chaining (->) karena Object --}}
                    <span class="badge badge-gold mb-2">{{ $item->kategori->nama ?? 'Umum' }}</span>

                    <h3 class="fw-bold mb-2">{{ $item->nama_lengkap }}</h3>

                    <div class="mb-3">
                        <div class="d-flex flex-column gap-1">
                            <div>
                                <span class="text-muted">Vendor:</span>
                                <span class="fw-semibold text-dark">{{ $item->vendor->nama ?? 'N/A' }}</span>
                            </div>
                            {{-- [BARU] Menampilkan Merk & Tipe --}}
                            <div>
                                <span class="text-muted">Merk / Tipe:</span>
                                <span class="fw-semibold text-dark">
                                    {{ $item->merk ?? '-' }} <span class="text-muted mx-1">/</span> {{ $item->tipe ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- $rupiah sekarang tersedia karena dikirim dari controller --}}
                    <div class="mb-4">
                        {{-- Harga dan Satuan --}}
                        <div class="d-flex align-items-baseline gap-2">
                            <h2 class="display-6 brand-blue fw-bold mb-0">
                                {{ $rupiah($item->harga) }}
                            </h2>
                            {{-- Hapus '?? Unit' agar memaksa tampil sesuai inputan vendor --}}
                            <span class="text-secondary fs-5">/ {{ $item->satuan }}</span>
                        </div>

                        {{-- Info Stok --}}
                        <div class="mt-2">
                            @if ($item->stok > 0)
                                <span
                                    class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                    <i class="bi bi-box-seam me-1"></i>
                                    Stok Tersedia: <strong>{{ $item->stok }}</strong> {{ $item->satuan }}
                                </span>
                            @else
                                <span
                                    class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                                    <i class="bi bi-x-circle me-1"></i> Stok Habis
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold text-slate-700">Deskripsi / Spesifikasi</h6>
                        <p class="text-secondary mb-0" style="line-height:1.7; white-space: pre-line;">
                            {{ $item->deskripsi }}</p>
                    </div>

                    <div class="mt-auto">
                        <hr class="text-secondary opacity-25 my-4">

                        <div class="d-flex flex-column gap-3">

                            {{-- Row 1: Input Jumlah & Tombol Add --}}
                            <form method="POST" action="{{ route('marketplace.needs.add', $item->slug) }}">
                                @csrf
                                <div class="d-flex gap-2">
                                    {{-- Input Qty --}}
                                    <div style="width: 80px;">
                                        {{-- Tambahkan atribut max --}}
                                        <input type="number" name="qty" value="1" min="1"
                                            max="{{ $item->stok }}" {{ $item->stok <= 0 ? 'disabled' : '' }}
                                            class="form-control text-center bg-light border-0 fw-bold" title="Jumlah">
                                    </div>

                                    {{-- Tombol Utama --}}
                                    <button class="btn btn-brand flex-grow-1 shadow-sm py-2 fw-semibold"
                                        {{ $item->stok <= 0 ? 'disabled' : '' }}>
                                        <i class="bi bi-cart-plus me-2"></i>
                                        {{-- Ubah teks tombol jika stok habis --}}
                                        {{ $item->stok <= 0 ? 'Stok Habis' : 'Masukkan Ke Keranjang' }}
                                    </button>
                                </div>
                            </form>

                            {{-- Row 2: Tombol Bandingkan & Kembali --}}
                            <div class="d-flex gap-2">
                                {{-- Form Compare --}}
                                <form action="{{ route('marketplace.compare.toggle') }}" method="POST"
                                    class="flex-grow-1">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item->id }}">
                                    <button class="btn btn-outline-warning text-dark w-100 border-1"
                                        style="--bs-btn-hover-bg: #ffc107;">
                                        <i class="bi bi-arrow-left-right me-1"></i> Bandingkan
                                    </button>
                                </form>

                                {{-- Tombol Kembali --}}
                                <a href="{{ route('marketplace.index') }}"
                                    class="btn btn-outline-secondary flex-grow-1 border-1">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Produk serupa --}}
        @if ($others->count() > 0)
            <h5 class="fw-semibold mb-3 mt-5">Produk Serupa</h5>
            <div class="row g-3">
                {{-- Looping $others yang dikirim dari controller --}}
                @foreach ($others as $o)
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm" style="border-radius:.75rem; overflow:hidden;">
                            <div style="height: 200px; overflow: hidden;">
                                <img src="{{ $o->gambar ? Storage::url($o->gambar) : 'https://via.placeholder.com/600x400?text=Produk' }}"
                                    class="card-img-top h-100 w-100" style="object-fit: cover;" alt="{{ $o->nama }}">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title mb-1 text-truncate" title="{{ $o->nama }}">{{ $o->nama }}
                                </h6>
                                <small class="text-muted mb-2 d-block">Vendor: {{ $o->vendor->nama ?? 'N/A' }}</small>

                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <span class="fw-bold brand-blue">{{ $rupiah($o->harga) }}</span>
                                    <a href="{{ route('marketplace.show', $o->slug) }}" class="btn btn-sm btn-primary">
                                        Lihat
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection
