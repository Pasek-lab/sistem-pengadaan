{{-- resources/views/pengadaans/modal-pilih-pemenang.blade.php --}}
<div class="modal fade" id="modalPilihPemenang" tabindex="-1" aria-labelledby="modalPilihPemenangTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:40px;height:40px;">
                        <i class="bi bi-trophy-fill fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-semibold text-success" id="modalPilihPemenangTitle">
                            Pilih Pemenang Vendor
                        </h5>
                        <div class="small text-muted mt-1" id="pilihPengadaanInfo">
                            {{-- akan diisi via JS: "Pengadaan: ..." --}}
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            {{-- Form --}}
            <form id="formPilihPemenang" method="POST" action="#">
                @csrf
                {{-- id pengadaan & URL action akan di-set lewat JS --}}
                <div class="modal-body pt-3">

                    {{-- Info umum --}}
                    <p class="mb-3">
                        Silakan pilih salah satu vendor sebagai pemenang untuk pengadaan ini.
                    </p>

                    {{-- List vendor (radio) akan di-render JS ke sini --}}
                    <div id="winnerVendorList" class="mb-3">
                        <div class="alert alert-info mb-0">
                            Memuat daftar vendor...
                        </div>
                    </div>

                    {{-- Ringkasan pilihan --}}
                    <div class="border-top-dashed pt-3 mt-2">                       
                        <div class="alert alert-warning small mt-3 mb-0">
                            Pastikan dokumen penawaran dan persyaratan vendor sudah diverifikasi
                            sebelum menetapkan pemenang.
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Tetapkan Pemenang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>