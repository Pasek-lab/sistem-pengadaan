{{-- resources/views/aset_head/modal-putihkan-head.blade.php --}}
<div class="modal fade" id="modalPutihkanAsetHead" tabindex="-1" aria-labelledby="modalPutihkanAsetHeadLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- HEADER Danger --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-exclamation-octagon-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-danger" id="modalPutihkanAsetHeadLabel">
                        Konfirmasi Pemutihan Aset
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="formPutihkanAsetHead" method="POST" action="#">
                @csrf

                {{-- BODY --}}
                <div class="modal-body pt-3 pb-0">
                    <p class="mb-2">
                        Apakah Anda yakin ingin memutihkan aset
                        <strong class="aset-nama text-danger"></strong>?
                    </p>

                    <div class="alert alert-danger small py-2 px-3 mt-3 mb-3 border-0 rounded-3">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Aset yang diputihkan <strong>tidak akan lagi muncul</strong> dalam alur pengadaan.
                        Tindakan ini bersifat permanen.
                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="modal-footer border-0 pt-0 justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-trash3-fill me-1"></i> Ya, Putihkan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


{{-- Script untuk mengisi data modal --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('modalPutihkanAsetHead');
        if (modalEl) {
            modalEl.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const url = button.getAttribute('data-url');
                const nama = button.getAttribute('data-nama');

                const form = modalEl.querySelector('form');
                form.setAttribute('action', url);

                const namaEl = modalEl.querySelector('.aset-nama');
                namaEl.textContent = nama;
            });
        }
    });
</script>
@endpush