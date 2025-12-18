<div class="modal fade" id="modalTambahAsetDetil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header (tema primary) --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-plus-circle-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary">
                        Tambah Detil Aset Baru
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="formTambahDetilAset" action="{{ route('aset-detil.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="aset_head_id" value="{{ $asetHead->id }}">
                <input type="hidden" name="form_type" value="create_detil">

                <div class="modal-body pt-3">

                    {{-- Error validasi (khusus form create_detil) --}}
                    @if ($errors->any() && old('form_type') === 'create_detil')
                        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
                            <h6 class="fw-semibold mb-2">
                                <i class="bi bi-exclamation-circle me-2"></i> Terjadi Kesalahan Validasi
                            </h6>
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Penanda jenis form --}}
                    <input type="hidden" name="form_type" value="create_detil">

                    {{-- Form umum detil (default nilai dari head) --}}
                    @include('aset_head.partials.form-umum-detil', [
                        'prefix' => '',
                        'detail' => null,
                        'hide_autofield' => true,
                        'masterUnits' => $masterUnits,
                        'defaultUnitId' => $asetHead->master_unit_id,
                    ])
                    {{-- Form spesifik (tanah/gedung) --}}
                    @include('aset_head.partials.tanah.form-tanah-detil', [
                        'prefix' => '',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.gedung.form-gedung-detil', [
                        'prefix' => '',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.jalan-jaringan.form-jalan-jaringan-detil', [
                        'prefix' => '',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.peralatan-mesin.form-peralatan-mesin-detil', [
                        'prefix' => '',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.tetap-lainnya.form-aset-tetap-lainnya-detil', [
                        'prefix' => '',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.kdp.form-kdp-detil', [
                        'prefix' => '',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.takberwujud.form-takberwujud-detil', [
                        'prefix' => '',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])

                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary btn-submit-create px-4">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
