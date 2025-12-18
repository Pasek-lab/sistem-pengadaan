@if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.gedung'))
    <hr>
    <div class="pt-2 pb-3">
    <h6 class="fw-semibold text-primary mb-0">
        <i class="bi bi-info-circle me-1"></i>Informasi Spesifik Gedung & Bangunan
    </h6>
</div>
   

    <div class="row">
        {{-- Kolom Kiri --}}
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Nama Bangunan</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->nama_bangunan ?? '-' }}</dd>

                <dt class="col-sm-5">Tipe</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->type ?? '-' }}</dd>

                <dt class="col-sm-5">Luas Bangunan</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->luas_bangunan ?? '-' }} m²</dd>

                <dt class="col-sm-5">Jumlah Lantai</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->jumlah_lantai ?? '-' }}</dd>

                <dt class="col-sm-5">Tahun Bangun</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->tahun_bangun ?? '-' }}</dd>

                <dt class="col-sm-5">Konstruksi</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->konstruksi ?? '-' }}</dd>

            </dl>
        </div>

        {{-- Kolom Kanan --}}
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">No. SK PSP</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->no_sk_psp ?? '-' }}</dd>

                <dt class="col-sm-5">Tanggal Perolehan</dt>
                <dd class="col-sm-7">
                    @if ($tgl = $detail?->detailGedung?->tgl_perolehan)
                        {{ \Carbon\Carbon::parse($tgl)->isoFormat('D MMMM YYYY') }}
                    @else
                        -
                    @endif
                </dd>

                <dt class="col-sm-5">Umur Ekonomis</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->umur_ekonomis ?? '-' }} Tahun</dd>

                <dt class="col-sm-5">Fungsi</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->fungsi ?? '-' }}</dd>

                <dt class="col-sm-5">Koordinat</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->koordinat ?? '-' }}</dd>

                {{-- <dt class="col-sm-5">Di Atas Tanah</dt>
                <dd class="col-sm-7">{{ $detail?->detailGedung?->tanah?->nomor_sertifikat ?? 'N/A' }}</dd> --}}
            </dl>
        </div>
    </div>
@endif
