<div class="modal fade" id="modalVerifikasiAsetHead" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header (senada, theme primary/info) --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px;height:44px;">
                        <i class="bi bi-shield-check fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary">
                        Form Verifikasi Kebutuhan Aset
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="formVerifikasiAsetHead" method="POST" action="#">
                @csrf
                {{-- Body --}}
                <div class="modal-body pt-3">
                    <p class="fs-6 mb-3 text-dark">
                        Anda akan melakukan verifikasi untuk aset:
                        <strong class="text-primary aset-nama">-</strong>
                    </p>

                    <div class="alert alert-primary small py-2 px-3 mb-3 border-0 rounded-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Pilih hasil verifikasi dan tambahkan catatan jika diperlukan.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Hasil Verifikasi</label>
                        <div class="d-flex flex-column gap-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="statusRevisi" value="2" required>
                                <label class="form-check-label" for="statusRevisi">
                                    Perlu Direvisi
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="statusSetuju" value="3" required>
                                <label class="form-check-label" for="statusSetuju">
                                    Disetujui (ACC)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-1">
                        <label for="catatan_verifikator_pengadaan" class="form-label fw-semibold">Catatan Verifikator <span class="text-muted">(Opsional)</span></label>
                        <textarea name="catatan_verifikator_pengadaan" id="catatan_verifikator_pengadaan"
                                  class="form-control" rows="3"
                                  placeholder="Isi catatan jika perlu direvisi..."></textarea>
                    </div>
                </div>

                {{-- Footer (senada) --}}
                <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4 text-white" id="btnSubmitVerif">
                        Simpan Hasil Verifikasi
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
