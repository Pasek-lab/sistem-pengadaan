@extends('layouts.app')

@section('page_title', 'Permission')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#" class="text-decoration-none text-secondary">Administrator</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    Permission
</li>
@endsection

@section('content')
<div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

    {{-- Header + Aksi --}}
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Permission
        </button>
        <div class="flex-grow-1" style="max-width:520px">
            <div class="input-group">
                <span class="input-group-text bg-light border-0">
                    <i class="bi bi-search text-secondary"></i>
                </span>
                <input id="globalSearch" type="text" class="form-control border-0 bg-light"
                    placeholder="Cari Permissions" autocomplete="off">
            </div>
        </div>

    </div>

    {{-- Empty State --}}
    <div id="emptyState" class="text-center py-5 d-none">
        <div class="mb-2">
            <i class="bi bi-shield-lock" style="font-size:42px; opacity:.3;"></i>
        </div>
        <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada permission</h6>
        <p class="text-secondary mb-3">Silakan tambah permission baru untuk mulai mengatur akses.</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Permission
        </button>
    </div>

    {{-- Tabel --}}
    <div class="table-responsive" id="tableWrap">
        <table id="permissionsTable" class="table table-hover align-middle mb-0 px-2">
            <thead class="text-secondary small">
                <tr class="text-uppercase">
                    <th style="width:40%">Nama</th>
                    <th style="width:20%">Ditugaskan</th>
                    <th style="width:30%">Dibuat Tanggal</th>
                    <th style="width:10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</div>

{{-- Modal terpisah --}}
@include('permissions.modal-create')
@include('permissions.modal-edit')
@include('permissions.modal-delete')
@endsection

@push('styles')
<style>
    /* header tabel & border lembut */
    .dataTables_wrapper .dataTables_info {
        padding-top: 0 !important;
        /* dulu .75rem */
        margin: 0 !important;
    }

    .dataTables_length label {
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: .5rem;
    }


    .dataTables_wrapper .dataTables_paginate {
        padding-top: .25rem
    }

    table.dataTable>thead>tr>th {
        border-bottom: 0;
        background: #f8fafc
    }

    table.dataTable.table-bordered>:not(caption)>*>* {
        border-color: #eef2f7
    }

    #permissionsTable tbody tr:hover {
        background-color: #fafcff
    }

    .badge {
        font-weight: 600
    }

    .input-group .form-control::placeholder {
        color: #9aa3af
    }

    /* anti scroll horizontal */
    .dataTables_wrapper .dataTables_scroll {
        overflow: hidden !important
    }

    #permissionsTable {
        width: 100% !important;
        table-layout: auto
    }

    div.dataTables_processing {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        const dt = $('#permissionsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('permissions.index') }}",
                type: "GET",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            },
            order: [
                [2, 'desc']
            ],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            columns: [{
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'assigned_to',
                    name: 'assigned_to',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
            ],
            language: {
                emptyTable: "Tidak ada data permission.",
                processing: '',
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(filtered from _MAX_ records)",
                lengthMenu: "_MENU_",
                paginate: {
                    first: "«",
                    last: "»",
                    next: "›",
                    previous: "‹"
                }
            },
            dom: "<'position-relative'rt><'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",
            drawCallback: function() {
                const $lenWrap = $('div.dataTables_length');
                const $select = $lenWrap.find('select');
                const $label = $lenWrap.find('label');

                $label.contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                $lenWrap.addClass('d-flex align-items-center m-0');

                $select
                    .addClass('px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                    .css({
                        borderColor: '#e5e7eb'
                    })
                    .removeClass('form-select');

                $label.addClass('mb-0 d-flex align-items-center gap-2');

                $('div.dataTables_info')
                    .addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');

                const $p = $('div.dataTables_paginate'),
                    $all = $p.find('a'),
                    $nums = $all.not('.previous, .next');

                $p.addClass('d-flex align-items-center justify-content-end gap-1');
                $nums
                    .addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                    .removeClass('paginate_button');

                $p.find('a.current')
                    .addClass('px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');

                $p.find('.previous').text('‹')
                    .addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body')
                    .css({
                        borderColor: '#e5e7eb'
                    });

                $p.find('.next').text('›')
                    .addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body')
                    .css({
                        borderColor: '#e5e7eb'
                    });

                $p.find('a.disabled').addClass('opacity-50');
            }
        });

        // search
        const searchInput = document.getElementById('globalSearch');
        if (searchInput) {
            let t;
            searchInput.addEventListener('input', e => {
                clearTimeout(t);
                t = setTimeout(() => dt.search(e.target.value).draw(), 250);
            });
        }

        // empty state
        dt.on('draw', function() {
            const hasData = dt.rows({
                filter: 'applied'
            }).data().length > 0;
            document.getElementById('emptyState').classList.toggle('d-none', hasData);
            document.getElementById('tableWrap').classList.toggle('d-none', !hasData);
        });

        // === buka modal delete dan set action ===
        // asumsikan tombol delete di tabel punya class .btn-delete-permission
        $('#permissionsTable tbody').on('click', '.btn-delete-permission', function() {
            const action = $(this).data('action'); // route('permissions.destroy', id)
            const name = $(this).data('name') || 'permission';
            const $modal = $('#deletePermissionModal');
            $modal.find('form#deletePermissionForm').attr('action', action);
            $modal.find('.delete-target').text(name);
            $modal.modal('show');
        });

        // === submit delete via AJAX + toast ===
        $(document).on('submit', '#deletePermissionForm', function(e) {
            e.preventDefault();

            const $form = $(this);
            const action = $form.attr('action');
            const $modal = $('#deletePermissionModal');
            const $submitBtn = $form.find('button[type="submit"]');

            // === ⏳ Saat proses dimulai ===
            const originalBtnHtml = $submitBtn.html(); // simpan isi asli tombol
            $submitBtn.prop('disabled', true).html(`
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        Menghapus...
    `);

            // === 📨 AJAX request ===
            $.ajax({
                url: action,
                method: 'POST',
                data: $form.serialize() + '&_method=DELETE',
                success: function(resp) {
                    $modal.modal('hide');
                    dt.ajax.reload(null, false);
                    // pakai helper global dari partial
                    window.showGlobalToast(
                        resp?.success || 'Permission berhasil dihapus.',
                        'success',
                        3000,
                        'Berhasil!'
                    );
                },
                error: function(xhr) {
                    $modal.modal('hide');
                    let msg = 'Terjadi kesalahan saat menghapus permission.';
                    if (xhr.responseJSON?.error) {
                        msg = xhr.responseJSON.error;
                    } else if (xhr.responseJSON?.message) {
                        msg = xhr.responseJSON.message;
                    }
                    window.showGlobalToast(msg, 'danger', 3500, 'Gagal!');
                    console.error('Delete permission error:', xhr.responseText);
                },
                complete: function() {
                    // === ✅ Setelah selesai, kembalikan tombol ke semula ===
                    $submitBtn.prop('disabled', false).html(originalBtnHtml);
                }
            });
        });

        $(document)
            .off('submit.createPermission', '#createPermissionForm')
            .on('submit.createPermission', '#createPermissionForm', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                const $form = $(this);
                if ($form.data('submitting')) return false;
                $form.data('submitting', true);

                const action = $form.attr('action');
                const $modal = $('#createPermissionModal');
                const $btn = $form.find('button[type="submit"]');
                const oldHtml = $btn.html();

                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.invalid-feedback').remove();

                $btn.prop('disabled', true)
                    .html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

                $.ajax({
                    url: action,
                    type: 'POST',
                    data: $form.serialize(),
                    dataType: 'json',
                    success: function(resp) {
                        $modal.modal('hide');
                        $('#permissionsTable').DataTable().ajax.reload(null, false);
                        window.showGlobalToast(resp?.success || 'Permission berhasil ditambahkan.', 'success', 3000, 'Berhasil!');
                        $form[0].reset();
                    },
                    error: function(xhr) {
                        // NOTE: controller kamu kirim "messages", bukan "errors"
                        const v = xhr.responseJSON;

                        if (xhr.status === 422 && v?.messages) {
                            const errors = v.messages;
                            for (const name in errors) {
                                const $input = $form.find(`[name="${name}"]`);
                                if ($input.length) {
                                    $input.addClass('is-invalid');
                                    $input.after(`<div class="invalid-feedback">${errors[name][0]}</div>`);
                                }
                            }
                            return;
                        }

                        const msg = v?.error || v?.message || 'Gagal menambah permission.';
                        window.showGlobalToast(msg, 'danger', 3500, 'Gagal!');
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(oldHtml);
                        $form.data('submitting', false);
                    }
                });

                return false;
            });

        // === EDIT PERMISSION (via AJAX + TOAST) ===
        $(document).on('submit', '#editPermissionForm', function(e) {
            e.preventDefault();

            const $form = $(this);
            const action = $form.attr('action');
            const $modal = $('#editPermissionModal');
            const $btn = $form.find('button[type="submit"]');
            const oldHtml = $btn.html();

            // Reset validasi lama
            $form.find('.is-invalid').removeClass('is-invalid');
            $('#editPermissionError').hide().text('');

            // Disable tombol + tampilkan spinner
            $btn.prop('disabled', true).html(`
        <span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...
    `);

            $.ajax({
                url: action,
                method: 'POST', // spoof PUT
                data: $form.serialize() + '&_method=PUT',
                success: function(resp) {
                    // Tutup modal, reload DataTable, tampilkan toast
                    $modal.modal('hide');
                    $('#permissionsTable').DataTable().ajax.reload(null, false);
                    window.showGlobalToast(
                        resp?.success || 'Permission berhasil diperbarui.',
                        'success',
                        3000,
                        'Berhasil!'
                    );
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const errorMsg = xhr.responseJSON.errors.name?.[0] || 'Terjadi kesalahan validasi.';
                        $('#editPermissionName').addClass('is-invalid');
                        $('#editPermissionError').text(errorMsg).show();
                    } else {
                        const msg = xhr.responseJSON?.message || 'Gagal memperbarui permission.';
                        window.showGlobalToast(msg, 'danger', 3500, 'Gagal!');
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).html(oldHtml);
                }
            });
        });

    })();
</script>
@endpush