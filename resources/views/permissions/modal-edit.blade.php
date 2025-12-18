<div class="modal fade" id="editPermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            {{-- Form edit permission --}}
            <form id="editPermissionForm" method="POST" action="#">
                @csrf
                @method('PUT')

                {{-- Header modal --}}
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold">Edit Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                {{-- Body modal --}}
                <div class="modal-body">
                    {{-- Hidden ID (diset otomatis dari tombol edit) --}}
                    <input type="hidden" id="editPermissionId">

                    {{-- Input nama permission --}}
                    <div class="mb-3">
                        <label for="editPermissionName" class="form-label">Nama Permission</label>
                        <input type="text" name="name" id="editPermissionName" class="form-control" required>
                        {{-- Feedback error (dinamis, ditampilkan via JS) --}}
                        <div class="invalid-feedback" id="editPermissionError" style="display:none"></div>
                    </div>
                </div>

                {{-- Footer modal --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Delegasi klik: tombol edit ada di tabel (DOM dinamis DataTables)
        $(document).on('click', '[data-edit-permission]', function() {
            // Ambil data-id dan data-name dari tombol edit
            const id = $(this).data('id');
            const name = $(this).data('name');

            // Isi input di modal
            $('#editPermissionId').val(id);
            $('#editPermissionName').val(name);

            // Reset error state
            $('#editPermissionError').hide().text('');
            $('#editPermissionName').removeClass('is-invalid');

            // Update action form sesuai ID (ex: /permissions/{id})
            const actionUrl = "{{ route('permissions.update', ':id') }}".replace(':id', id);
            $('#editPermissionForm').attr('action', actionUrl);

            // Tampilkan modal
            const modalEl = document.getElementById('editPermissionModal');
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
    });
</script>
@endpush