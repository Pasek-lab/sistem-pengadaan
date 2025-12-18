@extends('master_aset.index')

@section('page-title', 'Master Aset - Level 1')
@section('lv1_active', 'active')

@section('tab-content')
<div class="container py-4 px-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

    {{-- Pencarian global (search bar) --}}
    <div class="d-flex justify-content-end align-items-center mb-3">
        <div class="flex-grow-1 me-3" style="max-width:520px">
            <div class="input-group">
                <span class="input-group-text bg-light border-0">
                    <i class="bi bi-search text-secondary"></i>
                </span>
                <input id="globalSearchLv1" type="text" class="form-control border-0 bg-light"
                    placeholder="Cari Data Aset Lv1" autocomplete="off">
            </div>
        </div>
    </div>

    {{-- Empty State (muncul saat data kosong) --}}
    <div id="emptyStateLv1" class="text-center py-5 d-none">
        <div class="mb-2">
            <i class="bi bi-box-seam" style="font-size:42px; opacity:.3;"></i>
        </div>
        <h6 class="fw-semibold mb-1" style="color:#111827;">Tidak ada data tersebut pada aset Level 1</h6>
    </div>

    {{-- Tabel utama (DataTables) --}}
    <div class="table-responsive" id="tableWrapLv1">
        <table id="masterAsetLv1Table" class="table table-hover align-middle mb-0">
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
    /* Info DataTables */
    .dataTables_wrapper .dataTables_info {
        padding-top: 0 !important;
        margin: 0 !important;
    }

    /* Dropdown "Show entries" jadi rapi */
    .dataTables_length label {
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    /* Spasi paginate */
    .dataTables_wrapper .dataTables_paginate {
        padding-top: .25rem
    }

    /* Header tabel lebih soft */
    table.dataTable>thead>tr>th {
        border-bottom: 0;
        background: #f8fafc;
    }

    /* Warna border tabel */
    table.dataTable.table-bordered>:not(caption)>*>* {
        border-color: #eef2f7
    }

    /* Hover baris */
    #masterAsetLv1Table tbody tr:hover {
        background-color: #fafcff
    }

    /* Badge tebal */
    .badge {
        font-weight: 600
    }

    /* Placeholder lebih soft */
    .input-group .form-control::placeholder {
        color: #9aa3af
    }

    /* Hindari scroll ganda */
    .dataTables_wrapper .dataTables_scroll {
        overflow: hidden !important
    }

    /* Lebar tabel penuh */
    #masterAsetLv1Table {
        width: 100% !important;
        table-layout: auto
    }

    /* Hilangkan background processing */
    div.dataTables_processing {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }

    /* Kotak inisial (jika dipakai di kolom nama) */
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

    /* Tinggi baris tabel lebih lega */
    #masterAsetLv1Table tbody td {
        padding-top: 1rem !important;
        padding-bottom: 1rem !important
    }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        // Inisialisasi DataTables (server-side)
        const dt = $('#masterAsetLv1Table').DataTable({
            processing: true, // tampilkan indikator proses
            serverSide: true, // data diambil dari server
            ajax: { // endpoint data
                url: "{{ route('master.aset.lv1.index') }}",
                type: "GET",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            },
            order: [], // tanpa default ordering
            pageLength: 10, // jumlah baris per halaman
            lengthMenu: [10, 25, 50, 100], // opsi page length
            columns: [{
                    data: 'nama_lengkap',
                    name: 'penjelasan'
                }, // kolom nama (map ke field server)
                {
                    data: 'status',
                    name: 'status', // kolom status (badge)
                    className: 'text-center',
                    orderable: false,
                    searchable: false
                }
            ],
            language: { // teks lokal DataTables
                emptyTable: "Tidak ada data aset Level 1.",
                processing: '',
                info: "Menampilakan _START_ - _END_ dari _TOTAL_ data",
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
            // Tata letak bawah tabel (length, info, pagination)
            dom: "<'position-relative'rt>" +
                "<'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'" +
                "<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",

            // Styling komponen DataTables setiap kali draw
            drawCallback: function() {
                /*** LENGTH (dropdown jumlah baris) ***/
                const $lenWrap = $('div.dataTables_length');
                const $select = $lenWrap.find('select');
                const $label = $lenWrap.find('label');

                // Hapus teks default "Show ... entries"
                $label.contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                $lenWrap.addClass('d-flex align-items-center m-0');

                // Gaya dropdown agar mirip pill
                $select.addClass('px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                    .css({
                        borderColor: '#e5e7eb'
                    })
                    .removeClass('form-select');

                // Info ringkas
                $label.addClass('mb-0 d-flex align-items-center gap-2');
                $('div.dataTables_info')
                    .removeClass('small')
                    .addClass('mb-0 d-flex align-items-center')
                    .addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');

                /*** PAGINATION (prev/next & angka) ***/
                const $p = $('div.dataTables_paginate');
                const $all = $p.find('a');
                const $nums = $all.not('.previous, .next');

                $p.addClass('d-flex align-items-center justify-content-end gap-1');

                // Angka halaman
                $nums.addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                    .removeClass('paginate_button');

                // Halaman aktif
                $p.find('a.current')
                    .addClass('px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');

                // Tombol previous/next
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

                // Disabled state
                $p.find('a.disabled').addClass('opacity-50');
            }
        });

        // Search global dengan debounce
        const searchInput = document.getElementById('globalSearchLv1');
        if (searchInput) {
            let t;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(t);
                t = setTimeout(() => dt.search(e.target.value).draw(), 250);
            });
        }

        // Tampilkan/hilangkan empty state sesuai ada/tidaknya data
        dt.on('draw', function() {
            const hasData = dt.rows({
                filter: 'applied'
            }).data().length > 0;
            document.getElementById('emptyStateLv1').classList.toggle('d-none', hasData);
            document.getElementById('tableWrapLv1').classList.toggle('d-none', !hasData);
        });
    })();
</script>
@endpush