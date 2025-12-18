@extends('layouts.app')

@section('page_title', 'Perbandingan Produk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('marketplace.index') }}">Marketplace</a></li>
    <li class="breadcrumb-item active">Perbandingan</li>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Perbandingan Spesifikasi</h3>
        <a href="{{ route('marketplace.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-plus-lg"></i> Tambah Produk Lain
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 15%;" class="text-start p-3 text-muted">Aspek</th>
                            @foreach($products as $p)
                                <th style="width: {{ 85 / $products->count() }}%" class="p-3 position-relative">
                                    {{-- Tombol Hapus dari perbandingan --}}
                                    <form action="{{ route('marketplace.compare.toggle') }}" method="POST" class="position-absolute top-0 end-0 m-2">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $p->id }}">
                                        <button class="btn btn-sm btn-close" type="submit" title="Hapus"></button>
                                    </form>
                                    
                                    <img src="{{ $p->gambar ? Storage::url($p->gambar) : 'https://via.placeholder.com/150' }}" 
                                         class="img-fluid mb-2" style="max-height: 120px; object-fit: contain;">
                                    <h6 class="fw-bold text-primary mb-1">
                                        <a href="{{ route('marketplace.show', $p->slug) }}" class="text-decoration-none">
                                            {{ $p->nama }}
                                        </a>
                                    </h6>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        {{-- HARGA --}}
                        <tr>
                            <td class="text-start fw-bold bg-light p-3">Harga</td>
                            @foreach($products as $p)
                                <td class="fw-bold fs-5 text-dark">
                                    Rp {{ number_format($p->harga, 0, ',', '.') }}
                                </td>
                            @endforeach
                        </tr>

                        {{-- VENDOR --}}
                        <tr>
                            <td class="text-start fw-bold bg-light p-3">Vendor</td>
                            @foreach($products as $p)
                                <td>{{ $p->vendor->nama ?? '-' }}</td>
                            @endforeach
                        </tr>

                        {{-- KATEGORI --}}
                        <tr>
                            <td class="text-start fw-bold bg-light p-3">Kategori</td>
                            @foreach($products as $p)
                                <td><span class="badge bg-info bg-opacity-10 text-info">{{ $p->kategori->nama }}</span></td>
                            @endforeach
                        </tr>

                        {{-- MERK / TIPE --}}
                        <tr>
                            <td class="text-start fw-bold bg-light p-3">Merk / Tipe</td>
                            @foreach($products as $p)
                                <td>{{ $p->merk ?? '-' }} / {{ $p->tipe ?? '-' }}</td>
                            @endforeach
                        </tr>

                        {{-- DESKRIPSI --}}
                        <tr>
                            <td class="text-start fw-bold bg-light p-3">Deskripsi</td>
                            @foreach($products as $p)
                                <td class="text-muted small text-start px-4">
                                    {{ Str::limit($p->deskripsi, 150) }}
                                </td>
                            @endforeach
                        </tr>
                        
                        {{-- STOK --}}
                        <tr>
                            <td class="text-start fw-bold bg-light p-3">Ketersediaan</td>
                            @foreach($products as $p)
                                <td>
                                    @if($p->stok > 0)
                                        <span class="text-success fw-bold">Tersedia ({{ $p->stok }})</span>
                                    @else
                                        <span class="text-danger fw-bold">Habis</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>

                        {{-- ACTION BUTTON --}}
                        <tr>
                            <td class="bg-light"></td>
                            @foreach($products as $p)
                                <td class="p-3">
                                    <form action="{{ route('marketplace.needs.add', $p->slug) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-primary w-100 btn-sm">
                                            <i class="bi bi-cart-plus"></i> Pilih Ini
                                        </button>
                                    </form>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection