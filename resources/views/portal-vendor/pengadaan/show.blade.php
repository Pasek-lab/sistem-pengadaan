@extends('layouts.app')
@section('page_title', 'Kirim Penawaran')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">Upload Dokumen</li>
@endsection

@section('content')
{{-- Tampilkan Notifikasi Sukses/Gagal --}}
@include('partials._toasts')

<div class="container-fluid p-0">
    <div class="row g-4">

        {{-- KOLOM KIRI: INFORMASI PENGADAAN --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top mt-4">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-info-circle-fill me-2"></i>Informasi Paket
                    </h6>
                </div>
                <div class="card-body">
                    {{-- Judul --}}
                    <div class="mb-4">
                        <label class="small text-muted text-uppercase fw-bold ls-1">Nama Kebutuhan</label>
                        <p class="fw-semibold fs-5 text-dark mb-0">
                            {{ $pengadaan->masterKebutuhan->penjelasan ?? 'Pengadaan Barang/Jasa' }}
                        </p>
                    </div>

                    {{-- Metode & Status --}}
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="small text-muted text-uppercase fw-bold ls-1">Metode</label>
                            <div class="mt-1">
                                <span
                                    class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-2 rounded-pill">
                                    {{ $pengadaan->masterCaraPengadaan->penjelasan ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted text-uppercase fw-bold ls-1">Status</label>
                            <div class="mt-1">
                                @if ($pengadaan->status == 3)
                                <span
                                    class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2 rounded-pill">Sedang
                                    Berjalan</span>
                                @elseif($pengadaan->status == 4)
                                <span
                                    class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-pill">Evaluasi</span>
                                @else
                                <span class="badge bg-secondary px-3 py-2 rounded-pill">Status:
                                    {{ $pengadaan->status }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Deskripsi / Instruksi (Opsional) --}}
                    <div class="alert alert-light border border-secondary-subtle rounded-3 small text-muted mb-0">
                        <i class="bi bi-exclamation-circle me-1 fw-bold"></i>
                        Silakan upload seluruh dokumen penawaran (Administrasi, Teknis, dan Harga) sesuai dengan
                        persyaratan yang berlaku.
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: FORM UPLOAD & RIWAYAT --}}
        <div class="col-12 col-lg-8">

            {{-- 1. FORM UPLOAD --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 mt-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-primary mb-4 border-bottom pb-3">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i>Upload Dokumen Baru
                    </h5>

                    <form action="{{ route('portal-vendor.pengadaan.upload', $pengadaan->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        {{-- Dropdown Jenis Dokumen --}}
                        <div class="mb-3">
                            <label for="master_berkas_pengadaan_id" class="form-label fw-semibold">Jenis Dokumen</label>
                            <select name="master_berkas_pengadaan_id" id="master_berkas_pengadaan_id"
                                class="form-select" required>
                                <option value="" selected disabled>-- Pilih Jenis Dokumen --</option>
                                @foreach ($masterBerkas as $mb)
                                <option value="{{ $mb->id }}">{{ $mb->uraian }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Jika Anda memilih jenis yang sudah pernah diupload, file lama akan otomatis terganti.
                            </div>
                        </div>

                        {{-- Input File PDF --}}
                        <div class="mb-1">
                            <label for="file_penawaran" class="form-label fw-semibold">Pilih Berkas (PDF)</label>

                            <input class="form-control" type="file" id="file_penawaran"
                                name="file_penawaran" required accept=".pdf">
                            {{-- accept=".pdf" memaksa file explorer hanya menampilkan PDF --}}

                            <div class="form-text mt-2">
                                Format wajib:
                                <strong>PDF</strong>.<br>
                                Maksimal ukuran: 10 MB.
                            </div>

                            @error('file_penawaran')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-sm px-3 py-1 fw-semibold shadow-sm d-flex align-items-center">
                                <i class="bi bi-send-fill me-2 fs-6"></i>
                                Upload & Kirim
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            {{-- 2. RIWAYAT BERKAS --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-folder-fill text-warning me-2"></i>Dokumen Terunggah
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if ($berkasUploaded->isEmpty())
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-folder2-open text-secondary" style="font-size: 5rem; opacity: 0.3;"></i>
                        </div>
                        <p class="text-muted fw-semibold mb-0">Belum ada dokumen yang diunggah.</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary small text-uppercase">
                                <tr>
                                    <th class="ps-4 py-3">Nama File</th>
                                    <th class="py-3">Waktu Upload</th>
                                    <th class="text-center py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($berkasUploaded as $berkas)
                                <tr id="row-{{ $berkas->id }}">
                                    {{-- BAGIAN INI SUDAH DIUPDATE SESUAI REQUEST --}}
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary-subtle text-primary rounded p-2 me-3">
                                                <i class="bi bi-file-earmark-text-fill fs-5"></i>
                                            </div>
                                            <div>
                                                {{-- Tampilkan Jenis Dokumen (Dari Master) --}}
                                                <span class="d-block fw-bold text-dark">
                                                    {{ $berkas->masterBerkas->uraian ?? 'Dokumen Lainnya' }}
                                                </span>
                                                {{-- Nama file fisik ditaruh di bawahnya --}}
                                                <small class="text-muted text-truncate d-block"
                                                    style="max-width: 300px;">
                                                    {{ basename($berkas->link_berkas) }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    {{-- END BAGIAN UPDATE --}}

                                    <td>
                                        <span class="text-muted small">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($berkas->created_at)->format('d M Y, H:i') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm gap-1" role="group">

                                            {{-- Tombol View --}}
                                            <a href="{{ Storage::url($berkas->link_berkas) }}" target="_blank"
                                                class="btn btn-outline-primary rounded d-inline-flex align-items-center justify-content-center p-0"
                                                style="width:30px; height:30px;"
                                                title="Lihat/Download">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- Tombol Hapus --}}
                                            <button type="button"
                                                class="btn btn-outline-danger rounded d-inline-flex align-items-center justify-content-center p-0 btn-delete-file"
                                                style="width:30px; height:30px;"
                                                data-action="{{ route('portal-vendor.pengadaan.destroy-file', [$pengadaan->id, $berkas->id]) }}"
                                                data-file-name="{{ $berkas->nama_file ?? 'File' }}"
                                                data-row-id="row-{{ $berkas->id }}"
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
                @if (!$berkasUploaded->isEmpty())
                <div class="card-footer bg-white p-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Pastikan semua dokumen wajib sudah terunggah sebelum batas waktu berakhir.
                    </small>
                </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection

@include('portal-vendor.pengadaan.modal-delete')