<div class="pt-2 pb-3">
    <h6 class="fw-semibold text-primary mb-0">
        <i class="bi bi-info-circle me-1"></i> Informasi Umum
    </h6>
</div>

<div class="row">
    {{-- Kolom Kiri --}}
    <div class="col-md-6">
        <dl class="row">
            <dt class="col-sm-5">Kondisi</dt>
            <dd class="col-sm-7">{{ $detail->kondisi_formatted }}</dd>

            <dt class="col-sm-5">Merk / Tipe</dt>
            <dd class="col-sm-7">{{ $detail->merk ?? '-' }} / {{ $detail->tipe ?? '-' }}</dd>

            <dt class="col-sm-5">Serial Number</dt>
            <dd class="col-sm-7">{{ $detail->serial_number ?? '-' }}</dd>
        </dl>
    </div>

    {{-- Kolom Kanan --}}
    <div class="col-md-6">
        <dl class="row">
            <dt class="col-sm-5">Status Pinjam</dt>
            <dd class="col-sm-7">{{ $detail->is_boleh_pinjam ? 'Boleh Dipinjam' : 'Tidak Boleh' }}</dd>

            <dt class="col-sm-5">Nilai Perolehan</dt>
            <dd class="col-sm-7">Rp {{ number_format($detail->nilai_perolehan_awal ?? 0, 0, ',', '.') }}</dd>

            {{-- BARU: Menampilkan Nama Unit --}}
            <dt class="col-sm-5">Unit Penempatan</dt>
            <dd class="col-sm-7">{{ $detail->masterUnit->nama_unit ?? 'N/A' }}</dd>
        </dl>
    </div>
</div>

{{-- BARU: Menampilkan Catatan di baris baru agar lebih lega --}}
<h6 class="text-muted mt-3">Catatan</h6>
<p>{{ $detail->catatan_pengisi ?? 'Tidak ada catatan.' }}</p>