<div class="modal fade" id="modalEditAsetDetil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Detil Aset</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditAsetDetil" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    {{-- ==== TAMBAHKAN BLOK ERROR INI ==== --}}
                    @if ($errors->any() && old('form_type') === 'create_detil')
                        <div class="alert alert-danger">
                            <h5 class="alert-heading">Terjadi Kesalahan Validasi</h5>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Input tersembunyi untuk identifikasi form saat terjadi error --}}
                    <input type="hidden" name="form_type" value="edit_detil">

                    {{-- ==== PERBAIKAN DI SINI: Tambahkan 'masterUnits' ==== --}}
                    @include('aset_head.partials.form-umum-detil', [
                        'prefix' => 'edit_',
                        'detail' => null,
                        'hide_autofield' => true,
                        'masterUnits' => $masterUnits,
                    ])

                    {{-- Panggil form spesifik dengan prefix 'edit_' --}}
                    @include('aset_head.partials.tanah.form-tanah-detil', [
                        'prefix' => 'edit_',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.gedung.form-gedung-detil', [
                        'prefix' => 'edit_',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.jalan-jaringan.form-jalan-jaringan-detil', [
                        'prefix' => 'edit_',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.peralatan-mesin.form-peralatan-mesin-detil', [
                        'prefix' => 'edit_',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.tetap-lainnya.form-aset-tetap-lainnya-detil', [
                        'prefix' => 'edit_',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.kdp.form-kdp-detil', [
                        'prefix' => 'edit_',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])
                    @include('aset_head.partials.takberwujud.form-takberwujud-detil', [
                        'prefix' => 'edit_',
                        'asetHead' => $asetHead,
                        'detail' => null,
                    ])

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
