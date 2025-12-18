@extends('layouts.app')

@section('page_title', 'Master Identifikasi Kebutuhan')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#" class="text-decoration-none text-secondary">Master Data</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    Identifikasi Kebutuhan
</li>
@endsection

@section('content')

{{-- TOAST NOTIFIKASI + ALERT VALIDASI --}}
@include('partials._toasts')
@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Terjadi kesalahan!</strong> Periksa kembali isian form Anda.
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

    {{-- Header + Aksi --}}
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kebutuhan
        </button>
        <div class="flex-grow-1" style="max-width:520px">
            <div class="input-group">
                <span class="input-group-text bg-light border-0">
                    <i class="bi bi-search text-secondary"></i>
                </span>
                <input id="globalSearch" type="text" class="form-control border-0 bg-light"
                    placeholder="Cari Kebutuhan" autocomplete="off">
            </div>
        </div>
    </div>

    {{-- Empty State --}}
    <div id="emptyState" class="text-center py-5 d-none">
        <div class="mb-2">
            <i class="bi bi-card-checklist" style="font-size:42px; opacity:.3;"></i>
        </div>
        <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada kebutuhan</h6>
        <p class="text-secondary mb-3">Silakan tambah kebutuhan baru untuk mulai mengelola data.</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kebutuhan
        </button>
    </div>

    {{-- Tabel --}}
    <div class="table-responsive" id="tableWrap">
        <table id="kebutuhanTable" class="table table-hover align-middle mb-0 px-2">
            <thead class="text-secondary small">
                <tr class="text-uppercase">
                    <th style="width:10%">No</th>
                    <th>Penjelasan</th>
                    <th style="width:15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Data di-load AJAX --}}
            </tbody>
        </table>
    </div>

</div>

{{-- MODALS --}}
@include('master_identifikasi_kebutuhan.modal-create')
@include('master_identifikasi_kebutuhan.modal-edit')
@include('master_identifikasi_kebutuhan.modal-delete')

@endsection

@push('styles')
<style>
    .dataTables_wrapper .dataTables_info {
        padding-top: 0 !important;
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

    #kebutuhanTable tbody tr:hover {
        background-color: #fafcff
    }

    .badge {
        font-weight: 600
    }

    .input-group .form-control::placeholder {
        color: #9aa3af
    }

    .dataTables_wrapper .dataTables_scroll {
        overflow: hidden !important
    }

    #kebutuhanTable {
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
        const dt = $('#kebutuhanTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('master_identifikasi_kebutuhan.index') }}",
            order: [
                [1, 'asc']
            ],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'penjelasan',
                    name: 'penjelasan'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                }
            ],
            language: {
                emptyTable: "Tidak ada data kebutuhan.",
                processing: '',
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(disaring dari _MAX_ data)",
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
                    return this.nodeType === 3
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
                    .removeClass('small')
                    .addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');

                const $p = $('div.dataTables_paginate'),
                    $all = $p.find('a'),
                    $nums = $all.not('.previous, .next');

                $p.addClass('d-flex align-items-center justify-content-end gap-1');

                $nums.addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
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

        // Search custom
        const searchInput = document.getElementById('globalSearch');
        if (searchInput) {
            let t;
            searchInput.addEventListener('input', e => {
                clearTimeout(t);
                t = setTimeout(() => dt.search(e.target.value).draw(), 250);
            });
        }

        // Empty state toggle
        dt.on('draw', function() {
            const hasData = dt.rows({
                filter: 'applied'
            }).data().length > 0;
            document.getElementById('emptyState').classList.toggle('d-none', hasData);
            document.getElementById('tableWrap').classList.toggle('d-none', !hasData);
        });

        // Edit modal dinamis
        $('#kebutuhanTable tbody').on('click', '.btn-edit', function() {
            const url = $(this).data('url');
            const updateUrl = $(this).data('edit-url');

            $.get(url, function(response) {
                const modal = $('#modalEdit');
                const form = $('#editForm');
                form.attr('action', updateUrl);
                modal.find('#editPenjelasan').val(response.kebutuhan.penjelasan);
                modal.modal('show');
            }).fail(function() {
                window.showGlobalToast('Gagal memuat data. Silakan coba lagi.', 'danger', 3500, 'Gagal!');
            });
        });

        // Isi action delete ke modal
        $('#confirmDeleteModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const actionUrl = button.data('url');
            const dataName = button.data('name');

            $(this).find('#deleteForm').attr('action', actionUrl);
            $(this).find('.delete-target').html(`kebutuhan <strong>"${dataName}"</strong>`);
        });

        // === submit delete via AJAX + toast ===
        $(document).on('submit', '#deleteForm', function(e) {
            e.preventDefault();
            const $form = $(this);
            const action = $form.attr('action');
            const $modal = $('#confirmDeleteModal');
            const $submitBtn = $form.find('button[type="submit"]');

            // === ⏳ Saat proses dimulai ===
            const originalBtnHtml = $submitBtn.html(); // simpan isi asli tombol
            $submitBtn.prop('disabled', true).html(`
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        Menghapus...
    `);

            $.ajax({
                url: action,
                method: 'POST',
                data: $form.serialize() + '&_method=DELETE',
                success: function(resp) {
                    $modal.modal('hide');
                    dt.ajax.reload(null, false);
                    window.showGlobalToast(resp?.success || 'Kebutuhan berhasil dihapus.', 'success', 3000, 'Berhasil!');
                },
                error: function(xhr) {
                    $modal.modal('hide');
                    let msg = 'Terjadi kesalahan saat menghapus data.';
                    if (xhr.responseJSON?.error) {
                        msg = xhr.responseJSON.error;
                    } else if (xhr.responseJSON?.message) {
                        msg = xhr.responseJSON.message;
                    }
                    window.showGlobalToast(msg, 'danger', 3500, 'Gagal!');
                    console.error('Delete kebutuhan error:', xhr.responseText);
                },
                complete: function() {
                    // === ✅ Setelah selesai, kembalikan tombol ke semula ===
                    $submitBtn.prop('disabled', false).html(originalBtnHtml);
                }
            });
        });

    })(); // IIFE

    // auto-show toast flash (biarkan tetap)
    document.addEventListener('DOMContentLoaded', function() {
        const toastElList = [].slice.call(document.querySelectorAll('.toast'));
        toastElList.map(function(toastEl) {
            const t = new bootstrap.Toast(toastEl, {
                delay: 3000
            });
            t.show();
        });
    });

    function ajaxSubmitFormKebutuhan($form, {
        methodOverride = null,
        successMsg = 'Berhasil disimpan.',
        loadingText = 'Menyimpan...'
    } = {}) {
        const action = $form.attr('action');
        const $submitBtn = $form.find('button[type="submit"]');

        // spinner tombol
        const oldHtml = $submitBtn.html();
        $submitBtn.prop('disabled', true).html(`
    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
    ${loadingText}
  `);

        // payload + method override bila perlu
        let payload = $form.serialize();
        if (methodOverride) payload += `&_method=${methodOverride}`;

        $.ajax({
            url: action,
            method: 'POST',
            data: payload,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(resp) {
                // tutup modal terdekat
                const $modal = $form.closest('.modal');
                if ($modal.length) {
                    const bs = bootstrap.Modal.getInstance($modal[0]) || new bootstrap.Modal($modal[0]);
                    bs.hide();
                }

                // reload DataTable (variabel ada di IIFE kamu: dt)
                if (window.jQuery && $.fn.DataTable) {
                    // cari instance dari tabel ini
                    const tbl = $('#kebutuhanTable').DataTable();
                    tbl.ajax.reload(null, false);
                }

                // toast sukses
                window.showGlobalToast?.(
                    resp?.message || resp?.success || successMsg,
                    'success',
                    3000,
                    'Berhasil!'
                );

                // reset form create biar bersih
                if ($modal.attr('id') === 'modalCreate') {
                    $form.trigger('reset');
                    $form.find('select').val(null).trigger('change');
                }
            },
            error: function(xhr) {
                let msg = 'Terjadi kesalahan. Periksa isian Anda.';
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                    msg = xhr.responseJSON.errors[firstKey]?.[0] || msg;
                } else if (xhr.responseJSON?.message) {
                    msg = xhr.responseJSON.message;
                }
                window.showGlobalToast?.(msg, 'danger', 3500, 'Gagal!');
                console.error('AJAX submit kebutuhan error:', xhr.responseText || xhr);
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html(oldHtml);
            }
        });
    }

    // =============================
    // 1) CREATE — Master Identifikasi Kebutuhan
    // =============================
    $(document).on('submit', '#modalCreate form', function(e) {
        e.preventDefault();
        ajaxSubmitFormKebutuhan($(this), {
            successMsg: 'Kebutuhan berhasil ditambahkan.',
            loadingText: 'Menyimpan...'
        });
    });

    // =============================
    // 2) EDIT — Master Identifikasi Kebutuhan
    // =============================
    $(document).on('submit', '#modalEdit #editForm', function(e) {
        e.preventDefault();
        ajaxSubmitFormKebutuhan($(this), {
            methodOverride: 'PUT',
            successMsg: 'Kebutuhan berhasil diperbarui.',
            loadingText: 'Menyimpan perubahan...'
        });
    });
</script>

{{-- jika create gagal, buka lagi modal create --}}
@if ($errors->any() && old('form_type') === 'create')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const el = document.getElementById('modalCreate');
        if (el) bootstrap.Modal.getOrCreateInstance(el).show();
    });
</script>
@endif
@endpush