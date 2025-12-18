{{-- resources/views/aset_head/modal-realisasi-head.blade.php --}}
<div class="modal fade" id="modalRealisasiAsetHead" tabindex="-1" aria-labelledby="modalRealisasiAsetHeadLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header (Theme Success) --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-success" id="modalRealisasiAsetHeadLabel">
                        Konfirmasi Realisasi Aset
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="formRealisasiAsetHead" method="POST" action="#">
                @csrf
                {{-- Method POST sudah cukup, karena route-nya POST --}}

                {{-- Body --}}
                <div class="modal-body pt-3 pb-0">
                    <p class="mb-2">
                        Apakah Anda yakin ingin mengubah status aset
                        <strong class="aset-nama text-success"></strong>
                        menjadi <strong>Realisasi</strong>?
                    </p>
                    <div class="alert alert-success small py-2 px-3 mt-3 mb-3 border-0 rounded-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Tindakan ini akan menandakan bahwa aset telah selesai diadakan.
                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 pt-0 justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-lg me-1"></i> Ya, Realisasikan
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
        const modalEl = document.getElementById('modalRealisasiAsetHead');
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