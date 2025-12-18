@props(['prefix' => '', 'detail' => null, 'asetHead'])

@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.atl'))
    @php
        $detailLainnya = $detail?->detailAsetTetapLainnya;
    @endphp
    <hr>
    <h6 class="mt-3">Form Spesifik Aset Tetap Lainnya</h6>
    <p class="text-muted small">Contoh: Karya Seni, Koleksi Buku Perpustakaan (dihitung sbg 1 unit), dll.</p>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}jenis" class="form-label">Jenis</label>
            <input type="text" name="{{ $prefix }}jenis" id="{{ $prefix }}jenis" class="form-control"
                   placeholder="Contoh: Lukisan, Patung, Koleksi Buku" value="{{ old('jenis', $detailLainnya?->jenis) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}identifikasi_khusus" class="form-label">Identifikasi Khusus</label>
            <input type="text" name="{{ $prefix }}identifikasi_khusus" id="{{ $prefix }}identifikasi_khusus" class="form-control"
                   placeholder="Contoh: No. Inventaris Perpustakaan" value="{{ old('identifikasi_khusus', $detailLainnya?->identifikasi_khusus) }}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}pencipta" class="form-label">Pencipta/Pengarang (Jika ada)</label>
            <input type="text" name="{{ $prefix }}pencipta" id="{{ $prefix }}pencipta" class="form-control"
                   value="{{ old('pencipta', $detailLainnya?->pencipta) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}tahun_terbit" class="form-label">Tahun Terbit/Dibuat</label>
            <input type="number" name="{{ $prefix }}tahun_terbit" id="{{ $prefix }}tahun_terbit" class="form-control"
                   placeholder="Contoh: 2020" min="1500" max="{{ date('Y') + 1 }}" value="{{ old('tahun_terbit', $detailLainnya?->tahun_terbit) }}">
        </div>
    </div>
     <div class="row">
        <div class="col-12 mb-3">
            <label for="{{ $prefix }}deskripsi" class="form-label">Deskripsi Singkat</label>
            <textarea name="{{ $prefix }}deskripsi" id="{{ $prefix }}deskripsi" class="form-control" rows="3">{{ old('deskripsi', $detailLainnya?->deskripsi) }}</textarea>
        </div>
    </div>
@endif