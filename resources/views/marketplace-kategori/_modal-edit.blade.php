<div class="modal fade" id="modalEditKategori" tabindex="-1" aria-labelledby="modalEditKategoriLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-pencil-square fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalEditKategoriLabel">
                        Edit Kategori
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form Edit --}}
            {{-- Action akan diisi oleh JavaScript --}}
            <form id="formEditKategori" action="#" method="POST">
                @csrf
                @method('PUT') {{-- Override method POST menjadi PUT --}}

                <div class="modal-body pt-3">
                    <div class="row">

                        {{-- 1. Nama Kategori --}}
                        <div class="col-12 mb-3">
                            <label for="edit_nama" class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="edit_nama" name="nama" required>
                            {{-- Wadah untuk error validasi --}}
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 2. Deskripsi --}}
                        <div class="col-12 mb-3">
                            <label for="edit_deskripsi" class="form-label">Deskripsi (Opsional)</label>
                            <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                            {{-- Wadah untuk error validasi --}}
                            <div class="invalid-feedback"></div>
                        </div>
                        {{-- [BARU] 3. Mapping Kode Aset (SIMAK BMN) --}}
                        <div class="col-12">
                            <div class="card bg-light border-0 p-3 rounded-3">
                                <h6 class="fw-bold small text-primary mb-2">
                                    <i class="bi bi-pencil-square me-1"></i>Edit Mapping Kode Aset
                                </h6>

                                {{-- Level 1 --}}
                                <div class="mb-2">
                                    <label class="small fw-bold">Aset Level 1</label>
                                    <select class="form-select form-select-sm" name="master_aset_lv1_id" id="edit_lv1">
                                        <option value="">-- Pilih Level 1 --</option>
                                        @foreach ($masterAsetLv1 ?? [] as $lv1)
                                            <option value="{{ $lv1->id }}">{{ $lv1->kode }} -
                                                {{ $lv1->penjelasan }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Level 2 --}}
                                <div class="mb-2">
                                    <label class="small fw-bold">Aset Level 2</label>
                                    <select class="form-select form-select-sm" name="master_aset_lv2_id" id="edit_lv2"
                                        disabled>
                                        <option value="">-- Pilih Level 1 Dulu --</option>
                                    </select>
                                </div>

                                {{-- Level 3 --}}
                                <div class="mb-2">
                                    <label class="small fw-bold">Aset Level 3</label>
                                    <select class="form-select form-select-sm" name="master_aset_lv3_id" id="edit_lv3"
                                        disabled>
                                        <option value="">-- Pilih Level 2 Dulu --</option>
                                    </select>
                                </div>

                                {{-- Level 4 --}}
                                <div class="mb-2">
                                    <label class="small fw-bold">Aset Level 4</label>
                                    <select class="form-select form-select-sm" name="master_aset_lv4_id" id="edit_lv4"
                                        disabled>
                                        <option value="">-- Pilih Level 3 Dulu --</option>
                                    </select>
                                </div>

                                {{-- Level 5 --}}
                                <div class="mb-0">
                                    <label class="small fw-bold">Aset Level 5 (Barang)</label>
                                    <select class="form-select form-select-sm" name="master_aset_lv5_id" id="edit_lv5"
                                        disabled>
                                        <option value="">-- Pilih Level 4 Dulu --</option>
                                    </select>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
