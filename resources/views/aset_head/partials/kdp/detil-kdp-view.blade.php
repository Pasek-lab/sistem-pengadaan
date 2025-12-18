@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.kdp'))
    @php
        $detailKDP = $detail->detailKdp;
    @endphp
    <hr>
    <div class="pt-2 pb-3">
        <h6 class="fw-semibold text-primary mb-0">
            <i class="bi bi-info-circle me-1"></i>Informasi Konstruksi Dalam Pengerjaan (KDP)
        </h6>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Nama Proyek</dt>
                <dd class="col-sm-7">{{ optional($detailKDP)->nama_proyek ?? '-' }}</dd>

                <dt class="col-sm-5">Tahun Anggaran</dt>
                <dd class="col-sm-7">{{ optional($detailKDP)->tahun_anggaran ?? '-' }}</dd>

                <dt class="col-sm-5">Nilai Kontrak</dt>
                <dd class="col-sm-7">Rp {{ number_format(optional($detailKDP)->nilai_kontrak ?? 0, 2, ',', '.') }}</dd>
            </dl>
        </div>
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Kontraktor</dt>
                <dd class="col-sm-7">{{ optional($detailKDP)->kontraktor ?? '-' }}</dd>

                <dt class="col-sm-5">Rencana Selesai</dt>
                <dd class="col-sm-7">
                    @if ($tgl = optional($detailKDP)->rencana_selesai)
                        {{ \Carbon\Carbon::parse($tgl)->isoFormat('D MMMM YYYY') }}
                    @else
                        -
                    @endif
                </dd>

                <dt class="col-sm-5">Progres</dt>
                <dd class="col-sm-7">{{ number_format(optional($detailKDP)->progres ?? 0, 2, ',', '.') }} %</dd>
            </dl>
        </div>
    </div>
@endif