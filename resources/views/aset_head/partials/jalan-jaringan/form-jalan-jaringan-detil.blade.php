@props(['prefix' => '', 'detail' => null, 'asetHead'])

@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.jalan'))
    @php
        $detailJJ = $detail?->detailJalanJaringan;
    @endphp
    <hr>
    <h6 class="mt-3">Form Spesifik Jalan & Jaringan</h6>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}panjang" class="form-label">Panjang (meter)</label>
            <input type="number" step="0.01" name="{{ $prefix }}panjang" id="{{ $prefix }}panjang"
                class="form-control" placeholder="Contoh: 100.5" value="{{ old('panjang', $detailJJ?->panjang) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}lebar" class="form-label">Lebar (meter)</label>
            <input type="number" step="0.01" name="{{ $prefix }}lebar" id="{{ $prefix }}lebar"
                class="form-control" placeholder="Contoh: 5.5" value="{{ old('lebar', $detailJJ?->lebar) }}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}jenis_konstruksi" class="form-label">Jenis Konstruksi</label>
            <input type="text" name="{{ $prefix }}jenis_konstruksi" id="{{ $prefix }}jenis_konstruksi"
                class="form-control" placeholder="Contoh: Aspal, Paving Blok"
                value="{{ old('jenis_konstruksi', $detailJJ?->jenis_konstruksi) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}tahun_bangun" class="form-label">Tahun Bangun/Pengadaan</label>
            <input type="number" name="{{ $prefix }}tahun_bangun" id="{{ $prefix }}tahun_bangun"
                class="form-control" placeholder="Contoh: 2020" min="1900" max="{{ date('Y') + 1 }}"
                value="{{ old('tahun_bangun', $detailJJ?->tahun_bangun) }}">
        </div>
        <div class="col-12 mb-3">
            <label for="{{ $prefix }}jj_kondisi" class="form-label">Kondisi Spesifik (Jalan/Jaringan)</label>
            <input type="text" name="{{ $prefix }}jj_kondisi" id="{{ $prefix }}jj_kondisi"
                class="form-control" placeholder="Contoh: Aspal Baik, Paving Terkelupas, Retak"
                value="{{ old('jj_kondisi', $detailJJ?->kondisi) }}">
        </div>
    </div>
@endif
