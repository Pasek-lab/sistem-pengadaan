{{-- Modal edit role (per role id) --}}
<div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-lg-down">
        <div class="modal-content">

            {{-- Form update role --}}
           <form class="editRoleModal" action="{{ route('roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Header modal --}}
                <div class="modal-header">
                    <h5 class="modal-title">Edit Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Body modal --}}
                <div class="modal-body pt-3">
                    {{-- Input nama role --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Nama Role <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" class="form-control text-sm" value="{{ $role->name }}" required>
                    </div>

                    {{-- Header: judul + toggle pilih semua permission --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Role Permissions</h6>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="selectAll-{{ $role->id }}">
                            <label class="form-check-label small" for="selectAll-{{ $role->id }}">Select all</label>
                        </div>
                    </div>

                    @php
                    // Kumpulkan semua aksi dari setiap modul (untuk kolom header)
                    $allActions = collect($permissions)->flatMap(fn($perms) => array_keys($perms))->unique()->values()->toArray();

                    // Urutan umum kolom (CRUD dkk)
                    $order = ['create','read','update','delete','sync','im','import'];
                    usort($allActions, fn($a,$b) => (array_search($a,$order)??999) <=> (array_search($b,$order)??999));

                        // Daftar permission yang dimiliki role (untuk checked)
                        $checkedNames = $role->permissions->pluck('name')->toArray();
                        @endphp

                        <div class=" rounded-3">
                            {{-- Header grid (lengket) --}}
                            <div class="row g-0 bg-light border-bottom small text-muted perm-grid-header">
                                <div class="col-6 px-3 py-2 fw-semibold">Module</div>
                                @foreach ($allActions as $act)
                                <div class="col text-center px-2 py-2 fw-semibold text-capitalize">{{ $act }}</div>
                                @endforeach
                            </div>

                            {{-- Baris per modul --}}
                            @foreach ($permissions as $module => $perms)
                            <div class="row g-0 align-items-center border-bottom">
                                {{-- Nama modul --}}
                                <div class="col-6 px-3 py-3">
                                    <div class="fw-semibold">{{ ucfirst($module) }}</div>
                                </div>

                                {{-- Kolom checkbox per aksi --}}
                                @foreach ($allActions as $act)
                                <div class="col text-center px-2 py-2">
                                    @if(isset($perms[$act]))
                                    @php
                                    $perm = $perms[$act];
                                    $id = "perm-edit-{$role->id}-{$perm->id}";
                                    $isChecked = in_array($perm->name, $checkedNames);
                                    @endphp
                                    {{-- Checkbox permission --}}
                                    <input
                                        class="form-check-input permission-checkbox"
                                        type="checkbox"
                                        name="permissions[]"
                                        id="{{ $id }}"
                                        value="{{ $perm->name }}"
                                        {{ $isChecked ? 'checked' : '' }}>
                                    @else
                                    {{-- Tanda tidak ada permission untuk aksi ini --}}
                                    <span class="text-muted">—</span>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                </div>

                {{-- Footer modal --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('styles')
<style>
    /* Batasi tinggi isi modal agar bisa scroll */
    .edit-role-modal .modal-body {
        max-height: calc(100vh - 220px);
        overflow: auto;
    }


    /* (Fallback) Batasi tinggi body modal */
    .modal-body {
        max-height: calc(100vh - 220px);
        overflow: auto;
    }

</style>
@endpush

@push('scripts')
<script>
    // Toggle "Select all" untuk centang/uncentang semua permission di modal ini
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('editRoleModal{{ $role->id }}');
        if (!modal) return;

        const selectAll = modal.querySelector('#selectAll-{{ $role->id }}');
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                modal.querySelectorAll('input.permission-checkbox').forEach(cb => {
                    if (!cb.disabled) cb.checked = selectAll.checked;
                });
            });
        }
    });
</script>
@endpush