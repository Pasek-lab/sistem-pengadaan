{{-- Modal untuk Edit Roles per Unit --}}
<div class="modal fade" id="modalEditUnitRoles" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            {{-- Form edit roles per unit --}}
            <form id="formEditUnitRoles" method="POST" action="#">
                @csrf
                @method('PUT')
                <input type="hidden" name="unit_id" id="selectedUnitId">

                {{-- Header modal --}}
                <div class="modal-header">
                    <h5 class="modal-title">
                        Edit Roles per Unit untuk <span id="userNameInModal" class="fw-bold"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                {{-- Body modal --}}
                <div class="modal-body">
                    <div class="alert alert-info d-flex align-items-start gap-2 mt-4">
                        <i class="bi bi-info-circle mt-1"></i>
                        <div>
                            Setelah disimpan, roles global user akan otomatis disinkronkan dari semua role-unit yang aktif.
                        </div>
                    </div>
                    {{-- Pilih Unit --}}
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Pilih Unit</label>
                            <select id="pilihUnit" class="form-select" style="width: 100%;">
                                <option value="">-- Pilih Unit untuk Diedit --</option>
                            </select>
                        </div>
                    </div>

                    {{-- Checklist Roles --}}
                    <div id="rolesChecklistContainer" class="mt-4">
                        <label class="form-label mb-2 fw-semibold">Pilih Roles untuk Unit terpilih</label>
                        <div id="rolesChecklist" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-2">
                            {{-- Checkbox roles akan digenerate lewat JavaScript --}}
                        </div>
                        <div id="rolesError" class="text-danger mt-2 small d-none"></div>
                    </div>

                    
                </div>

                {{-- Footer modal --}}
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-bs-dismiss="modal">Batal</button>
                    <button id="btnSimpanUnitRoles" class="btn btn-primary" type="submit" disabled>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script Modal --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalEditUnitRoles');
    const userNameInModal = document.getElementById('userNameInModal');
    const selectUnit = document.getElementById('pilihUnit');
    const rolesChecklistContainer = document.getElementById('rolesChecklistContainer');
    const rolesChecklist = document.getElementById('rolesChecklist');
    const btnSimpan = document.getElementById('btnSimpanUnitRoles');
    const hiddenUnitId = document.getElementById('selectedUnitId');

    // 🔍 Inisialisasi Select2 (searchbar aktif)
    $(selectUnit).select2({
        dropdownParent: $('#modalEditUnitRoles'),
        theme: 'bootstrap-5',
        placeholder: '-- Pilih Unit untuk Diedit --',
        width: '100%'
    });

    // Ketika tombol Edit diklik
    document.querySelectorAll('.btnEditUnitRoles').forEach(btn => {
        btn.addEventListener('click', () => {
            const userName = btn.dataset.userName;
            const units = JSON.parse(btn.dataset.units || '[]');

            // tampilkan nama user
            userNameInModal.textContent = userName;

            // kosongkan select & checklist
            $(selectUnit).empty().append('<option value="">-- Pilih Unit untuk Diedit --</option>');
            rolesChecklist.innerHTML = '';
            rolesChecklistContainer.classList.add('d-none');
            btnSimpan.disabled = true;

            // isi ulang select unit
            units.forEach(u => {
                const opt = new Option(u.name, u.id, false, false);
                $(selectUnit).append(opt);
            });

            // refresh select2
            $(selectUnit).trigger('change.select2');

            // buka modal
            const modalInstance = new bootstrap.Modal(modal);
            modalInstance.show();
        });
    });

    // Saat unit dipilih
    $(selectUnit).on('change', function() {
        const selectedUnit = $(this).val();
        hiddenUnitId.value = selectedUnit;

        if (!selectedUnit) {
            rolesChecklistContainer.classList.add('d-none');
            btnSimpan.disabled = true;
            return;
        }

        rolesChecklistContainer.classList.remove('d-none');
        btnSimpan.disabled = false;
    });
});
</script>
