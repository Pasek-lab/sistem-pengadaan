@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.takberwujud'))
    @php
        $detailTB = $detail->detailTakberwujud;
    @endphp
    <hr>
    <div class="pt-2 pb-3">
        <h6 class="fw-semibold text-primary mb-0">
            <i class="bi bi-info-circle me-1"></i>Informasi Aset Takberwujud
        </h6>
    </div>

    <div class="row">
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Jenis Aset</dt>
                <dd class="col-sm-7">{{ optional($detailTB)->jenis ?? '-' }}</dd>

                <dt class="col-sm-5">Nomor Registrasi</dt>
                <dd class="col-sm-7">{{ optional($detailTB)->nomor_registrasi ?? '-' }}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Pemegang Hak</dt>
                <dd class="col-sm-7">{{ optional($detailTB)->pemegang_hak ?? '-' }}</dd>

                <dt class="col-sm-5">Masa Berlaku</dt>
                <dd class="col-sm-7">
                    @if ($tgl = optional($detailTB)->masa_berlaku)
                        {{ \Carbon\Carbon::parse($tgl)->isoFormat('D MMMM YYYY') }}
                    @else
                        -
                    @endif
                </dd>
            </dl>
        </div>
        <div class="col-12">
            <dl class="row">
                <dt class="col-sm-12">Deskripsi</dt>
                <dd class="col-sm-12" style="white-space: pre-wrap;">{{ optional($detailTB)->deskripsi ?? '-' }}</dd>
            </dl>
        </div>
    </div>
@endif