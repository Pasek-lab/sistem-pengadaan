@extends('layouts.app')
@section('page_title', 'Manajemen Produk')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none text-secondary">Marketplace</a>
    </li>
    <li class="breadcrumb-item active text-black" aria-current="page">
        Produk Vendor
    </li>
@endsection

@section('content')
    {{-- Komponen notifikasi global (toast) --}}
    @include('partials._toasts')

    <div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

        {{-- Header + Aksi --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateProduk">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
            </button>
            <div class="flex-grow-1" style="max-width:520px">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input id="globalSearchProduk" type="text" class="form-control border-0 bg-light"
                        placeholder="Cari Produk (Nama, Merk, Tipe...)" autocomplete="off">
                </div>
            </div>
        </div>

        {{-- Empty State (Tampil jika tabel kosong) --}}
        <div id="emptyStateProduk" class="text-center py-5 d-none">
            <div class="mb-2">
                <i class="bi bi-box-seam" style="font-size:42px; opacity:.3;"></i>
            </div>
            <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada data produk</h6>
            <p class="text-secondary mb-3">Silakan tambah produk baru Anda.</p>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive" id="tableWrapProduk">
            <table id="produkTable" class="table table-hover align-middle mb-0 px-2" style="width:100%">
                <thead class="text-secondary text-uppercase">
                    <tr>
                        <th style="width:5%">No</th>
                        {{-- TAMBAHAN HEADER KHUSUS ADMIN --}}
                        @if ($isAdmin)
                            <th style="width:15%">Vendor</th>
                        @endif
                        <th style="width:20%">Nama Produk</th>
                        <th style="width:15%">Merk / Tipe</th>
                        <th style="width:15%">Kategori</th>
                        <th style="width:10%" class="text-center">Stok</th>
                        <th style="width:15%" class="text-end">Harga</th>
                        <th style="width:10%" class="text-center">Gambar</th>
                        <th style="width:10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Diisi oleh DataTables --}}
                </tbody>
            </table>
        </div>
    </div>

    {{-- Include Modal --}}
    @include('portal-vendor.produk._modal-create')
    @include('portal-vendor.produk._modal-edit')
    @include('portal-vendor.produk._modal-delete')
@endsection

@push('styles')
    <style>
        /* STYLE YANG SAMA PERSIS DENGAN HALAMAN VENDOR */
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

        #produkTable tbody tr:hover {
            background-color: #fafcff;
        }

        .badge {
            font-weight: 600;
        }

        .input-group .form-control::placeholder {
            color: #9aa3af;
        }

        .dataTables_wrapper .dataTables_scroll {
            overflow: hidden !important;
        }

        #produkTable {
            width: 100% !important;
            table-layout: auto;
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
        $(document).ready(function() {

            // =================================================================
            // 1. INISIALISASI DATATABLE (Style disamakan dengan Vendor)
            // =================================================================
            const table = $('#produkTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('portal-vendor.produk.index') }}',
                columns: [{
                        data: 'DT_RowIndex', // Menggunakan DT_RowIndex bawaan server-side atau render manual
                        name: 'id',
                        render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1,
                        className: 'text-center'
                    },
                    // --- TAMBAHAN KHUSUS ADMIN ---
                    @if ($isAdmin)
                        {
                            data: 'vendor_nama',
                            name: 'vendor.nama', // filter column name
                            title: 'Vendor', // Judul Header
                            render: (data) => `<span class="badge bg-info text-dark">${data}</span>`
                        },
                    @endif
                    // -----------------------------
                    {
                        data: 'nama',
                        name: 'nama',
                        render: (data) => `<span class="fw-semibold text-dark">${data}</span>`
                    },
                    {
                        data: 'merk_tipe',
                        name: 'merk_tipe'
                    },
                    {
                        data: 'kategori_nama',
                        name: 'kategori_nama'
                    },
                    {
                        data: 'stok_info',
                        name: 'stok',
                        className: 'text-center'
                    },
                    {
                        data: 'harga_formatted',
                        name: 'harga_formatted',
                        className: 'text-end fw-bold'
                    },
                    {
                        data: 'gambar_url',
                        name: 'gambar_url',
                        render: function(data) {
                            // Style gambar disesuaikan sedikit agar lebih rapi
                            return `<img src="${data}" class="rounded border border-secondary-subtle shadow-sm" 
                                    style="width:40px; height:40px; object-fit:cover;">`;
                        },
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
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
                    [0, 'desc']
                ],
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                language: {
                    emptyTable: "Tidak ada data produk.",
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
                // Custom DOM layout seperti Vendor
                dom: "<'position-relative'rt><'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",

                // Custom Styling Callback (Logika 'Magic' untuk tampilan Pagination Bulat)
                drawCallback: function() {
                    const $wrap = $('#produkTable_wrapper');
                    const $lenWrap = $wrap.find('div.dataTables_length');
                    const $label = $lenWrap.find('label');
                    const $select = $lenWrap.find('select');

                    // Style Length Menu
                    $label.contents().filter(function() {
                        return this.nodeType === 3;
                    }).remove();
                    $lenWrap.addClass('d-flex align-items-center m-0');
                    $label.addClass('mb-0 d-flex align-items-center gap-2');
                    $select.addClass(
                            'px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                        .css({
                            borderColor: '#e5e7eb'
                        })
                        .removeClass('form-select');

                    // Style Info
                    const $info = $wrap.find('div.dataTables_info');
                    $info.removeClass('small').addClass(
                        'm-0 text-secondary small fw-semibold d-flex align-items-center');

                    // Style Pagination
                    const $p = $wrap.find('div.dataTables_paginate');
                    const $all = $p.find('a');
                    const $nums = $all.not('.previous, .next');
                    $p.addClass('d-flex align-items-center justify-content-end gap-1');
                    $nums.addClass(
                            'px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                        .removeClass('paginate_button');
                    $p.find('a.current')
                        .addClass(
                            'px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');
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

                    // Logic Empty State Toggle
                    const hasData = this.api().rows({
                        filter: 'applied'
                    }).data().length > 0;
                    document.getElementById('emptyStateProduk').classList.toggle('d-none', hasData);
                    document.getElementById('tableWrapProduk').classList.toggle('d-none', !hasData);
                }
            });

            // =================================================================
            // 2. SEARCH DENGAN DEBOUNCE (Agar tidak berat)
            // =================================================================
            const searchInput = document.getElementById('globalSearchProduk');
            if (searchInput) {
                let t;
                searchInput.addEventListener('input', e => {
                    clearTimeout(t);
                    t = setTimeout(() => table.search(e.target.value).draw(), 250);
                });
            }

            // =================================================================
            // 3. LOGIKA CRUD (MODAL & AJAX) - Tetap menggunakan logika Produk
            // =================================================================

            // A. Create
            $('#formCreateProduk').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this); // Pakai FormData karena ada upload gambar
                const btn = $(this).find('button[type="submit"]');
                btn.prop('disabled', true).text('Menyimpan...');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        // Gunakan showGlobalToast jika ada, fallback ke alert
                        if (typeof showGlobalToast === 'function') {
                            showGlobalToast(res.success, 'success');
                        } else {
                            alert(res.success);
                        }
                        $('#modalCreateProduk').modal('hide');
                        table.ajax.reload();
                        $('#formCreateProduk')[0].reset();
                    },
                    error: function(xhr) {
                        let msg = 'Terjadi kesalahan.';
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            msg = Object.values(errors)[0][0]; // Ambil error pertama
                        }
                        if (typeof showGlobalToast === 'function') {
                            showGlobalToast(msg, 'danger');
                        } else {
                            alert(msg);
                        }
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Simpan');
                    }
                });
            });

            // B. Edit (Load Data) - MENGGUNAKAN EVENT show.bs.modal
            $('#modalEditProduk').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget); // Ambil tombol yang memicu modal
                const id = button.data('id'); // Ambil data-id dari tombol tersebut

                // Opsional: Reset form sebelum diisi
                $('#formEditProduk')[0].reset();
                $('#edit_gambar_preview_wrap').hide();

                // Pastikan ID ada sebelum memanggil AJAX
                if (!id) {
                    console.error('ID Produk tidak ditemukan.');
                    return;
                }

                // Panggil AJAX
                $.get(`/portal-vendor/produk/${id}/edit`, function(res) {
                    const produk = res.produk;

                    // =========================================================
                    // 1. LOGIKA KHUSUS ADMIN (Handle Dropdown Vendor)
                    // =========================================================
                    if (res.isAdmin) {
                        // Tampilkan wrapper input vendor
                        $('#edit_vendor_wrap').removeClass('d-none');

                        const vendorSelect = $('#edit_vendor_id');
                        vendorSelect.empty();
                        vendorSelect.append('<option value="">-- Pilih Pemilik Vendor --</option>');

                        // Loop data vendors dari controller
                        $.each(res.vendors, function(index, v) {
                            vendorSelect.append(
                                `<option value="${v.id}">${v.nama}</option>`);
                        });

                        // Set nilai vendor saat ini
                        vendorSelect.val(produk.vendor_id);
                    } else {
                        // Jika bukan admin, pastikan hidden
                        $('#edit_vendor_wrap').addClass('d-none');
                    }

                    const kategoriSelect = $('#edit_kategori_id');

                    kategoriSelect.empty();
                    kategoriSelect.append('<option value="">-- Pilih Kategori --</option>');
                    $.each(res.kategoris, function(k_id, nama) {
                        kategoriSelect.append(`<option value="${k_id}">${nama}</option>`);
                    });

                    // Populate Form
                    $('#edit_produk_id').val(produk.id);
                    $('#edit_nama').val(produk.nama);
                    $('#edit_merk').val(produk.merk);
                    $('#edit_tipe').val(produk.tipe);
                    $('#edit_stok').val(produk.stok);
                    $('#edit_satuan').val(produk.satuan);
                    $('#edit_kategori_id').val(produk.marketplace_kategori_id);
                    $('#edit_harga').val(produk.harga);
                    $('#edit_deskripsi').val(produk.deskripsi ?? '');

                    // Preview Gambar
                    if (produk.gambar_url) {
                        $('#edit_gambar_preview').attr('src', produk.gambar_url);
                        $('#edit_gambar_preview_wrap').show();
                    } else {
                        $('#edit_gambar_preview_wrap').hide();
                    }

                    $('#formEditProduk').attr('action', `/portal-vendor/produk/${produk.id}`);

                }).fail(() => {
                    alert('Gagal memuat data produk.');
                });
            });

            // C. Update (Submit Edit)
            $('#formEditProduk').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const url = $(this).attr('action');
                const btn = $(this).find('button[type="submit"]');
                btn.prop('disabled', true).text('Mengupdate...');

                $.ajax({
                    url: url,
                    method: 'POST', // Gunakan POST dengan _method: PUT/PATCH jika perlu, atau POST biasa sesuai route
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (typeof showGlobalToast === 'function') {
                            showGlobalToast(res.success, 'success');
                        } else {
                            alert(res.success);
                        }
                        $('#modalEditProduk').modal('hide');
                        table.ajax.reload();
                    },
                    error: function(xhr) {
                        let msg = 'Terjadi kesalahan.';
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            msg = Object.values(errors)[0][0];
                        }
                        if (typeof showGlobalToast === 'function') {
                            showGlobalToast(msg, 'danger');
                        } else {
                            alert(msg);
                        }
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Simpan Perubahan');
                    }
                });
            });

            // D. Delete Logic
            $('#produkTable').on('click', '[data-bs-target="#modalDeleteProduk"]', function() {
                const id = $(this).data('id');
                const nama = $(this).data('nama');
                $('#delete_produk_id').val(id);
                $('.delete-produk-nama').text(nama);
                $('#formDeleteProduk').attr('action', `/portal-vendor/produk/${id}`);
            });

            $('#formDeleteProduk').on('submit', function(e) {
                e.preventDefault();
                const btn = $(this).find('button[type="submit"]');
                btn.prop('disabled', true).text('Menghapus...');

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {
                        if (typeof showGlobalToast === 'function') {
                            showGlobalToast(res.success, 'success');
                        } else {
                            alert(res.success);
                        }
                        $('#modalDeleteProduk').modal('hide');
                        table.ajax.reload();
                    },
                    error: function() {
                        alert('Gagal menghapus produk.');
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Hapus');
                    }
                });
            });
        });
    </script>
@endpush
