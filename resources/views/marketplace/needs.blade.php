@extends('layouts.app')
@section('page_title', 'Keranjang Pengajuan')
@section('breadcrumb')
<li class="breadcrumb-item active text-black" aria-current="page">
    Keranjang
</li>
@endsection

@section('content')
<div class="container py-4">
    @include('partials._toasts')

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary">
                        <i class="bi bi-bag-check-fill fs-5 px-2 py-2"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Keranjang Pengajuan Marketplace</h5>
                        <p class="mb-0 small text-muted">Review kembali item sebelum memproses pengadaan.</p>
                    </div>
                </div>
                @if (!$needs->isEmpty())
                <span class="badge bg-light text-muted border small">
                    {{ count($needs) }} item
                </span>
                @endif
            </div>
        </div>

        <div class="card-body border-0 pt-0">
            @if ($needs->isEmpty())
            {{-- EMPTY STATE --}}
            <div class="d-flex flex-column align-items-center justify-content-center text-center py-5">
                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3">
                    <i class="bi bi-cart-x fs-1 text-muted px-3 py-3"></i>
                </div>
                <h5 class="fw-semibold mb-1">Keranjang masih kosong</h5>
                <p class="text-muted mb-3 small">
                    Belum ada item yang ditambahkan ke keranjang pengajuan.
                </p>
                <a href="{{ route('marketplace.index') }}" class="btn btn-primary px-4">
                    <i class="bi bi-bag-plus me-2"></i>Belanja Sekarang
                </a>
            </div>
            @else
            {{-- ERROR VALIDASI GLOBAL --}}
            @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-3 mb-3">
                <div class="d-flex">
                    <div class="me-2">
                        <i class="bi bi-exclamation-circle-fill"></i>
                    </div>
                    <div>
                        <div class="fw-semibold mb-1">Terdapat error pada pengisian form</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            {{-- TABEL KERANJANG --}}
            <div class="table-responsive mb-3">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light">
                        <tr class="small text-uppercase text-muted">
                            <th class="border-0">Produk</th>
                            <th class="border-0">Vendor</th>
                            <th class="border-0">Harga</th>
                            <th class="border-0" width="100">Qty</th>
                            <th class="border-0">Total</th>
                            <th class="border-0 text-center" width="50">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach ($needs as $item)
                        @php
                        $subtotal = $item['harga'] * $item['qty'];
                        $grandTotal += $subtotal;
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($item['gambar'])
                                    <div class="rounded-3 overflow-hidden border bg-light">
                                        <img src="{{ Storage::url($item['gambar']) }}"
                                            class="d-block"
                                            width="56" height="56" alt="Gambar produk">
                                    </div>
                                    @else
                                    <div class="rounded-3 overflow-hidden bg-light d-flex align-items-center justify-content-center"
                                        style="width:56px;height:56px;">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $item['nama'] }}</div>
                                        <div class="small text-muted">
                                            ID: {{ $item['id'] ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted small">
                                {{ $item['vendor'] }}
                            </td>
                            <td>
                                {{ $rupiah($item['harga']) }}
                            </td>
                            <td>
                                {{ $item['qty'] }}
                            </td>
                            <td class="fw-semibold ">
                                {{ $rupiah($subtotal) }}
                            </td>
                            <td class="text-center">
                                {{-- Tombol Hapus (Trigger Modal Hapus) --}}
                                <button type="button"
                                    class="btn btn-sm btn-light text-danger border-0 rounded-circle"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalDeleteConfirm"
                                    data-url="{{ route('marketplace.needs.remove', $item['id']) }}"
                                    data-nama="{{ $item['nama'] }}">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-light">
                            <td colspan="6" class="border-0 text-end">
                                <span class="fw-semibold small text-muted me-3">TOTAL ESTIMASI</span>
                                <span class="fw-bold fs-5 text-primary">{{ $rupiah($grandTotal) }}</span>
                            </td>
                        </tr>
                    </tfoot>

                </table>
            </div>

            {{-- TOMBOL UTAMA (TRIGGER MODAL CHECKOUT) --}}
            <div class="d-flex justify-content-end">
                <button type="button"
                    class="btn btn-success px-4 shadow-sm d-inline-flex align-items-center gap-2"
                    data-bs-toggle="modal"
                    data-bs-target="#modalCreatePengadaan">
                    <i class="bi bi-cart-check-fill"></i>
                    <span>Buat Pengadaan</span>
                </button>
            </div>

            {{-- ================================================= --}}
            {{-- MODAL FORM PENGADAAN (CHECKOUT) --}}
            {{-- ================================================= --}}
            <div class="modal fade" id="modalCreatePengadaan" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow-lg rounded-4">
                        <div class="modal-header border-0 pb-0">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary">
                                    <i class="bi bi-clipboard-check fs-5 px-2 py-2"></i>
                                </div>
                                <div>
                                    <h5 class="modal-title fw-bold text-primary mb-0">
                                        Finalisasi Pengadaan Marketplace
                                    </h5>
                                    <p class="mb-0 small text-muted">
                                        Lengkapi informasi dasar sebelum memproses pengadaan.
                                    </p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form action="{{ route('marketplace.needs.checkout') }}" method="POST">
                            @csrf
                            <div class="modal-body pt-3">
                                <div class="alert alert-info border-0 rounded-3 d-flex align-items-start mb-4">
                                    <i class="bi bi-info-circle-fill fs-4 me-3 mt-1"></i>
                                    <div class="small">
                                        <div class="fw-semibold mb-1">
                                            Total nilai pengadaan ini adalah
                                            <strong>{{ $rupiah($grandTotal) }}</strong>.
                                        </div>
                                        <div class="text-muted">
                                            Sistem akan otomatis membuat Paket Pengadaan dan menghubungkan Vendor
                                            terkait berdasarkan item yang ada di keranjang.
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    {{-- Identifikasi Kebutuhan --}}
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">
                                            Pilih Identifikasi Kebutuhan
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="master_kebutuhan_id"
                                            class="form-select @error('master_kebutuhan_id') is-invalid @enderror"
                                            required>
                                            <option value="">-- Pilih Dasar Kebutuhan --</option>
                                            @foreach ($identifikasiKebutuhans as $keb)
                                            <option value="{{ $keb->id }}"
                                                {{ old('master_kebutuhan_id') == $keb->id ? 'selected' : '' }}>
                                                {{ $keb->penjelasan }}
                                                ({{ $keb->tahun_anggaran ?? date('Y') }})
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('master_kebutuhan_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Cara Pengadaan --}}
                                    @if (isset($defaultCara))
                                    <input type="hidden" name="master_cara_pengadaan_id"
                                        value="{{ $defaultCara->id }}">
                                    @else
                                    <div class="col-12">
                                        <div class="alert alert-danger mb-0 rounded-3">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            Master Data 'Marketplace' belum ditemukan. Hubungi Admin.
                                        </div>
                                    </div>
                                    @endif

                                    {{-- Sumber Aset --}}
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">
                                            Sumber Aset
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="sumber_aset"
                                            class="form-select @error('sumber_aset') is-invalid @enderror"
                                            required>
                                            <option value="">-- Pilih Sumber Aset --</option>
                                            @foreach ($sumberAsetOptions as $sumber)
                                            <option value="{{ $sumber }}"
                                                {{ old('sumber_aset') == $sumber ? 'selected' : '' }}>
                                                {{ $sumber }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('sumber_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer border-0 justify-content-end pt-0 pb-4 px-4">
                                <button type="button" class="btn btn-light px-4"
                                    data-bs-dismiss="modal">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="btn btn-primary px-4 fw-semibold d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-save"></i>
                                    <span>Proses Pengadaan</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- MODAL KONFIRMASI DELETE --}}
            {{-- ================================================= --}}
            <div class="modal fade" id="modalDeleteConfirm" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-4">
                        <div class="modal-body text-center p-4">
                            <div class="mb-3 d-flex justify-content-center">
                                <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center px-3 py-3">
                                    <i class="bi bi-trash3-fill fs-2"></i>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-2">Hapus Item?</h5>
                            <p class="text-muted small mb-4">
                                Anda akan menghapus
                                <strong id="deleteItemName">...</strong>
                                dari keranjang pengajuan.
                            </p>
                            <form id="formDeleteItem" action="" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-danger">
                                        Ya, Hapus
                                    </button>
                                    <button type="button" class="btn btn-light"
                                        data-bs-dismiss="modal">
                                        Batal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Script Modal Delete (Dinamis mengisi action URL & Nama Item)
    const deleteModal = document.getElementById('modalDeleteConfirm');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const url = button.getAttribute('data-url');
            const nama = button.getAttribute('data-nama');
            deleteModal.querySelector('#deleteItemName').textContent = `"${nama}"`;
            deleteModal.querySelector('#formDeleteItem').action = url;
        });
    }

    // Script Auto Show Modal Checkout jika ada error validasi
    @if($errors -> any())
    const modalEl = document.getElementById('modalCreatePengadaan');
    if (modalEl) {
        new bootstrap.Modal(modalEl).show();
    }
    @endif
</script>
@endpush
@endsection