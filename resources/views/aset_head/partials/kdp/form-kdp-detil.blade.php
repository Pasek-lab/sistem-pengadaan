@props(['prefix' => '', 'detail' => null, 'asetHead'])

@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.kdp'))
    @php
        $detailKDP = $detail?->detailKdp;
    @endphp
    <hr>
    <h6 class="mt-3">Form Spesifik Konstruksi Dalam Pengerjaan (KDP)</h6>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}nama_proyek" class="form-label">Nama Proyek</label>
            <input type="text" name="{{ $prefix }}nama_proyek" id="{{ $prefix }}nama_proyek" class="form-control"
                   placeholder="Contoh: Pembangunan Gedung Lab Terpadu" value="{{ old('nama_proyek', $detailKDP?->nama_proyek) }}">
        </div>
         <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}tahun_anggaran" class="form-label">Tahun Anggaran</label>
            <input type="number" name="{{ $prefix }}tahun_anggaran" id="{{ $prefix }}tahun_anggaran" class="form-control"
                   placeholder="Contoh: 2024" min="2000" max="{{ date('Y') + 1 }}" value="{{ old('tahun_anggaran', $detailKDP?->tahun_anggaran) }}">
        </div>
    </div>
    <div class="row">
         <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}nilai_kontrak" class="form-label">Nilai Kontrak (Rp)</label>
            <input type="number" name="{{ $prefix }}nilai_kontrak" id="{{ $prefix }}nilai_kontrak" class="form-control"
                   placeholder="Contoh: 5000000000" value="{{ old('nilai_kontrak', $detailKDP?->nilai_kontrak) }}">
        </div>
         <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}progres" class="form-label">Progres (%)</label>
            <input type="number" name="{{ $prefix }}progres" id="{{ $prefix }}progres" class="form-control"
                   placeholder="Contoh: 45" min="0" max="100" value="{{ old('progres', $detailKDP?->progres) }}">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}kontraktor" class="form-label">Kontraktor Pelaksana</label>
            <input type="text" name="{{ $prefix }}kontraktor" id="{{ $prefix }}kontraktor" class="form-control"
                   placeholder="Contoh: PT. Karya Bangsa" value="{{ old('kontraktor', $detailKDP?->kontraktor) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $prefix }}rencana_selesai" class="form-label">Rencana Tanggal Selesai</label>
            <input type="date" name="{{ $prefix }}rencana_selesai" id="{{ $prefix }}rencana_selesai" class="form-control"
                   value="{{ old('rencana_selesai', $detailKDP?->rencana_selesai) }}">
        </div>
    </div>
@endif