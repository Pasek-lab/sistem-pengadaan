<div class="modal fade" id="modalEditVendor" tabindex="-1" aria-labelledby="modalEditVendorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-pencil-square fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalEditVendorLabel">
                        Form Edit Vendor
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form (action diisi JS) --}}
            <form id="formEditVendor" action="#" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body pt-3">
                    <div class="alert alert-danger d-none error-box"></div>
                    <input type="hidden" name="modal_form" value="edit">

                    <div class="row">
                        {{-- Akun Vendor --}}
                        <div class="col-md-12 mb-3">
                            <label for="edit_user_id" class="form-label">Akun Vendor</label>
                            <select class="form-select" id="edit_user_id" name="user_id">
                                {{-- Opsi diisi via JS --}}
                            </select>
                        </div>

                        {{-- Nama Vendor --}}
                        <div class="col-md-12 mb-3">
                            <label for="edit_nama" class="form-label">Nama Vendor</label>
                            <input type="text" class="form-control" id="edit_nama" name="nama" required>
                        </div>

                        {{-- Email & Telepon --}}
                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label">Email Perusahaan</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_no_telepon" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" id="edit_no_telepon" name="no_telepon" required>
                        </div>

                        {{-- Alamat --}}
                        <div class="col-md-12 mb-3">
                            <label for="edit_alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="edit_alamat" name="alamat" rows="2" required></textarea>
                        </div>

                        {{-- PIC --}}
                        <div class="col-md-6 mb-3">
                            <label for="edit_pic" class="form-label">Nama PIC</label>
                            <input type="text" class="form-control" id="edit_pic" name="pic" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_jabatan_pic" class="form-label">Jabatan PIC</label>
                            <input type="text" class="form-control" id="edit_jabatan_pic" name="jabatan_pic"
                                required>
                        </div>

                        {{-- Jenis Jasa & MOU --}}
                        <div class="col-md-12 mb-3">
                            <label for="edit_jenis_jasa" class="form-label">Jenis Jasa</label>
                            <textarea class="form-control" id="edit_jenis_jasa" name="jenis_jasa" rows="2" required></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="edit_mou" class="form-label">Keterangan MOU</label>
                            <textarea class="form-control" id="edit_mou" name="mou" rows="2" required></textarea>
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>
