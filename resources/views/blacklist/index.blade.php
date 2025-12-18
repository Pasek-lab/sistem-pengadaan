@extends('layouts.app')
@section('page_title', 'Data Blacklist Vendor')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#" class="text-decoration-none text-secondary">Master Data</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    Daftar Blacklist
</li>
@endsection

@section('content')
    {{-- Notifikasi global (toast) --}}
    @include('partials._toasts')

    <div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

        {{-- Header + Aksi --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateBlacklist">
                <i class="bi bi-plus-circle me-1"></i> Tambah Blacklist
            </button>
            <div class="flex-grow-1" style="max-width:520px">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input id="globalSearch" type="text" class="form-control border-0 bg-light"
                           placeholder="Cari (Vendor, Keterangan, dll...)" autocomplete="off">
                </div>
            </div>
        </div>

        {{-- Empty State --}}
        <div id="emptyState" class="text-center py-5 d-none">
            <div class="mb-2">
                <i class="bi bi-x-octagon" style="font-size:42px; opacity:.3;"></i>
            </div>
            <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada data blacklist</h6>
            <p class="text-secondary mb-3">Tambahkan entri blacklist untuk mulai mengelola status vendor.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateBlacklist">
                <i class="bi bi-plus-circle me-1"></i> Tambah Blacklist
            </button>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive" id="tableWrap">
            <table id="blacklistTable" class="table table-hover align-middle mb-0 px-2" style="width:100%">
                <thead class="text-secondary small">
                    <tr class="text-uppercase">
                        <th style="width:4%">No</th>
                        <th style="width:24%">Nama Vendor</th>
                        <th style="width:18%">Tgl Berlaku</th>
                        <th style="width:12%">Durasi</th>
                        <th style="width:12%">Status</th>
                        <th style="width:20%">Keterangan</th>
                        <th style="width:10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>

    {{-- MODALS --}}
    @include('blacklist.modal-create')
    @include('blacklist.modal-edit')
    @include('blacklist.modal-delete')
@endsection

@push('styles')
<style>
    /* samakan nuansa tabel & pagination dengan permission.index */
    .dataTables_wrapper .dataTables_info { padding-top: 0 !important; margin: 0 !important; }
    .dataTables_length label { margin-bottom: 0; display:flex; align-items:center; gap:.5rem; }
    .dataTables_wrapper .dataTables_paginate { padding-top: .25rem; }

    table.dataTable>thead>tr>th { border-bottom: 0; background:#f8fafc; }
    table.dataTable.table-bordered>:not(caption)>*>* { border-color:#eef2f7; }

    #blacklistTable tbody tr:hover { background-color:#fafcff; }
    .badge { font-weight:600; }
    .input-group .form-control::placeholder { color:#9aa3af; }

    /* anti scroll horizontal */
    .dataTables_wrapper .dataTables_scroll { overflow: hidden !important; }

    #blacklistTable { width:100% !important; table-layout:auto; }

    div.dataTables_processing { background:transparent !important; border:none !important; box-shadow:none !important; }
</style>
@endpush

@push('scripts')
<script>
(function() {
    // ========= CSRF =========
    $.ajaxSetup({
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    });

    // ========= TOAST GLOBAL =========
    window.showGlobalToast = function(message = 'Berhasil', variant = 'success') {
        let stack = document.getElementById('toastStack');
        if (!stack) {
            stack = document.createElement('div');
            stack.id = 'toastStack';
            stack.className = 'toast-container position-fixed top-0 end-0 p-3';
            document.body.appendChild(stack);
        }
        const id = 't' + Date.now();
        const color = ({
            success: 'bg-success text-white',
            danger: 'bg-danger text-white',
            warning: 'bg-warning text-dark',
            info: 'bg-info text-dark'
        })[variant] || 'bg-dark text-white';

        const el = document.createElement('div');
        el.className = 'toast align-items-center border-0 shadow-sm ' + color;
        el.id = id;
        el.role = 'alert';
        el.ariaLive = 'assertive';
        el.ariaAtomic = 'true';
        el.innerHTML = `
          <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        `;
        stack.appendChild(el);
        new bootstrap.Toast(el, { delay: 3000 }).show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    };

    // ========= DATATABLE =========
    const dt = $('#blacklistTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('master.blacklists.index') }}",
            type: "GET",
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        },
        order: [[2, 'desc']],
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'vendor_nama',  name: 'vendor.nama' },
            { data: 'tgl_berlaku',  name: 'tgl_berlaku' },
            { data: 'durasi_formatted', name: 'durasi_bulan' },
            { data: 'status_formatted', name: 'status' },
            { data: 'keterangan', name: 'keterangan' },
            { data: 'action', name: 'action', orderable:false, searchable:false, className:'text-center' }
        ],
        language: {
            emptyTable: "Tidak ada data blacklist.",
            processing: '',
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            infoFiltered: "(disaring dari _MAX_ data)",
            lengthMenu: "_MENU_",
            paginate: { first: "«", last: "»", next: "›", previous: "‹" }
        },
        dom: "<'position-relative'rt><'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",
        drawCallback: function () {
            const $lenWrap = $('div.dataTables_length');
            const $select = $lenWrap.find('select');
            const $label  = $lenWrap.find('label');

            $label.contents().filter(function(){ return this.nodeType === 3; }).remove();
            $lenWrap.addClass('d-flex align-items-center m-0');

            $select.addClass('px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                   .css({ borderColor:'#e5e7eb' })
                   .removeClass('form-select');

            $label.addClass('mb-0 d-flex align-items-center gap-2');

            $('div.dataTables_info')
                .removeClass('small')
                .addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');

            const $p = $('div.dataTables_paginate');
            const $all = $p.find('a');
            const $nums = $all.not('.previous, .next');

            $p.addClass('d-flex align-items-center justify-content-end gap-1');

            $nums.addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                 .removeClass('paginate_button');

            $p.find('a.current')
              .addClass('px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');

            $p.find('.previous').text('‹')
              .addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body')
              .css({ borderColor:'#e5e7eb' });
            $p.find('.next').text('›')
              .addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body')
              .css({ borderColor:'#e5e7eb' });
            $p.find('a.disabled').addClass('opacity-50');
        }
    });

    // Search (debounce)
    const searchInput = document.getElementById('globalSearch');
    if (searchInput) {
        let t;
        searchInput.addEventListener('input', e => {
            clearTimeout(t);
            t = setTimeout(() => dt.search(e.target.value).draw(), 250);
        });
    }

    // Empty-state toggle
    dt.on('draw', function () {
        const hasData = dt.rows({ filter:'applied' }).data().length > 0;
        document.getElementById('emptyState').classList.toggle('d-none', hasData);
        document.getElementById('tableWrap').classList.toggle('d-none', !hasData);
    });

    // ========= HELPERS FORM =========
    function clearErrors($form) {
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').remove();
    }
    function renderErrors($form, errors = {}) {
        clearErrors($form);
        Object.keys(errors).forEach((name) => {
            const msg = Array.isArray(errors[name]) ? errors[name][0] : errors[name];
            const $field = $form.find(`[name="${name}"]`);
            if ($field.length) {
                $field.addClass('is-invalid');
                const fb = document.createElement('div');
                fb.className = 'invalid-feedback';
                fb.textContent = msg;
                if ($field.next('.invalid-feedback').length === 0) {
                    $field.after(fb);
                }
            }
        });
    }
    function disableBtn($btn, labelHtml) {
        $btn.prop('disabled', true).html(labelHtml);
    }
    function enableBtn($btn, labelHtml) {
        $btn.prop('disabled', false).html(labelHtml);
    }

    // ========= CREATE (AJAX) =========
    const createModalEl = document.getElementById('modalCreateBlacklist');
    const createModal   = createModalEl ? new bootstrap.Modal(createModalEl) : null;
    const $formCreate   = $('#formCreateBlacklist');

    if ($formCreate.length) {
        $formCreate.on('submit', function(e) {
            e.preventDefault();
            const $btn = $formCreate.find('.btn-submit-create');
            disableBtn($btn, '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

            $.ajax({
                url: $formCreate.attr('action'),
                type: 'POST',
                data: $formCreate.serialize(),
                dataType: 'json',
                success: function(resp) {
                    if (createModal) createModal.hide();
                    clearErrors($formCreate);
                    $formCreate[0].reset();
                    dt.ajax.reload(null, false);
                    showGlobalToast(resp?.success || 'Data berhasil dibuat', 'success');
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        renderErrors($formCreate, xhr.responseJSON.errors);
                    } else {
                        const msg = xhr.responseJSON?.error || 'Terjadi kesalahan. Silakan coba lagi.';
                        showGlobalToast(msg, 'danger');
                    }
                },
                complete: function() {
                    enableBtn($btn, '<i class="bi bi-save me-1"></i> Simpan');
                }
            });
        });

        // Bersihkan error saat modal dibuka ulang
        createModalEl?.addEventListener('show.bs.modal', () => clearErrors($formCreate));
    }

    // ========= EDIT (LOAD & SUBMIT AJAX) =========
    const modalEdit = new bootstrap.Modal(document.getElementById('modalEditBlacklist'));
    const $formEdit = $('#formEditBlacklist');
    const $vendorSelectEdit = $('#edit_vendor_id');

    // buka modal + load data
    $(document).on('click', '.btn-edit', function () {
        const dataUrl   = $(this).data('url');
        const updateUrl = $(this).data('update-url');
        $formEdit.attr('action', updateUrl);
        clearErrors($formEdit);

        $vendorSelectEdit.empty().append($('<option>', { value:'', text:'-- Memuat Vendor... --', disabled:true }));

        fetch(dataUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => { if (!res.ok) throw new Error('Gagal mengambil data. Status: '+res.status); return res.json(); })
            .then(({ blacklist: bl, vendors }) => {
                $vendorSelectEdit.empty().append($('<option>', { value:'', text:'-- Pilih Vendor --', disabled:true }));
                $.each(vendors, (_, v) => $vendorSelectEdit.append($('<option>', { value: v.id, text: v.nama })));

                $vendorSelectEdit.val(bl.vendor_id);
                $('#edit_tgl_berlaku').val(bl.tgl_berlaku);
                $('#edit_durasi_bulan').val(bl.durasi_bulan);
                $('#edit_status').val(bl.status);
                $('#edit_keterangan').val(bl.keterangan);

                modalEdit.show();
            })
            .catch(err => {
                console.error(err);
                showGlobalToast('Gagal memuat data!', 'danger');
            });
    });

    // submit edit
    if ($formEdit.length) {
        $formEdit.on('submit', function(e) {
            e.preventDefault();
            const $btn = $formEdit.find('.btn-submit-edit');
            disableBtn($btn, '<span class="spinner-border spinner-border-sm me-1"></span> Memperbarui...');

            $.ajax({
                url: $formEdit.attr('action'),
                type: 'POST', // gunakan spoof _method=PUT dari form
                data: $formEdit.serialize(),
                dataType: 'json',
                success: function(resp) {
                    modalEdit.hide();
                    clearErrors($formEdit);
                    dt.ajax.reload(null, false);
                    showGlobalToast(resp?.success || 'Data berhasil diperbarui', 'success');
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        renderErrors($formEdit, xhr.responseJSON.errors);
                    } else {
                        const msg = xhr.responseJSON?.error || 'Terjadi kesalahan. Silakan coba lagi.';
                        showGlobalToast(msg, 'danger');
                    }
                },
                complete: function() {
                    enableBtn($btn, '<i class="bi bi-save me-1"></i> Simpan Perubahan');
                }
            });
        });
    }

    // ========= DELETE (AJAX) – tetap seperti versi Anda =========
    const deleteModalEl = document.getElementById('modalDeleteBlacklist');
    const deleteModal   = new bootstrap.Modal(deleteModalEl);
    const $formDelete   = $('#formDeleteBlacklist');

    deleteModalEl.addEventListener('show.bs.modal', function (event) {
        const button   = event.relatedTarget;
        const deleteUrl= button.getAttribute('data-url');
        const dataName = button.getAttribute('data-name');

        $formDelete.attr('action', deleteUrl);
        $(deleteModalEl).find('.delete-target').text(dataName);

        const submitButton = $formDelete.find('.btn-submit-delete');
        submitButton.prop('disabled', false).html('<i class="bi bi-trash me-1"></i> Hapus');
    });

    $formDelete.on('submit', function (e) {
        e.preventDefault();
        const actionUrl    = $(this).attr('action');
        const submitButton = $(this).find('.btn-submit-delete');

        disableBtn(submitButton, '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menghapus...');

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (resp) {
                deleteModal.hide();
                showGlobalToast(resp?.success || 'Data berhasil dihapus', 'success');
                dt.ajax.reload(null, false);
            },
            error: function (xhr) {
                let msg = xhr.responseJSON?.error || 'Terjadi kesalahan. Silakan coba lagi.';
                showGlobalToast(msg, 'danger');
                enableBtn(submitButton, '<i class="bi bi-trash me-1"></i> Hapus');
            }
        });
    });

    deleteModalEl.addEventListener('hidden.bs.modal', function () {
        const submitButton = $formDelete.find('.btn-submit-delete');
        enableBtn(submitButton, '<i class="bi bi-trash me-1"></i> Hapus');
    });

})(); // IIFE

// Auto-show toasts yang sudah ada di partials (jika ada)
document.addEventListener('DOMContentLoaded', function () {
    const toastElList = [].slice.call(document.querySelectorAll('.toast'));
    toastElList.map(function (toastEl) {
        const t = new bootstrap.Toast(toastEl, { delay: 3000 });
        t.show();
    });
});
</script>
@endpush
