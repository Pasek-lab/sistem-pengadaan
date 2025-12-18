<div class="modal fade" id="createPermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        {{-- Form create permission --}}
        <form id="createPermissionForm" method="POST" action="{{ route('permissions.store') }}" class="modal-content">
            @csrf

            {{-- Header modal --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-plus-circle-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalCreateAsetHeadLabel">
                        Tambah Permission
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Body modal: input nama permission --}}
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Permission</label>
                    <input type="text" name="name" class="form-control" placeholder="contoh: pengadaan.user.read" required>
                    <div class="form-text text-muted">
                        Gunakan format: <code>nama_sistem.modul.aksi</code> 
                        {{-- contoh: user.create, role.update, aset.delete --}}
                    </div>
                </div>
            </div>

            {{-- Footer modal: tombol aksi --}}
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
