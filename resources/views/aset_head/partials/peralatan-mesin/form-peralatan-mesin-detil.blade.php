@props(['prefix' => '', 'detail' => null, 'asetHead'])

@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.peralatan'))
    @php
        $detailPM = $detail?->detailPeralatanMesin;
    @endphp
    <hr>
    <h6 class="mt-3">Form Spesifik Peralatan & Mesin</h6>
    
    <p class="text-muted small">Isi field yang relevan. Kosongkan yang tidak sesuai (misal: isi 'Info Komputer' jika asetnya laptop, isi 'Info Kendaraan' jika asetnya mobil).</p>

    {{-- Bagian Umum Peralatan --}}
    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}pabrikan" class="form-label">Pabrikan/Merk</label>
            <input type="text" name="{{ $prefix }}pabrikan" id="{{ $prefix }}pabrikan" class="form-control"
                   placeholder="Contoh: Honda, Dell, Sony" value="{{ old('pabrikan', $detailPM?->pabrikan) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}pm_tipe" class="form-label">Tipe/Model</label>
            <input type="text" name="{{ $prefix }}pm_tipe" id="{{ $prefix }}pm_tipe" class="form-control"
                   placeholder="Contoh: Vario 125, Latitude 5420" value="{{ old('pm_tipe', $detailPM?->tipe) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}pm_nomor_seri" class="form-label">Nomor Seri</label>
            <input type="text" name="{{ $prefix }}pm_nomor_seri" id="{{ $prefix }}pm_nomor_seri" class="form-control"
                   value="{{ old('pm_nomor_seri', $detailPM?->nomor_seri) }}">
        </div>
         <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}tahun_buat" class="form-label">Tahun Pembuatan</label>
            <input type="number" name="{{ $prefix }}tahun_buat" id="{{ $prefix }}tahun_buat" class="form-control"
                   placeholder="Contoh: 2021" min="1900" max="{{ date('Y') + 1 }}" value="{{ old('tahun_buat', $detailPM?->tahun_buat) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}kapasitas" class="form-label">Kapasitas (Opsional)</label>
            <input type="text" name="{{ $prefix }}kapasitas" id="{{ $prefix }}kapasitas" class="form-control"
                   placeholder="Contoh: 1000 Watt, 2 PK" value="{{ old('kapasitas', $detailPM?->kapasitas) }}">
        </div>
    </div>
    
    {{-- Bagian Info Kendaraan --}}
    <h6 class="text-muted mt-2">Info Kendaraan (Opsional)</h6>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}no_polisi" class="form-label">No. Polisi</label>
            <input type="text" name="{{ $prefix }}no_polisi" id="{{ $prefix }}no_polisi" class="form-control" value="{{ old('no_polisi', $detailPM?->no_polisi) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}no_rangka" class="form-label">No. Rangka</label>
            <input type="text" name="{{ $prefix }}no_rangka" id="{{ $prefix }}no_rangka" class="form-control" value="{{ old('no_rangka', $detailPM?->no_rangka) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}no_mesin" class="form-label">No. Mesin</label>
            <input type="text" name="{{ $prefix }}no_mesin" id="{{ $prefix }}no_mesin" class="form-control" value="{{ old('no_mesin', $detailPM?->no_mesin) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}no_bpkb" class="form-label">No. BPKB</label>
            <input type="text" name="{{ $prefix }}no_bpkb" id="{{ $prefix }}no_bpkb" class="form-control" value="{{ old('no_bpkb', $detailPM?->no_bpkb) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}no_stnk" class="form-label">No. STNK</label>
            <input type="text" name="{{ $prefix }}no_stnk" id="{{ $prefix }}no_stnk" class="form-control" value="{{ old('no_stnk', $detailPM?->no_stnk) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}kapasitas_mesin" class="form-label">Kapasitas Mesin (CC)</label>
            <input type="text" name="{{ $prefix }}kapasitas_mesin" id="{{ $prefix }}kapasitas_mesin" class="form-control" placeholder="Contoh: 125, 1500" value="{{ old('kapasitas_mesin', $detailPM?->kapasitas_mesin) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}warna" class="form-label">Warna</label>
            <input type="text" name="{{ $prefix }}warna" id="{{ $prefix }}warna" class="form-control" value="{{ old('warna', $detailPM?->warna) }}">
        </div>
    </div>
    
    {{-- Bagian Info Komputer/IT --}}
    <h6 class="text-muted mt-2">Info Komputer/IT (Opsional)</h6>
     <div class="row">
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}processor" class="form-label">Processor</label>
            <input type="text" name="{{ $prefix }}processor" id="{{ $prefix }}processor" class="form-control" placeholder="Contoh: Core i5-1135G7" value="{{ old('processor', $detailPM?->processor) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}ram" class="form-label">RAM</label>
            <input type="text" name="{{ $prefix }}ram" id="{{ $prefix }}ram" class="form-control" placeholder="Contoh: 8GB DDR4" value="{{ old('ram', $detailPM?->ram) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}storage" class="form-label">Storage</label>
            <input type="text" name="{{ $prefix }}storage" id="{{ $prefix }}storage" class="form-control" placeholder="Contoh: 512GB SSD" value="{{ old('storage', $detailPM?->storage) }}">
        </div>
         <div class="col-md-4 mb-3">
            <label for="{{ $prefix }}os" class="form-label">Operating System</label>
            <input type="text" name="{{ $prefix }}os" id="{{ $prefix }}os" class="form-control" placeholder="Contoh: Windows 11 Pro" value="{{ old('os', $detailPM?->os) }}">
        </div>
    </div>

    {{-- Bagian Spesifikasi Teknis Lainnya --}}
     <h6 class="text-muted mt-2">Info Teknis Lainnya (Opsional)</h6>
    <div class="row">
        <div class="col-12 mb-3">
            <label for="{{ $prefix }}spesifikasi_teknis" class="form-label">Spesifikasi Teknis Lainnya</label>
            <textarea name="{{ $prefix }}spesifikasi_teknis" id="{{ $prefix }}spesifikasi_teknis" class="form-control" rows="3" 
            placeholder="Catat spesifikasi lain yang tidak ter-cover di atas...">{{ old('spesifikasi_teknis', $detailPM?->spesifikasi_teknis) }}</textarea>
        </div>
    </div>
@endif