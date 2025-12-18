<div class="modal fade" id="modalVendorDocs" tabindex="-1" aria-labelledby="modalVendorDocsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-file-earmark-text fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-semibold text-primary mb-0" id="modalVendorDocsLabel">
                            Dokumen Vendor
                        </h5>
                        <div class="text-muted small" id="vendorDocsPengadaanTitle">
                            {{-- Diisi via JS: nama pengadaan / kebutuhan --}}
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Body --}}
            <div class="modal-body pt-3">
                <div class="vendor-docs-body" id="vendorDocsBody">
                    <div class="text-center py-4 text-muted">
                        <div class="spinner-border spinner-border-sm mb-2" role="status"></div>
                        <div>Memuat dokumen vendor...</div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
