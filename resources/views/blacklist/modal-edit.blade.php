<div class="modal fade" id="modalEditBlacklist" tabindex="-1" aria-labelledby="modalEditBlacklistLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-pencil-square fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalEditBlacklistLabel">
                        Form Edit Blacklist
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form (action diset oleh JS) --}}
             <form id="formEditBlacklist"
            action="#"
            method="POST"
            data-ajax="true">
                @csrf
                @method('PUT')
                <div class="modal-body pt-3">

                    {{-- Menampilkan Error Validasi (jika ada) --}}
                    @if ($errors->any() && old('modal_form') === 'edit_blacklist')
                        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
                            <h6 class="fw-semibold mb-2">
                                <i class="bi bi-exclamation-circle me-2"></i> Gagal Menyimpan!
                            </h6>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    {{-- Identifier modal --}}
                    <input type="hidden" name="modal_form" value="edit_blacklist">

                    <div class="row">
                        {{-- Dropdown Vendor --}}
                        <div class="col-md-12 mb-3">
                            <label for="edit_vendor_id" class="form-label">Vendor yang di-Blacklist<span class="text-danger">*</span></label>
                            <select class="form-select js-select2 @error('vendor_id') is-invalid @enderror"
                            data-placeholder="-- Pilih Vendor --"
                                id="edit_vendor_id" name="vendor_id" required>
                                <option value="">-- Pilih Vendor --</option>
                            </select>
                            @error('vendor_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tgl Berlaku --}}
                        <div class="col-md-6 mb-3">
                            <label for="edit_tgl_berlaku" class="form-label">Tanggal Berlaku<span class="text-danger">*</span></label>
                            <input type="date"
                                class="form-control @error('tgl_berlaku') is-invalid @enderror"
                                id="edit_tgl_berlaku" name="tgl_berlaku" value="{{ old('tgl_berlaku') }}" required>
                            @error('tgl_berlaku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Durasi --}}
                        <div class="col-md-6 mb-3">
                            <label for="edit_durasi_bulan" class="form-label">Durasi (Bulan)<span class="text-danger">*</span></label>
                            <input type="number"
                                class="form-control @error('durasi_bulan') is-invalid @enderror"
                                id="edit_durasi_bulan" name="durasi_bulan" value="{{ old('durasi_bulan') }}" min="1" required>
                            @error('durasi_bulan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Status --}}
                        <div class="col-md-12 mb-3">
                            <label for="edit_status" class="form-label">Status Blacklist<span class="text-danger">*</span></label>
                             <select class="form-select @error('status') is-invalid @enderror"
                                id="edit_status" name="status" required>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Ditayangkan</option>
                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Ditangguhkan</option>
                                <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>Berakhir</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Keterangan --}}
                        <div class="col-md-12 mb-3">
                            <label for="edit_keterangan" class="form-label">Keterangan / Alasan<span class="text-danger">*</span></label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                id="edit_keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary btn-submit-edit px-4">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- Script untuk auto-open modal jika ada error validasi --}}
@if ($errors->any() && old('modal_form') === 'edit_blacklist')
    @push('scripts')
        <script>
            $(document).ready(function() {
                var editModal = new bootstrap.Modal(document.getElementById('modalEditBlacklist'));
                editModal.show();
            });
        </script>
    @endpush
@endif
