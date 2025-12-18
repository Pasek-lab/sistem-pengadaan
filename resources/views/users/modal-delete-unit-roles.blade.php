<div class="modal fade" id="modalDeleteUnitRole" tabindex="-1" aria-labelledby="modalDeleteUnitRoleLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md"> {{-- ukuran kecil & fokus --}}
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:38px; height:38px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-danger" id="modalDeleteUnitRoleLabel">
                        Konfirmasi Penghapusan Role
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            {{-- Form hapus --}}
            <form id="formDeleteUnitRole" method="POST" action="#">
                @csrf
                @method('DELETE')

                {{-- Body --}}
                <div class="modal-body pt-3 pb-0">
                    <p class="mb-2">
                        Apakah Anda yakin ingin menghapus
                        <strong class="text-danger" id="roleName"></strong>
                        pada unit <strong class="text-danger" id="unitName"></strong>
                        milik user <strong class="text-danger" id="userName"></strong>?
                    </p>
                    <div class="alert alert-warning small py-2 px-3 mt-3 mb-3 border-0 rounded-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Penghapusan ini bersifat sementara. Anda dapat menambahkan kembali role tersebut jika diperlukan.
                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 pt-0 justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger px-4">
                        Hapus
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
