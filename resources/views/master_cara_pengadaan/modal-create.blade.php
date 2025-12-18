<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('master_cara_pengadaan.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header border-0 pb-0">
        <div class="d-flex align-items-center">
          <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
               style="width:44px; height:44px;">
            <i class="bi bi-plus-circle-fill fs-4"></i>
          </div>
          <h5 class="modal-title fw-semibold text-primary" id="modalCreateAsetHeadLabel">
            Tambah Cara Pengadaan
          </h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="createPenjelasan" class="form-label">Penjelasan</label>
          <textarea name="penjelasan" id="createPenjelasan" class="form-control" rows="4" required>{{ old('penjelasan') }}</textarea>
        </div>
        {{-- Jika perlu hidden marker untuk validasi balik --}}
        <input type="hidden" name="form_type" value="create">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>