@extends('layouts.app')
@section('page_title', 'Manajemen Kategori Marketplace')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none text-secondary">Marketplace</a>
    </li>
    <li class="breadcrumb-item active text-black" aria-current="page">
        Manajemen Kategori
    </li>
@endsection

@section('content')
    {{-- Notifikasi Toast Global --}}
    @include('partials._toasts')

    <div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

        {{-- Header: Tombol Tambah & Search --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateKategori">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
            </button>

            <div class="flex-grow-1" style="max-width:520px">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input id="globalSearchKategori" type="text" class="form-control border-0 bg-light"
                        placeholder="Cari Kategori (Nama, Slug...)" autocomplete="off">
                </div>
            </div>
        </div>

        {{-- Empty State (Tampil jika tabel kosong) --}}
        <div id="emptyStateKategori" class="text-center py-5 d-none">
            <div class="mb-2">
                <i class="bi bi-tags" style="font-size:42px; opacity:.3;"></i>
            </div>
            <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada kategori</h6>
            <p class="text-secondary mb-3">Silakan tambah kategori marketplace baru.</p>
        </div>

        {{-- Tabel DataTables --}}
        <div class="table-responsive" id="tableWrapKategori">
            <table id="kategoriTable" class="table table-hover align-middle mb-0 px-2" style="width:100%">
                <thead class="text-secondary text-uppercase">
                    <tr>
                        <th style="width:5%">No</th>
                        <th style="width:30%">Nama Kategori</th>
                        <th style="width:20%">Slug</th>
                        <th style="width:35%">Deskripsi</th>
                        <th style="width:10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Body diisi oleh DataTables --}}
                </tbody>
            </table>
        </div>
    </div>

    {{-- Include Modal --}}
    @include('marketplace-kategori._modal-create')
    @include('marketplace-kategori._modal-edit')
    @include('marketplace-kategori._modal-delete')

@endsection

@push('styles')
    <style>
        /* --- STYLE KONSISTEN UNTUK SEMUA HALAMAN INDEX --- */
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
            padding-top: .25rem;
        }

        table.dataTable>thead>tr>th {
            border-bottom: 0;
            background: #f8fafc;
        }

        table.dataTable.table-bordered>:not(caption)>*>* {
            border-color: #eef2f7;
        }

        #kategoriTable tbody tr:hover {
            background-color: #fafcff;
        }

        .input-group .form-control::placeholder {
            color: #9aa3af;
        }

        /* Custom Pagination Pills */
        div.dataTables_wrapper div.dataTables_paginate ul.pagination {
            justify-content: flex-end;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {

            // =================================================
            // 1. DEFINISI VARIABEL & HELPER (LOGIKA ASLI)
            // =================================================

            // Helper: Reset Error
            function clearValidationErrors(form) {
                $(form).find('.is-invalid').removeClass('is-invalid');
                $(form).find('.invalid-feedback').text('');
            }

            // Helper: Handle Error AJAX
            function handleAjaxError(xhr, form) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    clearValidationErrors(form);
                    $.each(errors, function(field, messages) {
                        const input = $(form).find(`[name="${field}"]`);
                        input.addClass('is-invalid');
                        input.next('.invalid-feedback').text(messages[0]);
                    });
                } else {
                    const msg = xhr.responseJSON?.message || 'Terjadi kesalahan sistem.';
                    if (typeof showGlobalToast === 'function') {
                        showGlobalToast(msg, 'danger');
                    } else {
                        alert(msg);
                    }
                }
            }

            // Helper: Populate Select
            function populateSelect(selector, data, placeholder) {
                const $el = $(selector);
                $el.empty().append(`<option value="">-- ${placeholder} --</option>`);
                if (Array.isArray(data) && data.length > 0) {
                    $el.prop('disabled', false);
                    data.forEach(item => {
                        $el.append(`<option value="${item.id}">${item.kode} - ${item.penjelasan}</option>`);
                    });
                } else {
                    $el.prop('disabled', true);
                }
            }

            // Data Master Aset (Dari Controller)
            const masterData = {
                lv2: {!! json_encode($masterAsetLv2 ?? []) !!},
                lv3: {!! json_encode($masterAsetLv3 ?? []) !!},
                lv4: {!! json_encode($masterAsetLv4 ?? []) !!},
                lv5: {!! json_encode($masterAsetLv5 ?? []) !!}
            };

            // ==========================================
            // 2. INISIALISASI DATATABLES (STYLE BARU)
            // ==========================================
            const table = $('#kategoriTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.marketplace-kategori.index') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1
                    },
                    {
                        data: 'nama',
                        name: 'nama',
                        render: (data) => `<span class="fw-semibold text-dark">${data}</span>`
                    },
                    {
                        data: 'slug',
                        name: 'slug',
                        render: (data) => `<span class="text-secondary fst-italic small">${data}</span>`
                    },
                    {
                        data: 'deskripsi',
                        name: 'deskripsi',
                        orderable: false,
                        render: (data) => data ? data : '<span class="text-muted">-</span>'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],
                order: [
                    [1, 'asc']
                ],
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                language: {
                    emptyTable: "Tidak ada data kategori.",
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
                // Custom DOM
                dom: "<'position-relative'rt><'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",

                // Magic Styling Callback
                drawCallback: function() {
                    const $wrap = $('#kategoriTable_wrapper');
                    const $lenWrap = $wrap.find('div.dataTables_length');
                    const $label = $lenWrap.find('label');
                    const $select = $lenWrap.find('select');

                    // Style Select
                    $label.contents().filter(function() {
                        return this.nodeType === 3;
                    }).remove();
                    $lenWrap.addClass('d-flex align-items-center m-0');
                    $label.addClass('mb-0 d-flex align-items-center gap-2');
                    $select.addClass(
                            'px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                        .css({
                            borderColor: '#e5e7eb'
                        }).removeClass('form-select');

                    // Style Info
                    $wrap.find('div.dataTables_info').removeClass('small').addClass(
                        'm-0 text-secondary small fw-semibold d-flex align-items-center');

                    // Style Pagination
                    const $p = $wrap.find('div.dataTables_paginate');
                    const $all = $p.find('a');
                    const $nums = $all.not('.previous, .next');
                    $p.addClass('d-flex align-items-center justify-content-end gap-1');
                    $nums.addClass(
                            'px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                        .removeClass('paginate_button');
                    $p.find('a.current').addClass(
                        'px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');
                    $p.find('.previous, .next').addClass(
                        'px-2 py-1 mx-1 rounded-circle bg-white text-body').css({
                        borderColor: '#e5e7eb'
                    });
                    $p.find('.previous').text('‹');
                    $p.find('.next').text('›');

                    // Empty State Toggle
                    const hasData = this.api().rows({
                        filter: 'applied'
                    }).data().length > 0;
                    document.getElementById('emptyStateKategori').classList.toggle('d-none', hasData);
                    document.getElementById('tableWrapKategori').classList.toggle('d-none', !hasData);
                }
            });

            // 3. PENCARIAN DENGAN DEBOUNCE
            const searchInput = document.getElementById('globalSearchKategori');
            if (searchInput) {
                let t;
                searchInput.addEventListener('input', e => {
                    clearTimeout(t);
                    t = setTimeout(() => table.search(e.target.value).draw(), 250);
                });
            }

            // ==========================================
            // 4. LOGIC DROPDOWN BERJENJANG (CREATE)
            // ==========================================
            $('#create_lv1').change(function() {
                const id1 = $(this).val();
                const filtered = masterData.lv2.filter(item => item.master_aset_lv1_id == id1);
                populateSelect('#create_lv2', filtered, 'Pilih Level 2');
                $('#create_lv3, #create_lv4, #create_lv5').empty().prop('disabled', true);
            });
            $('#create_lv2').change(function() {
                const id2 = $(this).val();
                const filtered = masterData.lv3.filter(item => item.master_aset_lv2_id == id2);
                populateSelect('#create_lv3', filtered, 'Pilih Level 3');
                $('#create_lv4, #create_lv5').empty().prop('disabled', true);
            });
            $('#create_lv3').change(function() {
                const id3 = $(this).val();
                const filtered = masterData.lv4.filter(item => item.master_aset_lv3_id == id3);
                populateSelect('#create_lv4', filtered, 'Pilih Level 4');
                $('#create_lv5').empty().prop('disabled', true);
            });
            $('#create_lv4').change(function() {
                const id4 = $(this).val();
                const filtered = masterData.lv5.filter(item => item.master_aset_lv4_id == id4);
                populateSelect('#create_lv5', filtered, 'Pilih Level 5');
            });

            // ==========================================
            // 5. LOGIC DROPDOWN BERJENJANG (EDIT)
            // ==========================================
            $('#edit_lv1').change(function() {
                const id1 = $(this).val();
                const filtered = masterData.lv2.filter(item => item.master_aset_lv1_id == id1);
                populateSelect('#edit_lv2', filtered, 'Pilih Level 2');
                $('#edit_lv3, #edit_lv4, #edit_lv5').empty().prop('disabled', true);
            });
            $('#edit_lv2').change(function() {
                const id2 = $(this).val();
                const filtered = masterData.lv3.filter(item => item.master_aset_lv2_id == id2);
                populateSelect('#edit_lv3', filtered, 'Pilih Level 3');
                $('#edit_lv4, #edit_lv5').empty().prop('disabled', true);
            });
            $('#edit_lv3').change(function() {
                const id3 = $(this).val();
                const filtered = masterData.lv4.filter(item => item.master_aset_lv3_id == id3);
                populateSelect('#edit_lv4', filtered, 'Pilih Level 4');
                $('#edit_lv5').empty().prop('disabled', true);
            });
            $('#edit_lv4').change(function() {
                const id4 = $(this).val();
                const filtered = masterData.lv5.filter(item => item.master_aset_lv4_id == id4);
                populateSelect('#edit_lv5', filtered, 'Pilih Level 5');
            });

            // ==========================================
            // 6. CRUD HANDLERS (Create, Edit, Delete)
            // ==========================================

            // SUBMIT CREATE
            $('#formCreateKategori').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                const formData = new FormData(form);
                const btn = $(form).find('button[type="submit"]');
                btn.prop('disabled', true).text('Menyimpan...');

                $.ajax({
                    url: $(form).attr('action'),
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (typeof showGlobalToast === 'function') showGlobalToast(res.success,
                            'success');
                        $('#modalCreateKategori').modal('hide');
                        table.ajax.reload();
                        $(form)[0].reset();
                        $('#create_lv2, #create_lv3, #create_lv4, #create_lv5').empty().prop(
                            'disabled', true);
                    },
                    error: function(xhr) {
                        handleAjaxError(xhr, form);
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Simpan');
                    }
                });
            });

            // OPEN MODAL EDIT
            $('#kategoriTable').on('click', '.btn-edit-kategori', function() {
                const id = $(this).data('id');
                const url = `{{ url('admin/marketplace-kategori') }}/${id}/edit`;
                clearValidationErrors('#formEditKategori');

                $.get(url, function(res) {
                    const data = res.kategori;
                    const form = $('#formEditKategori');

                    form.find('#edit_nama').val(data.nama);
                    form.find('#edit_deskripsi').val(data.deskripsi);

                    // Reset dropdown
                    form.find('select').not('#edit_lv1').empty().prop('disabled', true).append(
                        '<option value="">-- Pilih Level --</option>');

                    // Trigger cascading Logic
                    form.find('#edit_lv1').val(data.master_aset_lv1_id).trigger('change');
                    if (data.master_aset_lv2_id) form.find('#edit_lv2').val(data.master_aset_lv2_id)
                        .trigger('change');
                    if (data.master_aset_lv3_id) form.find('#edit_lv3').val(data.master_aset_lv3_id)
                        .trigger('change');
                    if (data.master_aset_lv4_id) form.find('#edit_lv4').val(data.master_aset_lv4_id)
                        .trigger('change');
                    if (data.master_aset_lv5_id) form.find('#edit_lv5').val(data
                        .master_aset_lv5_id);

                    const updateUrl = `{{ url('admin/marketplace-kategori') }}/${data.id}`;
                    form.attr('action', updateUrl);
                    $('#modalEditKategori').appendTo("body").modal('show');
                }).fail(() => {
                    alert('Gagal memuat data kategori.');
                });
            });

            // SUBMIT EDIT
            $('#formEditKategori').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                const formData = new FormData(form);
                formData.append('_method', 'PUT'); // Penting untuk Update Laravel
                const btn = $(form).find('button[type="submit"]');
                btn.prop('disabled', true).text('Menyimpan...');

                $.ajax({
                    url: $(form).attr('action'),
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (typeof showGlobalToast === 'function') showGlobalToast(res.success,
                            'success');
                        $('#modalEditKategori').modal('hide');
                        table.ajax.reload();
                    },
                    error: function(xhr) {
                        handleAjaxError(xhr, form);
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Simpan Perubahan');
                    }
                });
            });

            // DELETE
            $('#kategoriTable').on('click', '[data-bs-target="#modalDeleteKategori"]', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const nama = $(this).data('nama');
                $('#modalDeleteKategori .delete-target-nama').text(nama);
                const deleteUrl = `{{ url('admin/marketplace-kategori') }}/${id}`;
                $('#formDeleteKategori').attr('action', deleteUrl);
                $('#modalDeleteKategori').appendTo("body").modal('show');
            });

            $('#formDeleteKategori').on('submit', function(e) {
                e.preventDefault();
                const btn = $(this).find('button[type="submit"]');
                btn.prop('disabled', true).text('Menghapus...');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {
                        if (typeof showGlobalToast === 'function') showGlobalToast(res.success,
                            'success');
                        $('#modalDeleteKategori').modal('hide');
                        table.ajax.reload();
                    },
                    error: function(xhr) {
                        alert('Gagal menghapus kategori.');
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Hapus');
                    }
                });
            });
        });
    </script>
@endpush
