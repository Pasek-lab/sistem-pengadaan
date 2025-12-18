@extends('layouts.app')
@php
use Illuminate\Support\Str;
@endphp


@section('page_title', 'Management Role')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#" class="text-decoration-none text-secondary">Administrator</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    Role
</li>
@endsection

@section('content')
<div class="container py-4 mt-1">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Role
        </button>
    </div>

    {{-- Grid daftar role --}}
    <div class="row g-3">
        @foreach ($roles as $role)
        <div class="col-md-4 col-lg-4">
            <div class="card shadow-sm h-100 border-0" style="min-height:300px;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold">{{ ucfirst($role->name) }}</h5>
                        <span class="badge bg-light text-primary rounded-pill">
                            <i class="bi bi-shield-lock"></i>
                        </span>
                    </div>

                    <p class="text-muted small mb-2">
                        Total users dengan role ini: {{ $role->users_count }}
                    </p>

                    @php


                    // Kelompokkan permission ke modul (prefix sebelum ".")
                    $grouped = [];
                    foreach ($role->permissions as $p) {
                    $name = $p->name;

                    // Hilangkan prefix "pengadaan." jika ada
                    if (Str::startsWith($name, 'pengadaan.')) {
                    $name = Str::after($name, 'pengadaan.');
                    }

                    // Pecah menjadi modul dan aksi
                    [$module, $action] = array_pad(explode('.', $name, 2), 2, null);
                    $module = $module ?: 'misc';
                    $action = $action ?: 'read';
                    $grouped[$module][] = $action;
                    }

                    // Normalisasi sinonim CRUD -> bentuk dasar
                    $normalize = function (string $a): string {
                    $a = strtolower($a);
                    return match (true) {
                    in_array($a, ['create','store'], true) => 'create',
                    in_array($a, ['read','view','index','show','list'], true) => 'read',
                    in_array($a, ['update','edit'], true) => 'update',
                    in_array($a, ['delete','destroy'], true) => 'delete',
                    default => $a,
                    };
                    };

                    // Label tampilan
                    $labelMap = [
                    'crud' => 'CRUD',
                    'create' => 'Create',
                    'read' => 'Read',
                    'update' => 'Update',
                    'delete' => 'Delete',
                    'import' => 'Import',
                    'export' => 'Export',
                    'sync' => 'Sync',
                    // tambahkan label lain bila ada aksi khusus
                    ];

                    // Urutan prioritas tampilan aksi di dalam satu modul
                    $order = ['crud','create','read','update','delete','import','export','sync'];

                    // Join natural: "A dan B" / "A, B, dan C"
                    $andJoin = function (array $items): string {
                    $n = count($items);
                    if ($n === 0) return '';
                    if ($n === 1) return $items[0];
                    if ($n === 2) return $items[0].' dan '.$items[1];
                    return implode(', ', array_slice($items, 0, -1)).' dan '.end($items);
                    };

                    $moduleLines = [];

                    foreach ($grouped as $module => $actionsRaw) {
                    // normalisasi + unik
                    $actions = array_values(array_unique(array_map($normalize, $actionsRaw)));

                    // cek kelengkapan CRUD
                    $hasCreate = in_array('create', $actions, true);
                    $hasRead = in_array('read', $actions, true);
                    $hasUpdate = in_array('update', $actions, true);
                    $hasDelete = in_array('delete', $actions, true);

                    $parts = [];

                    if ($hasCreate && $hasRead && $hasUpdate && $hasDelete) {
                    // mulai dengan "CRUD"
                    $parts[] = 'crud';
                    // buang aksi CRUD dari daftar, sisakan non-CRUD
                    $actions = array_values(array_diff($actions, ['create','read','update','delete']));
                    }

                    // Tambahkan aksi non-CRUD (atau semua aksi jika CRUD tidak lengkap)
                    $parts = array_merge($parts, $actions);

                    // Sort berdasarkan prioritas $order lalu alfabetis untuk sisanya
                    usort($parts, function($a, $b) use ($order) {
                    $ia = array_search($a, $order, true);
                    $ib = array_search($b, $order, true);
                    $ia = $ia === false ? 999 : $ia;
                    $ib = $ib === false ? 999 : $ib;
                    return $ia <=> $ib ?: strcmp($a, $b);
                        });

                        // Konversi ke label
                        $labels = array_map(fn($x) => $labelMap[$x] ?? Str::title($x), $parts);

                        $moduleTitle = Str::title(str_replace(['_', '-'], ' ', $module));

                        // Satu baris per modul
                        $moduleLines[] = $andJoin($labels).' '.$moduleTitle;
                        }
                        @endphp


                        @if (count($moduleLines))
                        <ul class="list-unstyled small mb-3">
                            @foreach ($moduleLines as $text)
                            <li class="mb-2"><i class="bi bi-check2-circle text-success"></i> {{ $text }}</li>
                            @endforeach
                        </ul>
                        @else
                        <p class="text-muted small mb-3">
                            <i class="bi bi-x-circle text-danger"></i> No permissions assigned.
                        </p>
                        @endif


                        {{-- Tombol aksi (selalu di bawah) --}}
                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('roles.show', $role->id) }}"
                                class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="bi bi-eye"></i> View
                            </a>

                            <button type="button"
                                class="btn btn-sm btn-outline-success flex-fill"
                                data-bs-toggle="modal"
                                data-bs-target="#editRoleModal{{ $role->id }}">
                                <i class="bi bi-pencil"></i> Edit
                            </button>

                            <button type="button"
                                class="btn btn-sm btn-outline-danger flex-fill"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteRoleModal{{ $role->id }}">
                                <i class="bi bi-trash"></i> Delete
                            </button>

                            {{-- include modal delete per role --}}
                            @include('roles.modal-delete', ['role' => $role])

                        </div>

                </div>
            </div>
        </div>


        {{-- Modal Edit --}}
        <!-- @include('roles.modal-edit', ['role' => $role]) -->
        @include('roles.modal-edit', ['role' => $role, 'permissions' => $permissions, 'rolePermissions' => $role->permissions->pluck('id')->toArray()])


        @endforeach
    </div>
</div>

{{-- Modal Create --}}
@include('roles.modal-create')

@endsection

@push('scripts')
<script>
    // ======== SETUP GLOBAL AJAX ========
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    });

    // ======== HELPER: VALIDASI BOOTSTRAP ========
    function applyValidationErrors($form, errors) {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').remove();
        if (!errors) return;

        for (const name in errors) {
            const $input = $form.find(`[name="${name}"]`);
            if ($input.length) {
                $input.addClass('is-invalid');
                $input.after(`<div class="invalid-feedback">${errors[name][0]}</div>`);
            }
        }
    }

    // ======== HELPER: TOAST GLOBAL ========
    function showToast(msg, type = 'success', title = 'Berhasil!') {
        if (window.showGlobalToast) {
            window.showGlobalToast(msg, type, 3000, title);
        } else {
            alert(msg);
        }
    }

    // ======== CREATE ROLE ========
    $(document).on('submit', '#createRoleModal', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $btn = $form.find('button[type="submit"]');
        const oldHtml = $btn.html();

        applyValidationErrors($form, null);
        $btn.prop('disabled', true)
            .html(`<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...`);

        $.ajax({
            url: $form.attr('action'),
            method: 'POST',
            data: $form.serialize(),
            success: function(resp) {
                $('#createRoleModal').modal('hide');
                showToast(resp?.success || 'Role berhasil dibuat.', 'success');
                setTimeout(() => window.location.reload(), 1000);
            },
            error: function(xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    applyValidationErrors($form, xhr.responseJSON.errors);
                } else {
                    const msg = xhr.responseJSON?.message || 'Gagal membuat role.';
                    showToast(msg, 'danger', 'Gagal!');
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(oldHtml);
            }
        });
    });

    // ======== EDIT ROLE ========
    $(document).on('submit', '.editRoleModal', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $btn = $form.find('button[type="submit"]');
        const oldHtml = $btn.html();

        applyValidationErrors($form, null);
        $btn.prop('disabled', true)
            .html(`<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...`);

        $.ajax({
            url: $form.attr('action'),
            method: 'POST', // spoof PUT
            data: $form.serialize() + '&_method=PUT',
            success: function(resp) {
                $form.closest('.modal').modal('hide');
                showToast(resp?.success || 'Role berhasil diperbarui.', 'success');
                setTimeout(() => window.location.reload(), 1000);
            },
            error: function(xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    applyValidationErrors($form, xhr.responseJSON.errors);
                } else {
                    const msg = xhr.responseJSON?.message || 'Gagal memperbarui role.';
                    showToast(msg, 'danger', 'Gagal!');
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(oldHtml);
            }
        });
    });

    // ======== DELETE ROLE ========
    $(document).on('submit', '.formDeleteRole', function(e) {
    e.preventDefault();
    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');
    const oldHtml = $btn.html();

    $btn.prop('disabled', true)
        .html(`<span class="spinner-border spinner-border-sm me-1"></span>Menghapus...`);

    $.ajax({
        url: $form.attr('action'),
        method: 'POST', // spoof DELETE
        data: $form.serialize() + '&_method=DELETE',
        success: function(resp) {
            $form.closest('.modal').modal('hide');
            showToast(resp?.success || 'Role berhasil dihapus.', 'success');
            setTimeout(() => window.location.reload(), 800);
        },
        error: function(xhr) {
            const msg = xhr.responseJSON?.message || 'Gagal menghapus role.';
            showToast(msg, 'danger', 'Gagal!');
        },
        complete: function() {
            $btn.prop('disabled', false).html(oldHtml);
        }
    });
});

</script>
@endpush
