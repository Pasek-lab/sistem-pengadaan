@extends('master_aset.index')

@section('page-title', 'Master Aset - Level 2')
@section('lv2_active', 'active')

@section('tab-content')
<div class="container py-4 px-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

    {{-- Pencarian global --}}
    <div class="d-flex justify-content-end align-items-center mb-3">
        <div class="flex-grow-1 me-3" style="max-width:520px">
            <div class="input-group">
                <span class="input-group-text bg-light border-0">
                    <i class="bi bi-search text-secondary"></i>
                </span>
                <input id="globalSearchLv2" type="text" class="form-control border-0 bg-light"
                    placeholder="Cari Data Aset Lv2" autocomplete="off">
            </div>
        </div>
    </div>

    {{-- Empty State (muncul saat tabel kosong) --}}
    <div id="emptyStateLv2" class="text-center py-5 d-none">
        <div class="mb-2">
            <i class="bi bi-box-seam" style="font-size:42px; opacity:.3;"></i>
        </div>
        <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada data aset Level 2</h6>
        <p class="text-secondary mb-3">Silakan import file untuk mulai mengisi data.</p>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importModalLv2">
            <i class="bi bi-folder2-open me-1"></i> Import
        </button>
    </div>

    {{-- Tabel utama (DataTables server-side) --}}
    <div class="table-responsive" id="tableWrapLv2">
        <table id="masterAsetLv2Table" class="table table-hover align-middle mb-0">
            <thead class="text-secondary">
                <tr class="text-uppercase">
                    <th style="width:65%" class="text-center py-4">Nama</th>
                    <th style="width:35%" class="text-center py-4">Status</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Info DataTables lebih rapih */
    .dataTables_wrapper .dataTables_info {
        padding-top: 0 !important;
        margin: 0 !important;
    }

    /* Dropdown "Show entries" sejajar & ada gap */
    .dataTables_length label {
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    /* Spasi area paginate */
    .dataTables_wrapper .dataTables_paginate {
        padding-top: .25rem
    }

    /* Header tabel lembut */
    table.dataTable>thead>tr>th {
        border-bottom: 0;
        background: #f8fafc;
    }

    /* Warna border tabel */
    table.dataTable.table-bordered>:not(caption)>*>* {
        border-color: #eef2f7
    }

    /* Hover baris */
    #masterAsetLv2Table tbody tr:hover {
        background-color: #fafcff
    }

    /* Badge tebal */
    .badge {
        font-weight: 600
    }

    /* Placeholder warna lembut */
    .input-group .form-control::placeholder {
        color: #9aa3af
    }

    /* Hindari scroll ganda pada wrapper */
    .dataTables_wrapper .dataTables_scroll {
        overflow: hidden !important
    }

    /* Tabel full width */
    #masterAsetLv2Table {
        width: 100% !important;
        table-layout: auto
    }

    /* Hilangkan styling processing default */
    div.dataTables_processing {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }

    /* (Opsional) Kotak inisial di kolom nama */
    .initial-box {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: .5rem;
        background: #eef6ff;
        color: #0d6efd;
        font-weight: 700;
        letter-spacing: .02em;
    }

    /* Jarak baris tabel lebih lega */
    #masterAsetLv2Table tbody td {
        padding-top: 1rem !important;
        padding-bottom: 1rem !important
    }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        // Inisialisasi DataTable Lv2
        const dt = $('#masterAsetLv2Table').DataTable({
            processing: true, // tampilkan indikator proses
            serverSide: true, // ambil data dari server
            ajax: { // endpoint sumber data
                url: "{{ route('master.aset.lv2.index') }}", 
                type: "GET",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            },
            order: [], // biarkan user tentukan urutan
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            columns: [
                // Kolom nama (HTML dari controller), name=kolom DB untuk sort/filter server
                {
                    data: 'nama_lengkap',
                    name: 'penjelasan'
                },
                // Kolom status (badge), non-sortable & non-searchable
                {
                    data: 'status',
                    name: 'status',
                    className: 'text-center',
                    orderable: false,
                    searchable: false
                }
            ],
            language: { // terjemahan UI DataTables
                emptyTable: "Tidak ada data aset Level 2.",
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
            // Tata letak footer (length, info, pagination)
            dom: "<'position-relative'rt>" +
                "<'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'" +
                "<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",

            // Beautify komponen DataTables setiap draw
            drawCallback: function() {
                const $lenWrap = $('div.dataTables_length');
                const $select = $lenWrap.find('select');
                const $label = $lenWrap.find('label');

                // Hapus teks "Show ... entries"
                $label.contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                $lenWrap.addClass('d-flex align-items-center m-0');

                // Dropdown jadi pill putih
                $select.addClass('px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                    .css({
                        borderColor: '#e5e7eb'
                    })
                    .removeClass('form-select');

                // Info ringkas
                $label.addClass('mb-0 d-flex align-items-center gap-2');
                $('div.dataTables_info')
                    .removeClass('small')
                    .addClass('mb-0 d-flex align-items-center m-0 text-secondary small fw-semibold');

                // Pagination: angka & prev/next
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

        // Pencarian global dengan debounce
        const searchInput = document.getElementById('globalSearchLv2');
        if (searchInput) {
            let t;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(t);
                t = setTimeout(() => dt.search(e.target.value).draw(), 250);
            });
        }

        // Tampilkan/hilangkan empty state sesuai ketersediaan data
        dt.on('draw', function() {
            const hasData = dt.rows({
                filter: 'applied'
            }).data().length > 0;
            document.getElementById('emptyStateLv2').classList.toggle('d-none', hasData);
            document.getElementById('tableWrapLv2').classList.toggle('d-none', !hasData);
        });
    })();
</script>
@endpush