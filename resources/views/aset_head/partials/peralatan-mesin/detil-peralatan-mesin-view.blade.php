@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.peralatan'))
    @php
        $detailPeralatan = $detail->detailPeralatanMesin;
    @endphp
    <hr>
    <div class="pt-2 pb-3">
        <h6 class="fw-semibold text-primary mb-0">
            <i class="bi bi-info-circle me-1"></i>Informasi Spesifik Peralatan & Mesin
        </h6>
    </div>

    {{-- Info Umum Peralatan --}}
    <div class="row">
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Tipe / Model</dt>
                <dd class="col-sm-7">{{ optional($detailPeralatan)->tipe ?? '-' }}</dd>

                <dt class="col-sm-5">Pabrikan</dt>
                <dd class="col-sm-7">{{ optional($detailPeralatan)->pabrikan ?? '-' }}</dd>

                <dt class="col-sm-5">Tahun Buat</dt>
                <dd class="col-sm-7">{{ optional($detailPeralatan)->tahun_buat ?? '-' }}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Nomor Seri</dt>
                <dd class="col-sm-7">{{ optional($detailPeralatan)->nomor_seri ?? '-' }}</dd>

                <dt class="col-sm-5">Kapasitas</dt>
                <dd class="col-sm-7">{{ optional($detailPeralatan)->kapasitas ?? '-' }}</dd>

                <dt class="col-sm-5">Warna</dt>
                <dd class="col-sm-7">{{ optional($detailPeralatan)->warna ?? '-' }}</dd>
            </dl>
        </div>
    </div>

    {{-- Info Spesifik Kendaraan (jika ada) --}}
    @if (optional($detailPeralatan)->no_rangka || optional($detailPeralatan)->no_mesin || optional($detailPeralatan)->no_polisi)
        <h6 class="text-muted mt-3">Info Kendaraan</h6>
        <div class="row">
            <div class="col-md-6">
                <dl class="row">
                    <dt class="col-sm-5">No. Rangka</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->no_rangka ?? '-' }}</dd>

                    <dt class="col-sm-5">No. Mesin</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->no_mesin ?? '-' }}</dd>

                    <dt class="col-sm-5">No. Polisi</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->no_polisi ?? '-' }}</dd>
                </dl>
            </div>
            <div class="col-md-6">
                <dl class="row">
                    <dt class="col-sm-5">Kapasitas Mesin</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->kapasitas_mesin ?? '-' }}</dd>

                    <dt class="col-sm-5">No. BPKB</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->no_bpkb ?? '-' }}</dd>

                    <dt class="col-sm-5">No. STNK</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->no_stnk ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    @endif

    {{-- Info Spesifik Komputer (jika ada) --}}
    @if (optional($detailPeralatan)->processor || optional($detailPeralatan)->ram || optional($detailPeralatan)->storage)
        <h6 class="text-muted mt-3">Info Komputer/IT</h6>
        <div class="row">
            <div class="col-md-6">
                <dl class="row">
                    <dt class="col-sm-5">Processor</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->processor ?? '-' }}</dd>

                    <dt class="col-sm-5">RAM</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->ram ?? '-' }}</dd>
                </dl>
            </div>
            <div class="col-md-6">
                <dl class="row">
                    <dt class="col-sm-5">Storage</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->storage ?? '-' }}</dd>

                    <dt class="col-sm-5">Operating System</dt>
                    <dd class="col-sm-7">{{ optional($detailPeralatan)->os ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    @endif

    {{-- Info Spesifikasi Teknis --}}
    @if (optional($detailPeralatan)->spesifikasi_teknis)
        <h6 class="text-muted mt-3">Spesifikasi Teknis Lainnya</h6>
        <p style="white-space: pre-wrap;">{{ optional($detailPeralatan)->spesifikasi_teknis }}</p>
    @endif

@endif