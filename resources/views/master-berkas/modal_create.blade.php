{{-- Modal Create --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold">Tambah Jenis Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formCreate">
                <div class="modal-body">
                    {{-- Alert Error --}}
                    <div class="alert alert-danger d-none error-box"></div>
                    
                    <div class="mb-3">
                        <label for="uraian" class="form-label fw-semibold">Nama Dokumen</label>
                        <input type="text" class="form-control" name="uraian" placeholder="Contoh: Dokumen Teknis" required>
                        <div class="form-text">Nama dokumen yang akan muncul di dropdown vendor.</div>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>