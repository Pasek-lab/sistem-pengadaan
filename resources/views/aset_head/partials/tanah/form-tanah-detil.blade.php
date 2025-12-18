@props(['prefix' => '', 'detail' => null, 'asetHead'])

@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.tanah'))
    <hr>
    <h6 class="mt-3">Form Spesifik Tanah</h6>

    {{-- BARIS 1: Informasi Sertifikat --}}
    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}nomor_sertifikat" class="form-label">Nomor Sertifikat</label>
            <input type="text" name="{{ $prefix }}nomor_sertifikat" id="{{ $prefix }}nomor_sertifikat" class="form-control"
                   value="{{ old('nomor_sertifikat', $detail?->detailTanah?->nomor_sertifikat) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}status_sertifikat" class="form-label">Status Sertifikat</label>
            <input type="text" name="{{ $prefix }}status_sertifikat" id="{{ $prefix }}status_sertifikat" class="form-control"
                   value="{{ old('status_sertifikat', $detail?->detailTanah?->status_sertifikat) }}" placeholder="Contoh: Hak Pakai">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}no_psp" class="form-label">Nomor PSP</label>
            <input type="text" name="{{ $prefix }}no_psp" id="{{ $prefix }}no_psp" class="form-control"
                   value="{{ old('no_psp', $detail?->detailTanah?->no_psp) }}">
        </div>
    </div>

    {{-- BARIS 2: Informasi Luas dan Penggunaan --}}
    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}luas" class="form-label">Luas (m²)</label>
            <input type="number" step="0.01" name="{{ $prefix }}luas" id="{{ $prefix }}luas" class="form-control"
                   value="{{ old('luas', $detail?->detailTanah?->luas) }}" placeholder="Contoh: 150.5">
        </div>
        <div class="col-md-8 mb-3">
            <label for="{{ $prefix }}penggunaan" class="form-label">Penggunaan Lahan</label>
            <input type="text" name="{{ $prefix }}penggunaan" id="{{ $prefix }}penggunaan" class="form-control"
                   value="{{ old('penggunaan', $detail?->detailTanah?->penggunaan) }}" placeholder="Contoh: Lahan Gedung Kantor">
        </div>
    </div>

    {{-- BARIS 3: Alamat --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}provinsi" class="form-label">Provinsi</label>
            <input type="text" name="{{ $prefix }}provinsi" id="{{ $prefix }}provinsi" class="form-control"
                   value="{{ old('provinsi', $detail?->detailTanah?->provinsi) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}kab_kota" class="form-label">Kabupaten / Kota</label>
            <input type="text" name="{{ $prefix }}kab_kota" id="{{ $prefix }}kab_kota" class="form-control"
                   value="{{ old('kab_kota', $detail?->detailTanah?->kab_kota) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}kecamatan" class="form-label">Kecamatan</label>
            <input type="text" name="{{ $prefix }}kecamatan" id="{{ $prefix }}kecamatan" class="form-control"
                   value="{{ old('kecamatan', $detail?->detailTanah?->kecamatan) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}kel_desa" class="form-label">Kelurahan / Desa</label>
            <input type="text" name="{{ $prefix }}kel_desa" id="{{ $prefix }}kel_desa" class="form-control"
                   value="{{ old('kel_desa', $detail?->detailTanah?->kel_desa) }}">
        </div>
        <div class="col-12 mb-3">
            <label for="{{ $prefix }}alamat" class="form-label">Alamat Lengkap (Jalan, RT/RW)</label>
            <textarea name="{{ $prefix }}alamat" id="{{ $prefix }}alamat" class="form-control"
                      rows="2">{{ old('alamat', $detail?->detailTanah?->alamat) }}</textarea>
        </div>
    </div>
    
    {{-- BARIS 4: Lain-lain --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}koordinat" class="form-label">Koordinat (Opsional)</label>
            <input type="text" name="{{ $prefix }}koordinat" id="{{ $prefix }}koordinat" class="form-control"
                   placeholder="Contoh: -8.1158, 115.0911" value="{{ old('koordinat', $detail?->detailTanah?->koordinat) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}link_sertifikat" class="form-label">Upload Scan Sertifikat (Opsional)</label>
            <input class="form-control" type="file" name="{{ $prefix }}link_sertifikat" id="{{ $prefix }}link_sertifikat" accept=".pdf,.jpg,.png">
             <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah file.</small>
        </div>
    </div>
@endif