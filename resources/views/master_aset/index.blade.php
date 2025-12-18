@extends('layouts.app')

@section('page_title', 'Kode Aset')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#" class="text-decoration-none text-secondary">Master</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    Kode Aset
</li>
@endsection

@section('content')
<div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

    {{-- HEADER: Judul + Subjudul --}}
    <div class="mb-3 text-center">
        <h4 class="fw-semibold">Master Kode Aset</h4>
    </div>

    {{-- NAV TAB --}}
    <ul class="nav nav-tabs border-0 justify-content-center mb-3">
        <li class="nav-item">
            <a class="nav-link @yield('lv1_active')" href="{{ route('master.aset.lv1.index') }}">Level 1</a>
        </li>
        <li class="nav-item">
            <a class="nav-link @yield('lv2_active')" href="{{ route('master.aset.lv2.index') }}">Level 2</a>
        </li>
        <li class="nav-item">
            <a class="nav-link @yield('lv3_active')" href="{{ route('master.aset.lv3.index') }}">Level 3</a>
        </li>
        <li class="nav-item">
            <a class="nav-link @yield('lv4_active')" href="{{ route('master.aset.lv4.index') }}">Level 4</a>
        </li>
        <li class="nav-item">
            <a class="nav-link @yield('lv5_active')" href="{{ route('master.aset.lv5.index') }}">Level 5</a>
        </li>
    </ul>
</div>
{{-- TAB CONTENT: DataTable atau List --}}
<div>
    @yield('tab-content')
</div>
@endsection

@push('styles')
<style>
    /* Nav tab style mirip underline */
    .nav-tabs .nav-link {
        border: none;
        color: #6b7280;
        font-weight: 500;
    }

    .nav-tabs .nav-link.active {
        color: #1d4ed8;
        border-bottom: 2px solid #1d4ed8;
        background: transparent;
    }

    /* Hover effect: ubah warna teks */
    .nav-tabs .nav-link:hover {
        color: #000000;
        /* warna teks saat hover */
    }
</style>
@endpush