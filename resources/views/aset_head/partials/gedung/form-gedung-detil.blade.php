@props(['prefix' => '', 'detail' => null, 'asetHead'])

@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.gedung'))
    <hr>
    <h6 class="mt-3">Form Spesifik Gedung & Bangunan</h6>
    <div class="row">
        {{-- Kolom Kiri --}}
        <div class="col-md-6">
            <div class="mb-3">
                <label for="{{ $prefix }}nama_bangunan" class="form-label">Nama Bangunan</label>
                <input type="text" name="{{ $prefix }}nama_bangunan" id="{{ $prefix }}nama_bangunan" class="form-control"
                    value="{{ old('nama_bangunan', $detail?->detailGedung?->nama_bangunan) }}"
                    placeholder="Contoh: Gedung Rektorat">
            </div>

            <div class="mb-3">
                <label for="{{ $prefix }}type" class="form-label">Tipe Bangunan</label>
                <input type="text" name="{{ $prefix }}type" id="{{ $prefix }}type" class="form-control"
                    value="{{ old('type', $detail?->detailGedung?->type) }}"
                    placeholder="Contoh: Permanen, Semi-Permanen">
            </div>

            <div class="mb-3">
                <label for="{{ $prefix }}luas_bangunan" class="form-label">Luas Bangunan (m²)</label>
                <input type="number" step="0.01" name="{{ $prefix }}luas_bangunan" id="{{ $prefix }}luas_bangunan"
                    class="form-control" value="{{ old('luas_bangunan', $detail?->detailGedung?->luas_bangunan) }}">
            </div>

            <div class="mb-3">
                <label for="{{ $prefix }}jumlah_lantai" class="form-label">Jumlah Lantai</label>
                <input type="number" name="{{ $prefix }}jumlah_lantai" id="{{ $prefix }}jumlah_lantai" class="form-control"
                    value="{{ old('jumlah_lantai', $detail?->detailGedung?->jumlah_lantai) }}">
            </div>

            <div class="mb-3">
                <label for="{{ $prefix }}tahun_bangun" class="form-label">Tahun Dibangun</label>
                <input type="number" name="{{ $prefix }}tahun_bangun" id="{{ $prefix }}tahun_bangun" class="form-control"
                    placeholder="Contoh: 2010"
                    value="{{ old('tahun_bangun', $detail?->detailGedung?->tahun_bangun) }}">
            </div>

            <div class="mb-3">
                <label for="{{ $prefix }}konstruksi" class="form-label">Konstruksi</label>
                <input type="text" name="{{ $prefix }}konstruksi" id="{{ $prefix }}konstruksi" class="form-control"
                    value="{{ old('konstruksi', $detail?->detailGedung?->konstruksi) }}"
                    placeholder="Contoh: Beton Bertulang">
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="col-md-6">
            <div class="mb-3">
                <label for="{{ $prefix }}no_sk_psp" class="form-label">No. SK PSP (Opsional)</label>
                <input type="text" name="{{ $prefix }}no_sk_psp" id="{{ $prefix }}no_sk_psp" class="form-control"
                    value="{{ old('no_sk_psp', $detail?->detailGedung?->no_sk_psp) }}">
            </div>

            <div class="mb-3">
                <label for="{{ $prefix }}tgl_perolehan" class="form-label">Tanggal Perolehan</label>
                <input type="date" name="{{ $prefix }}tgl_perolehan" id="{{ $prefix }}tgl_perolehan" class="form-control"
                    value="{{ old('tgl_perolehan', $detail?->detailGedung?->tgl_perolehan) }}">
            </div>

            <div class="mb-3">
                <label for="{{ $prefix }}umur_ekonomis" class="form-label">Umur Ekonomis (Tahun)</label>
                <input type="number" name="{{ $prefix }}umur_ekonomis" id="{{ $prefix }}umur_ekonomis" class="form-control"
                    placeholder="Contoh: 20"
                    value="{{ old('umur_ekonomis', $detail?->detailGedung?->umur_ekonomis) }}">
            </div>

            <div class="mb-3">
                <label for="{{ $prefix }}fungsi" class="form-label">Fungsi Bangunan</label>
                <input type="text" name="{{ $prefix }}fungsi" id="{{ $prefix }}fungsi" class="form-control"
                    placeholder="Contoh: Kantor, Ruang Kelas"
                    value="{{ old('fungsi', $detail?->detailGedung?->fungsi) }}">
            </div>

            <div class="mb-3">
                <label for="{{ $prefix }}koordinat" class="form-label">Koordinat (Opsional)</label>
                <input type="text" name="{{ $prefix }}koordinat" id="{{ $prefix }}koordinat" class="form-control"
                    placeholder="Contoh: -8.1158, 115.0911"
                    value="{{ old('koordinat', $detail?->detailGedung?->koordinat) }}">
            </div>
        </div>
    </div>
@endif
