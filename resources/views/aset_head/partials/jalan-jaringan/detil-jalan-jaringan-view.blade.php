@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.jalan'))
    @php
        $detailJJ = $detail->detailJalanJaringan;
    @endphp
    <hr>
    <div class="pt-2 pb-3">
        <h6 class="fw-semibold text-primary mb-0">
            <i class="bi bi-info-circle me-1"></i>Informasi Spesifik Jalan & Jaringan
        </h6>
    </div>

    <div class="row">
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Panjang</dt>
                <dd class="col-sm-7">{{ number_format(optional($detailJJ)->panjang ?? 0, 2, ',', '.') }} meter</dd>

                <dt class="col-sm-5">Lebar</dt>
                <dd class="col-sm-7">{{ number_format(optional($detailJJ)->lebar ?? 0, 2, ',', '.') }} meter</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Jenis Konstruksi</dt>
                <dd class="col-sm-7">{{ optional($detailJJ)->jenis_konstruksi ?? '-' }}</dd>

                <dt class="col-sm-5">Tahun Bangun</dt>
                <dd class="col-sm-7">{{ optional($detailJJ)->tahun_bangun ?? '-' }}</dd>

                <dt class="col-sm-5">Kondisi Spesifik</dt>
                <dd class="col-sm-7">{{ $detail?->detailJalanJaringan?->kondisi ?? '-' }}</dd>
            </dl>
        </div>
    </div>
@endif
