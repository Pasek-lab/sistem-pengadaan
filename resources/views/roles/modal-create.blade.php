{{-- CREATE ROLE MODAL --}}
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <form id="createRoleModal" action="{{ route('roles.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                            style="width:44px; height:44px;">
                            <i class="bi bi-plus-circle-fill fs-4"></i>
                        </div>
                        <h5 class="modal-title fw-semibold text-primary" id="modalCreateAsetHeadLabel">
                            Tambah Role Baru
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    {{-- Role Name --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nama Role <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control text-sm" required>
                    </div>

                    {{-- Role Permissions --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Role Permissions</h6>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="selectAll-create">
                            <label class="form-check-label small" for="selectAll-create">Select all</label>
                        </div>
                    </div>

                    @php
                    // Kumpulkan semua aksi agar header & baris sejajar
                    $allActions = collect($permissions)
                    ->flatMap(fn($perms) => array_keys($perms))
                    ->unique()
                    ->values()
                    ->toArray();

                    // Urutan umum kolom aksi
                    $order = ['create','read','update','delete','sync','im','import'];
                    usort($allActions, fn($a,$b) => (array_search($a,$order)??999) <=> (array_search($b,$order)??999));
                        @endphp

                        <div class=" rounded-3">
                            {{-- Header --}}
                            <div class="row g-0 bg-light border-bottom small text-muted">
                                <div class="col-6 px-3 py-2 fw-semibold">Module</div>
                                @foreach ($allActions as $act)
                                <div class="col text-center px-2 py-2 fw-semibold text-capitalize">{{ $act }}</div>
                                @endforeach
                            </div>

                            {{-- Isi --}}
                            @foreach ($permissions as $module => $perms)
                            <div class="row g-0 align-items-center border-bottom">
                                <div class="col-6 px-3 py-3">
                                    <div class="fw-semibold">{{ ucfirst($module) }}</div>
                                </div>

                                @foreach ($allActions as $act)
                                <div class="col text-center px-2 py-2">
                                    @if (isset($perms[$act]))
                                    @php
                                    $perm = $perms[$act];
                                    $id = "perm-create-{$perm->id}";
                                    @endphp
                                    <input
                                        class="form-check-input permission-checkbox-create"
                                        type="checkbox"
                                        name="permissions[]"
                                        id="{{ $id }}"
                                        value="{{ $perm->name }}">
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('createRoleModal');
        if (!modal) return;

        const selectAll = modal.querySelector('#selectAll-create');
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                modal.querySelectorAll('input.permission-checkbox-create').forEach(cb => {
                    if (!cb.disabled) cb.checked = selectAll.checked;
                });
            });
        }
    });
</script>
@endpush