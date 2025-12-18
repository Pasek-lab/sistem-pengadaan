@props(['prefix' => '', 'detail' => null, 'asetHead'])

@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.takberwujud'))
    @php
        $detailTB = $detail?->detailTakberwujud;
    @endphp
    <hr>
    <h6 class="mt-3">Form Spesifik Aset Takberwujud</h6>
    <p class="text-muted small">Contoh: Lisensi Software, Hak Paten, Merk Dagang.</p>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}tb_jenis" class="form-label">Jenis Aset</label>
            <input type="text" name="{{ $prefix }}tb_jenis" id="{{ $prefix }}tb_jenis" class="form-control"
                   placeholder="Contoh: Lisensi Software, Hak Paten" value="{{ old('tb_jenis', $detailTB?->jenis) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}nomor_registrasi" class="form-label">Nomor Registrasi/Lisensi</label>
            <input type="text" name="{{ $prefix }}nomor_registrasi" id="{{ $prefix }}nomor_registrasi" class="form-control"
                   value="{{ old('nomor_registrasi', $detailTB?->nomor_registrasi) }}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}pemegang_hak" class="form-label">Pemegang Hak</label>
            <input type="text" name="{{ $prefix }}pemegang_hak" id="{{ $prefix }}pemegang_hak" class="form-control"
                   placeholder="Contoh: Universitas, Microsoft" value="{{ old('pemegang_hak', $detailTB?->pemegang_hak) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}masa_berlaku" class="form-label">Masa Berlaku (s/d)</label>
            <input type="date" name="{{ $prefix }}masa_berlaku" id="{{ $prefix }}masa_berlaku" class="form-control"
                   value="{{ old('masa_berlaku', $detailTB?->masa_berlaku) }}">
            <small class="form-text text-muted">Kosongkan jika berlaku selamanya (Perpetual).</small>
        </div>
    </div>
     <div class="row">
        <div class="col-12 mb-3">
            <label for="{{ $prefix }}tb_deskripsi" class="form-label">Deskripsi Singkat</label>
            <textarea name="{{ $prefix }}tb_deskripsi" id="{{ $prefix }}tb_deskripsi" class="form-control" rows="3"
            placeholder="Contoh: Lisensi Windows 11 Pro untuk 100 User">{{ old('tb_deskripsi', $detailTB?->deskripsi) }}</textarea>
        </div>
    </div>
@endif