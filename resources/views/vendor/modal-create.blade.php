<div class="modal fade" id="modalCreateVendor" tabindex="-1" aria-labelledby="modalCreateVendorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-plus-circle-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalCreateVendorLabel">
                        Form Tambah Vendor
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form --}}
            <form id="formCreateVendor">
                @csrf
                <div class="modal-body pt-3">
                    <div class="alert alert-danger d-none error-box"></div>

                    <div class="row">
                        {{-- Akun Vendor (Opsional/Nullable) --}}
                        <div class="col-md-12 mb-3">
                            <label for="create_user_id" class="form-label">Akun Vendor (Opsional)</label>
                            <select class="form-select" id="create_user_id" name="user_id">
                                <option value="" selected>-- Tidak Ada Akun / Input Manual --</option>
                                @foreach ($vendorUsers as $user)
                                    <option value="{{ $user->id }}" data-name="{{ $user->name }}"
                                        data-email="{{ $user->email }}">
                                        {{ $user->name }} | {{ $user->username }} | {{ $user->identitas ?? '-' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text text-primary small">
                                <i class="bi bi-info-circle me-1"></i> Jika dipilih Nama PIC dan Email akan terisi
                                otomatis.
                            </div>
                        </div>

                        {{-- Nama Vendor --}}
                        <div class="col-md-12 mb-3">
                            <label for="create_nama" class="form-label">Nama Vendor (Perusahaan)</label>
                            <input type="text" class="form-control" id="create_nama" name="nama"
                                placeholder="Contoh: PT. Maju Mundur" required>
                        </div>

                        {{-- Email & Telepon (BARU) --}}
                        <div class="col-md-6 mb-3">
                            <label for="create_email" class="form-label">Email Perusahaan</label>
                            <input type="email" class="form-control" id="create_email" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="create_no_telepon" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" id="create_no_telepon" name="no_telepon"
                                placeholder="08..." required>
                        </div>

                        {{-- Alamat --}}
                        <div class="col-md-12 mb-3">
                            <label for="create_alamat" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="create_alamat" name="alamat" rows="2" required></textarea>
                        </div>

                        {{-- PIC --}}
                        <div class="col-md-6 mb-3">
                            <label for="create_pic" class="form-label">Nama PIC</label>
                            <input type="text" class="form-control" id="create_pic" name="pic" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="create_jabatan_pic" class="form-label">Jabatan PIC</label>
                            <input type="text" class="form-control" id="create_jabatan_pic" name="jabatan_pic"
                                required>
                        </div>

                        {{-- Jenis Jasa & MOU (BARU) --}}
                        <div class="col-md-12 mb-3">
                            <label for="create_jenis_jasa" class="form-label">Jenis Jasa</label>
                            <textarea class="form-control" id="create_jenis_jasa" name="jenis_jasa" rows="2"
                                placeholder="Jelaskan jenis jasa yang ditawarkan..." required></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="create_mou" class="form-label">Keterangan MOU</label>
                            <textarea class="form-control" id="create_mou" name="mou" rows="2"
                                placeholder="Detail kerjasama / Nomor MOU..." required></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('create_user_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const namaUser = selectedOption.getAttribute('data-name');
        const emailUser = selectedOption.getAttribute('data-email'); // Ambil email user jika ada

        if (namaUser) {
            document.getElementById('create_pic').value = namaUser;
        }
        // Fitur tambahan: Auto fill email jika user punya email
        if (emailUser) {
            document.getElementById('create_email').value = emailUser;
        }
    });
</script>
