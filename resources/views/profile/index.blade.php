@extends('layouts.app')
@section('page_title', 'Profil Saya')
@section('breadcrumb')
<li class="breadcrumb-item active text-black" aria-current="page">
    Profil
</li>
@endsection

@section('content')
<div class="container mt-4">

    {{-- CARD OVERVIEW (ATAS) --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body">
            {{-- Header --}}
            <div class="d-flex align-items-center mb-3">
                {{-- Foto Profil --}}
                <div class="me-3">
                    @if (Auth::user()->avatar_url)
                    <img src="{{ Auth::user()->avatar_url }}"
                        alt="Avatar {{ auth()->user()->name }}"
                        class="rounded-circle border border-light shadow-sm"
                        style="width:80px; height:80px; object-fit:cover;">
                    @else
                    <div class="bg-primary text-white fw-bold rounded-circle border border-light shadow-sm 
                                    d-flex align-items-center justify-content-center"
                        style="width:80px; height:80px; font-size:1.5rem;"
                        title="Avatar default — klik Edit Profil untuk mengganti"
                        role="img" aria-label="Avatar inisial {{ auth()->user()->name }}">
                        {{ collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper(substr($w,0,1)))->take(2)->implode('') }}
                    </div>
                    @endif
                </div>

                {{-- Nama + Info --}}
                <div class="flex-grow-1">
                    {{-- Nama Pengguna --}}
                    <h4 class="fw-bold mb-1 text-dark">{{ auth()->user()->name }}</h4>

                    {{-- Role & Email --}}
                    <div class="d-flex flex-wrap small fw-semibold text-muted">
                        <div class="d-flex align-items-center me-3">
                            <i class="bi bi-person-fill me-1"></i>
                            <span>{{ $activeRole->name ?? (auth()->user()->getRoleNames()->first() ?? 'User') }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-envelope-fill me-1"></i>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Info pengguna --}}
            <div class="table-responsive">
                <table class="table table-borderless small mb-4">
                    <tbody>
                        <tr>
                            <th class="text-secondary" style="width:35%;">Nama Lengkap</th>
                            <td class="fw-semibold text-dark">{{ auth()->user()->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-secondary">Email</th>
                            <td class="fw-semibold text-dark">{{ auth()->user()->email }}</td>
                        </tr>
                        <tr>
                            <th class="text-secondary">Unit Aktif</th>
                            <td class="fw-semibold text-dark">{{ $activeUnit->nama_unit ?? 'Belum ada unit aktif' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Tombol Edit Profil --}}
            <button class="btn btn-outline-primary btn-sm px-3 rounded-3"
                data-bs-toggle="modal" data-bs-target="#editProfileModal"
                aria-label="Edit Profil">
                <i class="bi bi-pencil me-1"></i> Edit Profil
            </button>
        </div>
    </div>

    {{-- CARD SETTINGS (BAWAH) --}}
    <div class="row g-4">
        {{-- Card kiri: Pilih Role & Unit Aktif --}}
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3">Pilih Role & Unit Aktif</h5>

                    @if ($activeRole && $activeUnit)
                    <div class="alert alert-primary py-2 small mb-3 shadow-sm">
                        <strong>Aktif sebagai:</strong> {{ $activeRole->name }} di {{ $activeUnit->nama_unit }}
                    </div>
                    @endif

                    <form action="{{ route('profile.switch-role') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <select name="unit_role_id" class="form-select js-select2"
                                data-placeholder="Pilih Unit Penempatan…" required>
                                <option></option>
                                @foreach (auth()->user()->roleUnitAssignments as $assignment)
                                <option value="{{ $assignment->id }}"
                                    @if (session('active_unit_role_id')==$assignment->id) selected @endif>
                                    {{ $assignment->role->name }} @ {{ $assignment->unit->nama_unit }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit"
                            class="btn btn-primary btn-sm d-flex align-items-center justify-content-start gap-2 rounded-3 shadow-sm px-3 py-1">
                            Pakai
                        </button>


                    </form>
                </div>
            </div>
        </div>

        {{-- Card kanan: Daftar Role & Unit --}}
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3">Roles & Units</h5>
                    <ul class="list-group list-group-flush small">
                        @forelse (auth()->user()->roleUnitAssignments as $assignment)
                        <li class="list-group-item border-0 d-flex align-items-center py-2 rounded-3 
                                       transition bg-transparent hover-bg-light">
                            <i class="bi bi-person-badge me-2 text-muted"></i>
                            <div>
                                <strong class="d-block text-dark">{{ $assignment->role->name }}</strong>
                                <span class="text-muted">{{ $assignment->unit->nama_unit }}</span>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted py-3">
                            Anda belum memiliki role di unit manapun.
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Include modal edit profil --}}
@include('profile.modal-edit')
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // =================================================================
    // 1️⃣ GANTI ROLE & UNIT AKTIF (AJAX)
    // =================================================================
    $(document).on('submit', 'form[action="{{ route('profile.switch-role') }}"]', function(e) {
        e.preventDefault();
        const form = $(this);
        const button = form.find('button[type="submit"]');
        const originalText = button.html();

        button.prop('disabled', true).html(
            `<span class="spinner-border spinner-border-sm me-1"></span> Mengubah...`
        );

        fetch(form.attr('action'), {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            body: new FormData(this)
        })
        .then(async response => {
            const data = await response.clone().json().catch(() => ({}));

            if (response.ok) {
                showGlobalToast(data.success || 'Role & unit berhasil diganti.', 'success');
                // Reload halaman agar role aktif berubah (atau bisa pakai partial reload)
                setTimeout(() => location.reload(), 1000);
                return;
            }

            if (response.status === 422 && data.errors) {
                showGlobalToast('Pilih role & unit yang valid.', 'warning');
                return;
            }

            showGlobalToast(data.message || 'Gagal mengubah role.', 'danger');
        })
        .catch(() => showGlobalToast('Tidak dapat terhubung ke server.', 'danger'))
        .finally(() => button.prop('disabled', false).html(originalText));
    });

    // =================================================================
    // 2️⃣ UPDATE PROFIL (EDIT MODAL)
    // =================================================================
    $(document).on('submit', '#formEditProfile', function(e) {
        e.preventDefault();
        const form = $(this);
        const button = form.find('button[type="submit"]');
        const originalText = button.html();

        button.prop('disabled', true).html(
            `<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...`
        );

        const modalEl = document.getElementById('editProfileModal');
        const modal = bootstrap.Modal.getInstance(modalEl);

        fetch(form.attr('action'), {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            body: new FormData(this)
        })
        .then(async response => {
            const data = await response.clone().json().catch(() => ({}));

            if (response.ok) {
                if (modal) modal.hide();
                showGlobalToast(data.success || 'Profil berhasil diperbarui.', 'success');
                // Reload agar nama/avatar terupdate
                setTimeout(() => location.reload(), 1000);
                return;
            }

            if (response.status === 422 && data.errors) {
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').text('');

                for (const [field, messages] of Object.entries(data.errors)) {
                    const input = form.find(`[name="${field}"]`);
                    input.addClass('is-invalid');
                    input.closest('.form-group').find('.invalid-feedback').text(messages[0]);
                }

                showGlobalToast('Periksa kembali data yang diinput.', 'warning');
                return;
            }

            showGlobalToast(data.message || 'Gagal memperbarui profil.', 'danger');
        })
        .catch(() => showGlobalToast('Tidak dapat terhubung ke server.', 'danger'))
        .finally(() => button.prop('disabled', false).html(originalText));
    });
});
</script>
@endpush
