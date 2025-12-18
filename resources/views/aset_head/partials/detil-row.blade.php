<div class="accordion-item">
    <h2 class="accordion-header" id="heading-{{ $detail->id }}">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapse-{{ $detail->id }}">

            {{-- TAMBAHKAN CHECKBOX INI --}}
            <input type="checkbox" class="form-check-input bulk-select-item me-2" value="{{ $detail->id }}"
                onclick="event.stopPropagation()">

            #{{ $loop->iteration }} | Kode: {{ $detail->kode_aset ?? '-' }} | NUP: {{ $detail->nup ?? '-' }}
        </button>
    </h2>
    <div id="collapse-{{ $detail->id }}" class="accordion-collapse collapse" data-bs-parent="#asetDetailAccordion">
        <div class="accordion-body">
            {{-- 1. Data Umum --}}
            @include('aset_head.partials.detil-umum-view', ['detail' => $detail])

            {{-- 2. Data Spesifik (Hanya akan tampil jika sesuai kondisi) --}}
            @include('aset_head.partials.tanah.detil-tanah-view', [
                'detail' => $detail,
                'asetHead' => $asetHead,
            ])
            @include('aset_head.partials.gedung.detil-gedung-view', [
                'detail' => $detail,
                'asetHead' => $asetHead,
            ])
            @include('aset_head.partials.peralatan-mesin.detil-peralatan-mesin-view', [
                'detail' => $detail,
                'asetHead' => $asetHead,
            ])
            @include('aset_head.partials.jalan-jaringan.detil-jalan-jaringan-view', [
                'detail' => $detail,
                'asetHead' => $asetHead,
            ])
            @include('aset_head.partials.tetap-lainnya.detil-aset-tetap-lainnya-view', [
                'detail' => $detail,
                'asetHead' => $asetHead,
            ])
            @include('aset_head.partials.kdp.detil-kdp-view', [
                'detail' => $detail,
                'asetHead' => $asetHead,
            ])
            @include('aset_head.partials.takberwujud.detil-takberwujud-view', [
                'detail' => $detail,
                'asetHead' => $asetHead,
            ])

            {{-- 3. Tombol Aksi --}}
            @php
                // 1. Lakukan 'load' di luar atribut untuk menghindari error parser Blade
                $detailWithRelations = $detail->load([
                    'detailTanah',
                    'detailGedung',
                    'detailPeralatanMesin',
                    'detailJalanJaringan',
                    'detailAsetTetapLainnya',
                    'detailKdp',
                    'detailTakberwujud',
                ]);
            @endphp

            <div class="d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#modalEditAsetDetil" {{-- 2. Sekarang @json() hanya memproses variabel sederhana --}}
                    data-detail='@json($detailWithRelations)'>
                    <i class="bi bi-pencil-fill me-1"></i> Edit
                </button>
            </div>
        </div>
    </div>
</div>
