<div class="modal fade" id="modalCreateKategori" tabindex="-1" aria-labelledby="modalCreateKategoriLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-plus-circle-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalCreateKategoriLabel">
                        Tambah Kategori Baru
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form Create --}}
            <form id="formCreateKategori" action="{{ route('admin.marketplace-kategori.store') }}" method="POST">
                @csrf
                <div class="modal-body pt-3">
                    <div class="row">

                        {{-- 1. Nama Kategori --}}
                        <div class="col-12 mb-3">
                            <label for="create_nama" class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="create_nama" name="nama" required>
                            {{-- Wadah untuk error validasi --}}
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 2. Deskripsi --}}
                        <div class="col-12 mb-3">
                            <label for="create_deskripsi" class="form-label">Deskripsi (Opsional)</label>
                            <textarea class="form-control" id="create_deskripsi" name="deskripsi" rows="3"></textarea>
                            {{-- Wadah untuk error validasi --}}
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12">
                            <div class="card bg-light border-0 p-3 rounded-3">
                                <h6 class="fw-bold small text-primary mb-2">
                                    <i class="bi bi-link-45deg me-1"></i>Mapping Kode Aset (Otomatisasi)
                                </h6>
                                <p class="small text-muted mb-2">
                                    Pilih kode aset agar produk dalam kategori ini otomatis terdata saat checkout
                                    pengadaan.
                                </p>

                                {{-- Level 1 (Data langsung dari Controller) --}}
                                <div class="mb-2">
                                    <label class="small fw-bold">Aset Level 1</label>
                                    <select class="form-select form-select-sm" name="master_aset_lv1_id"
                                        id="create_lv1">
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
                                    <select class="form-select form-select-sm" name="master_aset_lv2_id" id="create_lv2"
                                        disabled>
                                        <option value="">-- Pilih Level 1 Dulu --</option>
                                    </select>
                                </div>

                                {{-- Level 3 --}}
                                <div class="mb-2">
                                    <label class="small fw-bold">Aset Level 3</label>
                                    <select class="form-select form-select-sm" name="master_aset_lv3_id" id="create_lv3"
                                        disabled>
                                        <option value="">-- Pilih Level 2 Dulu --</option>
                                    </select>
                                </div>

                                {{-- Level 4 --}}
                                <div class="mb-2">
                                    <label class="small fw-bold">Aset Level 4</label>
                                    <select class="form-select form-select-sm" name="master_aset_lv4_id" id="create_lv4"
                                        disabled>
                                        <option value="">-- Pilih Level 3 Dulu --</option>
                                    </select>
                                </div>

                                {{-- Level 5 --}}
                                <div class="mb-0">
                                    <label class="small fw-bold">Aset Level 5 (Barang)</label>
                                    <select class="form-select form-select-sm" name="master_aset_lv5_id" id="create_lv5"
                                        disabled>
                                        <option value="">-- Pilih Level 4 Dulu --</option>
                                    </select>
                                </div>

                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                Simpan
                            </button>
                        </div>
            </form>

        </div>
    </div>
</div>
