<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-plus-circle-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalCreateAsetHeadLabel">
                        Tambah User
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formCreateUser" method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="modal-body">
                    {{-- === Toggle Mode === --}}
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="fw-semibold">Mode Pembuatan:</span>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="toggleMode" name="creation_mode" value="sdm">
                            <label class="form-check-label" for="toggleMode">Manual</label>
                        </div>
                    </div>

                    {{-- === Informasi Mode SDM === --}}
                    <div id="infoModeSdm" class="alert alert-info py-2 mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Jika data SDM tidak ada, pastikan sudah melakukan sinkronisasi pada menu SDM.
                        Jika tetap tidak ada maka hubungi <strong>UPA TIK</strong>.
                    </div>

                    {{-- === FORM MODE SDM === --}}
                    <div id="formModeSdm">
                        <div class="row g-3">
                            {{-- Jenis --}}
                            <div class="col-md-6">
                                <label for="jenis_sdm" class="form-label">Jenis</label>
                                <select name="jenis_sdm" id="jenis_sdm" class="form-select uniform-select">
                                    <option value="">-- Pilih Jenis --</option>
                                    @foreach ($master_sdm->pluck('jenis')->unique() as $jenis)
                                    <option value="{{ $jenis }}">{{ ucfirst($jenis) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Nama SDM (hidden by default) --}}
                            <div class="col-md-6 d-none" id="wrapNamaSdm">
                                <label for="master_sdm_id" class="form-label">Nama SDM</label>
                                <select name="master_sdm_id" id="master_sdm_id" class="form-select js-select2 uniform-select">
                                    <option value="">-- Pilih Jenis terlebih dahulu --</option>
                                </select>
                            </div>

                            {{-- Rules Global (hidden by default) --}}
                            <div class="col-12 d-none" id="wrapRulesGlobal">
                                <label class="form-label">Rules Global</label>
                                <div class="row">
                                    @foreach ($roles as $role)
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="roles[]" id="role_{{ $role->id }}" value="{{ $role->name }}">
                                            <label class="form-check-label" for="role_{{ $role->id }}">{{ ucfirst($role->name) }}</label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <small class="text-muted d-block mt-1">*Bisa pilih lebih dari satu</small>
                            </div>
                        </div>
                    </div>

                    {{-- === FORM MODE MANUAL === --}}
                    <div id="formModeManual" class="d-none">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama</label>
                                <input type="text" name="name" class="form-control" placeholder="Nama lengkap">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Username unik">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="contoh@email.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kategori</label>
                                <select name="category" class="form-select">
                                    @foreach ($categories as $cat)
                                    <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Identitas</label>
                                <input type="text" name="identitas" class="form-control" placeholder="NIP / NIM / No. Identitas">
                            </div>

                            {{-- Rules Global --}}
                            <div class="col-12">
                                <label class="form-label">Rules Global</label>
                                <div class="row">
                                    @foreach ($roles as $role)
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="roles[]" id="manual_role_{{ $role->id }}" value="{{ $role->name }}">
                                            <label class="form-check-label" for="manual_role_{{ $role->id }}">{{ ucfirst($role->name) }}</label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <small class="text-muted d-block mt-1">*Bisa pilih lebih dari satu</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleMode = document.getElementById('toggleMode');
        const formModeSdm = document.getElementById('formModeSdm');
        const formModeManual = document.getElementById('formModeManual');
        const infoModeSdm = document.getElementById('infoModeSdm');
        const jenisSelect = document.getElementById('jenis_sdm');
        const wrapNamaSdm = document.getElementById('wrapNamaSdm');
        const wrapRulesGlobal = document.getElementById('wrapRulesGlobal');
        const namaSelect = $('#master_sdm_id');

        const allSdm = @json($master_sdm);

        // Toggle mode manual/SDM
        toggleMode.addEventListener('change', function() {
            if (this.checked) {
                this.value = 'manual';
                formModeManual.classList.remove('d-none');
                formModeSdm.classList.add('d-none');
                infoModeSdm.classList.add('d-none');
            } else {
                this.value = 'sdm';
                formModeManual.classList.add('d-none');
                formModeSdm.classList.remove('d-none');
                infoModeSdm.classList.remove('d-none');
            }
        });

        // Saat jenis dipilih
        jenisSelect.addEventListener('change', function() {
            const jenis = this.value;
            wrapRulesGlobal.classList.add('d-none');
            namaSelect.prop('disabled', true).empty().trigger('change.select2');

            if (jenis) {
                wrapNamaSdm.classList.remove('d-none');
                const filtered = allSdm.filter(sdm => sdm.jenis === jenis);

                if (filtered.length) {
                    namaSelect.append(new Option('-- Pilih Nama SDM --', '', true, false));
                    filtered.forEach(sdm => {
                        namaSelect.append(new Option(sdm.nama, sdm.id, false, false));
                    });
                    namaSelect.prop('disabled', false);
                } else {
                    namaSelect.append(new Option('Tidak ada data SDM untuk jenis ini', '', true, false));
                }

                // update tampilan select2 global
                namaSelect.trigger('change.select2');
            } else {
                wrapNamaSdm.classList.add('d-none');
            }
        });

        // Saat Nama SDM dipilih
        namaSelect.on('change', function() {
            const selectedVal = $(this).val();
            wrapRulesGlobal.classList.toggle('d-none', !selectedVal);
        });
    });
</script>

@endpush

@push('styles')
<style>
   
</style>
@endpush