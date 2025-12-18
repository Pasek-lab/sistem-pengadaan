<div class="modal fade" id="modalDeleteProduk" tabindex="-1" aria-labelledby="modalDeleteProdukLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md"> 
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:38px; height:38px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-danger" id="modalDeleteProdukLabel">
                        Konfirmasi Penghapusan Produk
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            {{-- Form hapus (action diisi oleh JS) --}}
            <form id="formDeleteProduk" method="POST" action="#">
                @csrf
                @method('DELETE')

                {{-- Body --}}
                <div class="modal-body pt-3 pb-0">
                    <p class="mb-2">
                        Apakah Anda yakin ingin menghapus produk
                        <strong class="delete-produk-nama text-danger"></strong>?
                    </p>
                    <div class="alert alert-warning small py-2 px-3 mt-3 mb-3 border-0 rounded-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Tindakan ini akan menonaktifkan produk.
                        Produk tidak akan tampil di marketplace.
                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 pt-0 justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-trash me-1"></i> Ya, Hapus
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>