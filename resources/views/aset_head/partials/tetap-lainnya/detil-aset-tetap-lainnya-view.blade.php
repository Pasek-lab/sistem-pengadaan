@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.atl'))
    @php
        $detailLainnya = $detail->detailAsetTetapLainnya;
    @endphp
    <hr>
    <div class="pt-2 pb-3">
        <h6 class="fw-semibold text-primary mb-0">
            <i class="bi bi-info-circle me-1"></i>Informasi Aset Tetap Lainnya
        </h6>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Jenis</dt>
                <dd class="col-sm-7">{{ optional($detailLainnya)->jenis ?? '-' }}</dd>

                <dt class="col-sm-5">Identifikasi Khusus</dt>
                <dd class="col-sm-7">{{ optional($detailLainnya)->identifikasi_khusus ?? '-' }}</dd>

                <dt class="col-sm-5">Deskripsi</dt>
                <dd class="col-sm-7">{{ optional($detailLainnya)->deskripsi ?? '-' }}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Pencipta/Pengarang</dt>
                <dd class="col-sm-7">{{ optional($detailLainnya)->pencipta ?? '-' }}</dd>

                <dt class="col-sm-5">Tahun Terbit</dt>
                <dd class="col-sm-7">{{ optional($detailLainnya)->tahun_terbit ?? '-' }}</dd>
            </dl>
        </div>
    </div>
@endif