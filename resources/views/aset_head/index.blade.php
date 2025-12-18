@extends('layouts.app')
@section('page_title', 'Data Kebutuhan Aset')

{{-- Breadcrumb --}}
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none text-secondary">Pengadaan</a>
    </li>
    <li class="breadcrumb-item active text-black" aria-current="page">
        Daftar Kebutuhan
    </li>
@endsection

@section('content')
    {{-- Komponen notifikasi global (toast) --}}
    @include('partials._toasts')

    <div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

        {{-- Header + Aksi (konsisten dengan patokan) --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateAsetHead">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kebutuhan
            </button>
            <div class="flex-grow-1" style="max-width:520px">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input id="globalSearch" type="text" class="form-control border-0 bg-light"
                        placeholder="Cari Kebutuhan Aset..." autocomplete="off">
                </div>
            </div>
        </div>

        {{-- Empty State (konsisten) --}}
        <div id="emptyState" class="text-center py-5 d-none">
            <div class="mb-2">
                <i class="bi bi-box-seam" style="font-size:42px; opacity:.3;"></i>
            </div>
            <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada data kebutuhan</h6>
            <p class="text-secondary mb-3">Silakan tambah kebutuhan aset untuk mulai mengelola data.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateAsetHead">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kebutuhan
            </button>
        </div>

        {{-- Tabel (konsisten) --}}
        <div class="table-responsive" id="tableWrap">
            <table id="asetHeadTable" class="table table-hover align-middle mb-0 px-2" style="width:100%">
                <thead class="text-secondary small">
                    <tr class="text-uppercase">
                        <th class="text-center" style="width:6%">No</th>
                        <th style="width:18%">Nama Aset</th>
                        <th style="width:5%">Tahun</th>
                        <th style="width:5%">Jumlah</th>
                        <th style="width:14%">Unit</th>
                        <th style="width:16%">Keterangan</th>
                        <th style="width:10%">Status</th>
                        <th style="width:20%">Catatan Verifikator</th>
                        <th style="width:10%">Sumber</th>
                        <th class="text-center" style="width:8%">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- Icon responsive (+/−) --}}
    <style>
        table.dataTable.dtr-inline.collapsed>tbody>tr>td.dtr-control::before {
            content: '+';
            background-color: #0d6efd;
            font-weight: 700;
            color: white;
            border: none;
            border-radius: 50%;
            line-height: 1.4;
            box-shadow: none;
        }

        table.dataTable.dtr-inline.collapsed>tbody>tr.parent>td.dtr-control::before {
            content: '−';
            background-color: #dc3545;
        }
    </style>

    {{-- Modal partials --}}
    @include('aset_head.partials.modal-create-head')
    @include('aset_head.partials.modal-edit-head')
    @include('aset_head.partials.modal-verifikasi-head')
    @include('aset_head.partials.modal-delete-head')
    @include('aset_head.partials.modal-cancel-verifikasi')
    @include('aset_head.partials.modal-realisasi-head')
    @include('aset_head.partials.modal-putihkan-head')

@endsection

@push('styles')
    <style>
        /* Konsistensi header & border */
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

        #asetHeadTable tbody tr:hover {
            background-color: #fafcff;
        }

        .badge {
            font-weight: 600;
        }

        .input-group .form-control::placeholder {
            color: #9aa3af;
        }

        /* anti scroll horizontal */
        .dataTables_wrapper .dataTables_scroll {
            overflow: hidden !important;
        }

        #asetHeadTable {
            width: 100% !important;
            table-layout: auto;
        }

        /* Processing overlay transparan—biar konsisten */
        div.dataTables_processing {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        const IS_VERIFIKATOR = {{ $isVerifikator ? 'true' : 'false' }};
        (function() {
            // ================================================
            // === SOLUSI 1: Ambil CSRF Token ke JavaScript ===
            // ================================================
            // Kita simpan token di sini agar bisa dipakai di dalam string form
            const csrfToken = "{{ csrf_token() }}";

            // Inisialisasi DataTable (gaya & DOM disamakan)
            const dt = $('#asetHeadTable').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('aset-head.index') }}",
                order: [
                    [2, 'desc']
                ],
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'nama_aset',
                        name: 'nama_aset'
                    }, // <== Biarkan seperti ini (akan jadi teks biasa)
                    {
                        data: 'tahun_aset',
                        name: 'tahun_aset'
                    },
                    {
                        data: 'jumlah',
                        name: 'jumlah'
                    },
                    {
                        data: 'master_unit.nama_unit',
                        name: 'masterUnit.nama_unit',
                        defaultContent: '-'
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    }, // (indeks 6)
                    {
                        data: 'catatan_verifikator_pengadaan',
                        name: 'catatan_verifikator_pengadaan'
                    },
                    {
                        data: 'sumber_aset',
                        name: 'sumber_aset'
                    },
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }, // (indeks 9)
                ],

                // ================================================
                // === SOLUSI 2: Perbaiki 'columnDefs' ===
                // ================================================
                columnDefs: [
                    // --- (Blok 'targets: 1' untuk Nama Aset DIHAPUS) ---
                    // Ini membuat 'Nama Aset' kembali jadi teks biasa
                    {
                        // Target: Kolom 'Status' (indeks 6)
                        targets: 6,
                        render: function(data, type, row) {

                            let statusVal = parseInt(data);

                            switch (statusVal) {
                                case 1:
                                    return '<span class="badge bg-primary">Kebutuhan</span>';
                                case 2:
                                    return '<span class="badge bg-warning text-dark">Revisi</span>';
                                case 3:
                                    return '<span class="badge bg-success">Disetujui</span>';
                                case 4:
                                    return '<span class="badge bg-info">Pengadaan</span>';
                                case 5:
                                    return '<span class="badge bg-success">Realisasi</span>';
                                case 6:
                                    return '<span class="badge bg-secondary">Diputihkan</span>';
                                default:
                                    return `<span class="badge bg-dark">Unknown (${statusVal})</span>`;
                            }
                        }
                    },
                    {
                        // Target: Kolom 'Aksi' (indeks 9)
                        targets: 9,
                        render: function(data, type, row) {
                            // Siapkan URL
                            let showUrl = "{{ route('aset-head.show', ':id') }}".replace(':id', row.id);
                            let cancelUrl =
                                "{{ route('aset-head.cancel-verifikasi', ['asetHead' => ':id']) }}"
                                .replace(':id', row.id);
                            // ==== URL BARU UNTUK AKSI BARU ====
                            // (Anda harus membuat route ini di web.php)
                            let realisasiUrl = `{{ url('aset-head') }}/${row.id}/realisasikan`;
                            let putihkanUrl = `{{ url('aset-head') }}/${row.id}/putihkan`;

                            let actions = [];
                            let status = parseInt(row.status);
                            let rowJson = JSON.stringify(row);
                            let escapedJson = rowJson.replace(/'/g, '&#39;');

                            // Tombol Detail (selalu ada)
                            actions.push(`<li>
                                <a href="${showUrl}" class="dropdown-item" title="Lihat Detail">
                                    <i class="bi bi-eye me-2"></i>Lihat Detail
                                        </a>
                                    </li>`);

                            actions.push('<li><hr class="dropdown-divider"></li>');

                            // --- LOGIKA KONDISI BARU ---

                            switch (status) {
                                // 1. Status Kebutuhan (1) atau Revisi (2)
                                case 1:
                                case 2:
                                    if (IS_VERIFIKATOR) {
                                        // Tombol Verifikasi (Hanya muncul jika Role = Verifikator)
                                        actions.push(
                                            `<li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalVerifikasiAsetHead" data-id="${row.id}" data-nama="${row.nama_aset}"><i class="bi bi-check2-circle me-2"></i>Verifikasi</button></li>`
                                        );
                                    }
                                    // Tombol Edit
                                    actions.push(
                                        `<li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalEditAsetHead" data-aset='${escapedJson}'><i class="bi bi-pencil-square me-2"></i>Edit</button></li>`
                                    );
                                    // Tombol Hapus
                                    actions.push(
                                        `<li><button type="button" class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#modalDeleteAsetHead" data-id="${row.id}" data-nama="${row.nama_aset}"><i class="bi bi-trash me-2"></i>Hapus</button></li>`
                                    );
                                    break;

                                    // 2. Status Disetujui (3)
                                case 3:
                                    // Tombol Batalkan Verifikasi
                                    actions.push(
                                        `<li><form id="formCancelVerifikasi_${row.id}" action="${cancelUrl}" method="POST" class="d-inline"><input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="PATCH"><button type="button" class="dropdown-item text-warning" data-bs-toggle="modal" data-bs-target="#modalCancelVerifikasi" data-id="${row.id}" data-nama="${row.nama_aset}"><i class="bi bi-arrow-counterclockwise me-2"></i>Batalkan Persetujuan</button></form></li>`
                                    );
                                    break;

                                    // 3. Status Pengadaan (4)
                                case 4:
                                    // Tombol Realisasi
                                    actions.push(
                                        `<li><button type="button" class="dropdown-item text-success" data-bs-toggle="modal" data-bs-target="#modalRealisasiAsetHead" data-url="${realisasiUrl}" data-nama="${row.nama_aset}"><i class="bi bi-check-lg me-2"></i>Realisasikan</button></li>`
                                    );
                                    // Tombol Putihkan
                                    actions.push(
                                        `<li><button type="button" class="dropdown-item text-secondary" data-bs-toggle="modal" data-bs-target="#modalPutihkanAsetHead" data-url="${putihkanUrl}" data-nama="${row.nama_aset}"><i class="bi bi-archive me-2"></i>Putihkan</button></li>`
                                    );
                                    break;

                                    // 4. Status Realisasi (5) atau Diputihkan (6)
                                case 5:
                                case 6:
                                    // Tidak ada aksi tambahan. Hanya 'Detail'.
                                    // Kita bisa hapus <hr> jika tidak ada aksi lain
                                    actions.pop(); // Hapus '<li><hr ...></li>'
                                    break;
                            }

                            // Gabungkan semua <li> dan bungkus dengan dropdown
                            return `
                                <div class="dropdown text-center">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                         <ul class="dropdown-menu dropdown-menu-end">
                                            ${actions.join('')}
                                        </ul>
                                </div>`;
                        }
                    }
                ],
                language: {
                    emptyTable: "Tidak ada data kebutuhan aset.",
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
                // Footer: kiri (length + info) | kanan (pagination) — persis patokan
                dom: "<'position-relative'rt><'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",

                drawCallback: function() {
                    /*** LENGTH DROPDOWN ***/
                    const $lenWrap = $('div.dataTables_length');
                    const $select = $lenWrap.find('select');
                    const $label = $lenWrap.find('label');

                    // buang teks default "Show ... entries"
                    $label.contents().filter(function() {
                        return this.nodeType === 3;
                    }).remove();

                    $lenWrap.addClass('d-flex align-items-center m-0');

                    $select
                        .addClass(
                            'px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                        .css({
                            borderColor: '#e5e7eb'
                        })
                        .removeClass('form-select');

                    $label.addClass('mb-0 d-flex align-items-center gap-2');

                    /*** INFO ***/
                    $('div.dataTables_info')
                        .removeClass('small')
                        .addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');

                    /*** PAGINATION ***/
                    const $p = $('div.dataTables_paginate');
                    const $all = $p.find('a');
                    const $nums = $all.not('.previous, .next');

                    $p.addClass('d-flex align-items-center justify-content-end gap-1');

                    // angka
                    $nums.addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                        .removeClass('paginate_button');

                    // aktif
                    $p.find('a.current')
                        .addClass('px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');

                    // prev/next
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

                    // disabled
                    $p.find('a.disabled').addClass('opacity-50');
                }
            });
            window.asetHeadDt = dt;

            // Search custom (debounce) — konsisten id #globalSearch
            const searchInput = document.getElementById('globalSearch');
            if (searchInput) {
                let t;
                searchInput.addEventListener('input', e => {
                    clearTimeout(t);
                    t = setTimeout(() => dt.search(e.target.value).draw(), 250);
                });
            }

            // Empty-state toggle — konsisten
            dt.on('draw', function() {
                const hasData = dt.rows({
                    filter: 'applied'
                }).data().length > 0;
                document.getElementById('emptyState').classList.toggle('d-none', hasData);
                document.getElementById('tableWrap').classList.toggle('d-none', !hasData);
            });

            // ====== SCRIPT MODAL DINAMIS (tetap) ======
            // (Kode ini sudah benar dan akan berfungsi setelah error di atas diperbaiki)
            // Modal Edit
            $('#modalEditAsetHead').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const data = button.data('aset');
                const form = $(this).find('form');
                form.attr('action', `/aset-head/${data.id}`);
                form.find('#edit_nama_aset').val(data.nama_aset);
                form.find('#edit_jumlah').val(data.jumlah);
                form.find('#edit_tahun_aset').val(data.tahun_aset);
                form.find('#edit_master_unit_id').val(data.master_unit_id);
                form.find('#edit_sumber_aset').val(data.sumber_aset);
                form.find('#edit_keterangan').val(data.keterangan);
                form.find('#edit_master_aset_lv1_id').val(data.master_aset_lv1_id).trigger('change');
                form.find('#edit_master_aset_lv2_id').val(data.master_aset_lv2_id).trigger('change');
                form.find('#edit_master_aset_lv3_id').val(data.master_aset_lv3_id).trigger('change');
                form.find('#edit_master_aset_lv4_id').val(data.master_aset_lv4_id).trigger('change');
                form.find('#edit_master_aset_lv5_id').val(data.master_aset_lv5_id);
            });

            // Modal Verifikasi
            $('#modalVerifikasiAsetHead').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const id = button.data('id');
                const nama = button.data('nama');
                const form = $(this).find('form');
                form.attr('action', `/aset-head/${id}/verifikasi`);
                $(this).find('.aset-nama').text(nama);
            });

            // Modal Delete
            $('#modalDeleteAsetHead').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const id = button.data('id');
                const nama = button.data('nama');
                const form = $(this).find('form');
                form.attr('action', `/aset-head/${id}`);
                $(this).find('.aset-nama').text(nama);
            });

            $('#modalCancelVerifikasi').on('show.bs.modal', function(event) {
                const btn = event.relatedTarget; // tombol di dropdown
                const $rowFrm = $(btn).closest('form'); // form kecil di dropdown (punya _token & _method)
                const action = $rowFrm.attr('action'); // route PATCH
                const nama = $(btn).data('nama') || '-';

                $(this).find('#cancelAsetNama').text(nama);
                $(this).find('form#formCancelVerifikasiModal').attr('action', action);
            });

            // ====== DROPDOWN DEPENDEN (tetap) ======
            const masterAset = {
                lv2: @json($masterAsetLv2),
                lv3: @json($masterAsetLv3),
                lv4: @json($masterAsetLv4),
                lv5: @json($masterAsetLv5),
            };

            function setupDependentDropdowns(modalId) {
                const modal = $(modalId);
                const lv1 = modal.find('select[name="master_aset_lv1_id"]');
                const lv2 = modal.find('select[name="master_aset_lv2_id"]');
                const lv3 = modal.find('select[name="master_aset_lv3_id"]');
                const lv4 = modal.find('select[name="master_aset_lv4_id"]');
                const lv5 = modal.find('select[name="master_aset_lv5_id"]');

                function populateDropdown(dropdown, items, placeholder) {
                    dropdown.empty().append(`<option value="">-- ${placeholder} --</option>`);
                    items.forEach(item => {
                        dropdown.append(
                            `<option value="${item.id}">${item.kode} - ${item.penjelasan}</option>`);
                    });
                    dropdown.prop('disabled', items.length === 0);
                }

                lv1.on('change', function() {
                    const parentId = $(this).val();
                    const children = parentId ? masterAset.lv2.filter(item => item.master_aset_lv1_id ==
                        parentId) : [];
                    populateDropdown(lv2, children, 'Pilih Level 2');
                    lv3.empty().prop('disabled', true);
                    lv4.empty().prop('disabled', true);
                    lv5.empty().prop('disabled', true);
                });

                lv2.on('change', function() {
                    const parentId = $(this).val();
                    const children = parentId ? masterAset.lv3.filter(item => item.master_aset_lv2_id ==
                        parentId) : [];
                    populateDropdown(lv3, children, 'Pilih Level 3');
                    lv4.empty().prop('disabled', true);
                    lv5.empty().prop('disabled', true);
                });

                lv3.on('change', function() {
                    const parentId = $(this).val();
                    const children = parentId ? masterAset.lv4.filter(item => item.master_aset_lv3_id ==
                        parentId) : [];
                    populateDropdown(lv4, children, 'Pilih Level 4');
                    lv5.empty().prop('disabled', true);
                });

                lv4.on('change', function() {
                    const parentId = $(this).val();
                    const children = parentId ? masterAset.lv5.filter(item => item.master_aset_lv4_id ==
                        parentId) : [];
                    populateDropdown(lv5, children, 'Pilih Level 5');
                });
            }

            setupDependentDropdowns('#modalCreateAsetHead');
            setupDependentDropdowns('#modalEditAsetHead');
        })();

        // ============================================
        // === TAMBAHAN: DELETE ASET HEAD (AJAX) ======
        // ============================================
        // pastikan form di modal delete punya id="formDeleteAsetHead"
        $(document).on('submit', '#formDeleteAsetHead', function(e) {
            e.preventDefault();
            const $form = $(this);
            const action = $form.attr('action');
            const $modal = $('#modalDeleteAsetHead');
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

                    // ⬇️ pakai global yg tadi kita set
                    if (window.asetHeadDt) {
                        window.asetHeadDt.ajax.reload(null, false);
                    }

                    window.showGlobalToast(
                        resp?.success || 'Data kebutuhan aset berhasil dihapus.',
                        'success',
                        3000,
                        'Berhasil!'
                    );
                },
                error: function(xhr) {
                    $modal.modal('hide');
                    let msg = 'Terjadi kesalahan saat menghapus data.';
                    if (xhr.responseJSON?.error) msg = xhr.responseJSON.error;
                    else if (xhr.responseJSON?.message) msg = xhr.responseJSON.message;

                    window.showGlobalToast(msg, 'danger', 3500, 'Gagal!');
                    console.error('Delete aset head error:', xhr.responseText);
                },
                complete: function() {
                    // === ✅ Setelah selesai, kembalikan tombol ke semula ===
                    $submitBtn.prop('disabled', false).html(originalBtnHtml);
                }
            });
        });

        // Auto-show modal saat ada error validasi (tetap)
        @isset($errors)
            @if ($errors->any())
                (function() {
                    const createModal = new bootstrap.Modal(document.getElementById('modalCreateAsetHead'));
                    createModal.show();
                })();
            @endif
        @endisset

        // Toast autohide (konsisten)
        document.addEventListener('DOMContentLoaded', function() {
            const toastElList = [].slice.call(document.querySelectorAll('.toast'));
            toastElList.map(function(toastEl) {
                const t = new bootstrap.Toast(toastEl, {
                    delay: 3000
                });
                t.show();
            });
        });

        /** ==========================================================
         *  Fungsi reusable AJAX submit (POST/PUT)
         *  ========================================================== */

        // ====== ganti versi ini ======
        function ajaxSubmitForm($form, options = {}) {
            const {
                methodOverride = null,
                    successMsg = 'Berhasil disimpan.',
                    loadingText = 'Menyimpan...',
            } = options;

            const action = $form.attr('action');
            const $submitBtn = $form.find('button[type="submit"]');

            // spinner di tombol
            const oldHtml = $submitBtn.html();
            $submitBtn.prop('disabled', true).html(`
    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
    ${loadingText}
    `);

            let payload = $form.serialize();
            if (methodOverride) payload += `&_method=${methodOverride}`;

            $.ajax({
                url: action,
                method: 'POST',
                data: payload,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                success: function(resp) {
                    const $modal = $form.closest('.modal');
                    $modal.modal('hide');

                    if (window.asetHeadDt) window.asetHeadDt.ajax.reload(null, false);

                    window.showGlobalToast(
                        resp?.message || resp?.success || successMsg,
                        'success',
                        3000,
                        'Berhasil!'
                    );

                    if ($modal.attr('id') === 'modalCreateAsetHead') {
                        $form.trigger('reset');
                        $form.find('select').val('').trigger('change');
                    }
                },
                error: function(xhr) {
                    let msg = 'Terjadi kesalahan. Periksa isian Anda.';
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                        msg = xhr.responseJSON.errors[firstKey][0] || msg;
                    } else if (xhr.responseJSON?.message) {
                        msg = xhr.responseJSON.message;
                    }
                    window.showGlobalToast(msg, 'danger', 3500, 'Gagal!');
                    console.error('AJAX form error:', xhr.responseText);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html(oldHtml);
                }
            });
        }

        // ====== existing: CREATE ======
        $(document).on('submit', '#modalCreateAsetHead form', function(e) {
            e.preventDefault();
            ajaxSubmitForm($(this), {
                successMsg: 'Kebutuhan aset berhasil ditambahkan.',
                loadingText: 'Menyimpan...'
            });
        });

        // ====== existing: EDIT ======
        $(document).on('submit', '#modalEditAsetHead form', function(e) {
            e.preventDefault();
            ajaxSubmitForm($(this), {
                methodOverride: 'PUT',
                successMsg: 'Kebutuhan aset berhasil diperbarui.',
                loadingText: 'Menyimpan perubahan...'
            });
        });

        // ====== VERIFIKASI (modal berbeda) ======
        $(document).on('submit', '#modalVerifikasiAsetHead form', function(e) {
            e.preventDefault();
            ajaxSubmitForm($(this), {
                successMsg: 'Kebutuhan aset berhasil diverifikasi.',
                loadingText: 'Memverifikasi...'
            });
        });

        // ====== BATALKAN VERIFIKASI (modal lain) ======
        $(document).on('submit', '#modalCancelVerifikasi form', function(e) {
            e.preventDefault();
            ajaxSubmitForm($(this), {
                methodOverride: 'PATCH',
                successMsg: 'Verifikasi berhasil dibatalkan.',
                loadingText: 'Membatalkan...'
            });
        });
    </script>
@endpush
