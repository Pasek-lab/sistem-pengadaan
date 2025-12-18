@extends('layouts.app')
@section('page_title', 'Master Data')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none text-secondary">Master Data</a>
    </li>
    <li class="breadcrumb-item active text-black" aria-current="page">
        Jenis Dokumen
    </li>
@endsection

@section('content')
    {{-- Toast Container (Untuk Notifikasi AJAX) --}}
    <!-- <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert"
            aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">
                    Berhasil!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    </div> -->

    {{-- Container Utama (Style baru ala Vendor) --}}
    <div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

        {{-- Header + Aksi --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
            {{-- Tombol Tambah --}}
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
                <i class="bi bi-plus-circle me-1"></i> Tambah Dokumen
            </button>

            {{-- Kolom Pencarian Custom --}}
            <div class="flex-grow-1" style="max-width:520px">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input id="globalSearchMaster" type="text" class="form-control border-0 bg-light"
                        placeholder="Cari Dokumen..." autocomplete="off">
                </div>
            </div>
        </div>

        {{-- Empty State (Tampil jika tabel kosong/tidak ada hasil search) --}}
        <div id="emptyStateMaster" class="text-center py-5 d-none">
            <div class="mb-2">
                <i class="bi bi-folder-x" style="font-size:42px; opacity:.3;"></i>
            </div>
            <h6 class="fw-semibold mb-1" style="color:#111827;">Data tidak ditemukan</h6>
            <p class="text-secondary mb-3">Silakan tambah jenis dokumen baru.</p>
        </div>

        {{-- Tabel Data --}}
        <div class="table-responsive" id="tableWrapMaster">
            <table id="tableMasterBerkas" class="table table-hover align-middle mb-0 px-2" style="width:100%">
                <thead class="text-secondary text-uppercase">
                    <tr>
                        <th style="width:5%">No</th>
                        <th style="width:50%">Nama Dokumen (Uraian)</th>
                        <th style="width:25%">Terakhir Update</th>
                        <th style="width:20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- INCLUDE MODALS --}}
    @include('master-berkas.modal_create')
    @include('master-berkas.modal_edit')
    @include('master-berkas.modal_delete')
@endsection

@push('styles')
    <style>
        /* --- STYLE KHUSUS DATATABLES (Sama dengan Vendor) --- */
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
            background: #f8fafc; /* Warna header tabel */
        }

        table.dataTable.table-bordered>:not(caption)>*>* {
            border-color: #eef2f7;
        }

        #tableMasterBerkas tbody tr:hover {
            background-color: #fafcff;
        }

        .input-group .form-control::placeholder {
            color: #9aa3af;
        }

        /* Hilangkan spinner default DataTables karena kita pakai custom loading kalau perlu */
        div.dataTables_processing {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // 1. SETUP DATATABLE
            var table = $('#tableMasterBerkas').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('master-berkas.index') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'uraian', name: 'uraian' },
                    { data: 'updated_at', name: 'updated_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                // Konfigurasi DOM & Language sama persis dengan Vendor
                order: [[1, 'asc']],
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                language: {
                    emptyTable: "Tidak ada data dokumen.",
                    processing: '',
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    infoFiltered: "(filtered from _MAX_ records)",
                    lengthMenu: "_MENU_",
                    paginate: { first: "«", last: "»", next: "›", previous: "‹" }
                },
                // Sembunyikan search bawaan & length menu bawaan, ganti layout
                dom: "<'position-relative'rt><'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",
                
                // Styling Callback (Agar pagination & dropdown length cantik)
                drawCallback: function() {
                    const $wrap = $('#tableMasterBerkas_wrapper');
                    const $lenWrap = $wrap.find('div.dataTables_length');
                    const $label = $lenWrap.find('label');
                    const $select = $lenWrap.find('select');

                    // Cleanup text node 'Show' & 'entries'
                    $label.contents().filter(function() { return this.nodeType === 3; }).remove();
                    
                    $lenWrap.addClass('d-flex align-items-center m-0');
                    $label.addClass('mb-0 d-flex align-items-center gap-2');
                    $select.addClass('px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                           .css({ borderColor: '#e5e7eb' })
                           .removeClass('form-select');
                           
                    const $info = $wrap.find('div.dataTables_info');
                    $info.removeClass('small').addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');
                    
                    const $p = $wrap.find('div.dataTables_paginate');
                    const $all = $p.find('a');
                    const $nums = $all.not('.previous, .next');
                    
                    $p.addClass('d-flex align-items-center justify-content-end gap-1');
                    $nums.addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                         .removeClass('paginate_button');
                    $p.find('a.current').addClass('px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');
                    $p.find('.previous').text('‹').addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body').css({ borderColor: '#e5e7eb' });
                    $p.find('.next').text('›').addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body').css({ borderColor: '#e5e7eb' });
                    $p.find('a.disabled').addClass('opacity-50');
                }
            });

            // 2. PENCARIAN GLOBAL CUSTOM
            const searchInput = document.getElementById('globalSearchMaster');
            if (searchInput) {
                let t;
                searchInput.addEventListener('input', e => {
                    clearTimeout(t);
                    t = setTimeout(() => table.search(e.target.value).draw(), 250);
                });
            }

            // 3. EMPTY STATE TOGGLE
            table.on('draw', function() {
                const hasData = table.rows({ filter: 'applied' }).data().length > 0;
                document.getElementById('emptyStateMaster').classList.toggle('d-none', hasData);
                document.getElementById('tableWrapMaster').classList.toggle('d-none', !hasData);
            });

            // --- FUNGSI AJAX CRUD (TETAP SAMA SEPERTI SEBELUMNYA) ---
            
            function resetForm(modalId) {
                $(modalId).find('form')[0].reset();
                $(modalId).find('.error-box').addClass('d-none').html('');
            }

            // CREATE DATA
            $('#formCreate').on('submit', function(e) {
                e.preventDefault();
                var btn = $('.btn-save');
                btn.prop('disabled', true).text('Menyimpan...');

                $.ajax({
                    url: "{{ route('master-berkas.store') }}",
                    method: "POST",
                    data: $(this).serialize(),
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        $('#modalCreate').modal('hide');
                        resetForm('#modalCreate');
                        table.ajax.reload();
                        showGlobalToast(res.success, 'success');
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON.messages;
                        var list = '<ul>' + Object.values(errors).map(e => `<li>${e[0]}</li>`).join('') + '</ul>';
                        $('#modalCreate .error-box').removeClass('d-none').html(list);
                    },
                    complete: function() { btn.prop('disabled', false).text('Simpan'); }
                });
            });

            // EDIT DATA (Trigger Modal)
            var editId = null;
            $(document).on('click', '.btn-edit', function() {
                editId = $(this).data('id');
                $('#edit_uraian').val($(this).data('uraian'));
                $('#modalEdit .error-box').addClass('d-none');
                $('#modalEdit').modal('show');
            });

            // UPDATE DATA (Submit)
            $('#formEdit').on('submit', function(e) {
                e.preventDefault();
                var btn = $('.btn-update');
                var url = "{{ route('master-berkas.update', ':id') }}".replace(':id', editId);
                
                btn.prop('disabled', true).text('Mengupdate...');

                $.ajax({
                    url: url,
                    method: "PUT",
                    data: $(this).serialize(),
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        $('#modalEdit').modal('hide');
                        table.ajax.reload();
                        showGlobalToast(res.success);
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON.messages;
                        var list = '<ul>' + Object.values(errors).map(e => `<li>${e[0]}</li>`).join('') + '</ul>';
                        $('#modalEdit .error-box').removeClass('d-none').html(list);
                    },
                    complete: function() { btn.prop('disabled', false).text('Update'); }
                });
            });

            // DELETE DATA (Trigger Modal)
            var deleteUrl = null;
            $(document).on('click', '.btn-delete', function() {
                deleteUrl = $(this).data('url');
                var name = $(this).data('name');
                $('#delete_name').text(name);
                $('#modalDelete').modal('show');
            });

            // CONFIRM DELETE
            $('.btn-confirm-delete').on('click', function() {
                var btn = $(this);
                btn.prop('disabled', true).text('Menghapus...');

                $.ajax({
                    url: deleteUrl,
                    method: "DELETE",
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        $('#modalDelete').modal('hide');
                        table.ajax.reload();
                        showGlobalToast(res.success, 'success');
                    },
                    error: function(xhr) {
                        $('#modalDelete').modal('hide');
                        showGlobalToast('Gagal menghapus data.', 'danger');
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Ya, Hapus');
                    }
                });
            });
        });
    </script>
@endpush