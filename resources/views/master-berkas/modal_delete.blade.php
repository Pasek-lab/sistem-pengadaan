<div class="modal fade" id="modalDelete" tabindex="-1"
    aria-labelledby="modalDeleteLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:38px; height:38px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-danger" id="modalDeleteLabel">
                        Konfirmasi Penghapusan
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            {{-- Body --}}
            <div class="modal-body pt-3 pb-0">
                <p class="mb-2">
                    Apakah Anda yakin ingin menghapus
                    <strong id="delete_name" class="text-danger"></strong>?
                </p>
                <div class="alert alert-warning small py-2 px-3 mt-3 mb-3 border-0 rounded-3">
                    <i class="bi bi-info-circle me-1"></i>
                    Tindakan ini dapat mempengaruhi data yang menggunakan jenis dokumen tersebut.
                </div>
            </div>

            {{-- Footer --}}
            <div class="modal-footer border-0 pt-0 justify-content-end gap-2">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-danger px-4 btn-confirm-delete">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
            </div>

        </div>
    </div>
</div>
