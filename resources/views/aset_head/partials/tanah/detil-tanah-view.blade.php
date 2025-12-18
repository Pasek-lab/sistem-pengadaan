@if(optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.tanah'))
    <hr>
    <h6 class="text-muted mt-3">Informasi Spesifik Tanah</h6>
    
    <div class="row">
        {{-- Kolom Kiri --}}
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Luas</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->luas ?? '-' }} m²</dd>

                <dt class="col-sm-5">Status Sertifikat</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->status_sertifikat ?? '-' }}</dd>

                <dt class="col-sm-5">Nomor Sertifikat</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->nomor_sertifikat ?? '-' }}</dd>

                <dt class="col-sm-5">Nomor PSP</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->no_psp ?? '-' }}</dd>

                <dt class="col-sm-5">Penggunaan</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->penggunaan ?? '-' }}</dd>
                
                <dt class="col-sm-5">Link Sertifikat</dt>
                <dd class="col-sm-7">
                    @if(optional($detail->detailTanah)->link_sertifikat)
                        <a href="{{ asset('storage/' . $detail->detailTanah->link_sertifikat) }}" target="_blank">Lihat File</a>
                    @else
                        -
                    @endif
                </dd>

            </dl>
        </div>

        {{-- Kolom Kanan --}}
        <div class="col-md-6">
            <dl class="row">
                <dt class="col-sm-5">Alamat</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->alamat ?? '-' }}</dd>
                
                <dt class="col-sm-5">Provinsi</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->provinsi ?? '-' }}</dd>

                <dt class="col-sm-5">Kabupaten/Kota</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->kab_kota ?? '-' }}</dd>

                <dt class="col-sm-5">Kecamatan</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->kecamatan ?? '-' }}</dd>

                <dt class="col-sm-5">Kelurahan/Desa</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->kel_desa ?? '-' }}</dd>

                <dt class="col-sm-5">Koordinat</dt>
                <dd class="col-sm-7">{{ optional($detail->detailTanah)->koordinat ?? '-' }}</dd>
            </dl>
        </div>
    </div>
@endif