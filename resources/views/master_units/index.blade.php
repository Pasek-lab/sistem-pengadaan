@extends('layouts.app')

@section('page_title', 'Management Unit Kerja')
@section('breadcrumb')
<li class="breadcrumb-item">
    {{-- Breadcrumb level-1: kategori halaman --}}
    <a href="#" class="text-decoration-none text-secondary">Administrator</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    {{-- Breadcrumb aktif: judul halaman --}}
    Unit Kerja
</li>
@endsection

@section('content')
<div class="container bg-white border border-200 rounded-3 shadow-sm mt-3 p-3" style="--bs-border-color:#e5e7eb;">
    <div class="row g-3 align-items-end">

        {{-- Filter Group Nama --}}
        <div class="col-12 col-md-4">
            <label for="fGroupNama" class="form-label small text-secondary mb-1">Group Nama</label>
            <select id="fGroupNama" class="form-select rounded-3 shadow-sm">
                <option value="">— Semua Group —</option>
                @foreach ($groups as $g)
                <option value="{{ $g }}">{{ $g }}</option>
                @endforeach
            </select>
        </div>

        {{-- Filter Status --}}
        <div class="col-12 col-md-4">
            <label for="fStatusUnit" class="form-label small text-secondary mb-1">Status</label>
            <select id="fStatusUnit" class="form-select rounded-3 shadow-sm">
                <option value="">— Semua Status —</option>
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
        </div>

        {{-- Tombol Reset --}}
        <div class="col-12 col-md-4 d-flex align-items-end">
            <button id="btnResetFilter" type="button" class="btn btn-outline-primary w-100 rounded-3 shadow-sm w-auto">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
            </button>
        </div>

    </div>
</div>

<div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

    {{-- Header aksi: tombol sync + pencarian global --}}
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
        <div class="d-flex justify-content-between align-items-center mb-3 gap-3">
            <div class="text-secondary small">
                <i class="bi bi-clock-history me-1"></i>
                Terakhir sinkron:
                @if(!empty($lastSyncAt))
                <span class="fw-semibold text-dark">
                    {{ \Carbon\Carbon::parse($lastSyncAt)->format('d M Y H:i') }}
                </span>
                <span class="text-muted">({{ \Carbon\Carbon::parse($lastSyncAt)->diffForHumans() }})</span>
                @else
                <span class="text-muted">—</span>
                @endif
            </div>
            <button class="btn btn-primary d-flex align-items-center gap-2" id="btnSync">
                <i class="bi bi-arrow-repeat me-1"></i> Sinkronisasi
            </button>
        </div>


        {{-- Pencarian global --}}
        <div class="flex-grow-1" style="max-width:520px">
            <div class="input-group">
                <span class="input-group-text bg-light border-0">
                    <i class="bi bi-search text-secondary"></i>
                </span>
                <input id="globalSearch" type="text" class="form-control border-0 bg-light"
                    placeholder="Cari berdasarkan Kode atau Nama Unit…" autocomplete="off">
            </div>
        </div>
    </div>

    {{-- Empty State --}}
    <div id="emptyState" class="text-center py-5 d-none">
        <div class="mb-2"><i class="bi bi-building" style="font-size:42px; opacity:.3;"></i></div>
        <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada data Unit Kerja</h6>
        <p class="text-secondary mb-0">Silakan lakukan sinkronisasi untuk memuat data dari sistem pusat.</p>
    </div>

    {{-- Tabel utama --}}
    <div class="table-responsive" id="tableWrap">
        <table id="unitsTable" class="table table-hover align-middle mb-0 px-2">
            <thead class="text-secondary small">
                <tr class="text-uppercase align-middle">
                    <th class="text-center py-3" style="width: 5%;">No</th>
                    <th class="py-3" style="width: 15%;">Kode Unit</th>
                    <th class="py-3" style="width: 35%;">Nama Unit</th>
                    <th class="py-3" style="width: 30%;">Group Nama</th>
                    <th class="text-center py-3" style="width: 15%;">Status</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</div>
@endsection

@push('styles')
<style>
    /* Konsistensi gaya dengan halaman SDM */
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

    #unitsTable tbody tr:hover {
        background-color: #fafcff;
    }

    .input-group .form-control::placeholder {
        color: #9aa3af;
    }

    #unitsTable {
        width: 100% !important;
        table-layout: auto;
    }

    div.dataTables_processing {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }

    .small {
        font-size: .8125rem;
    }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        const dt = $('#unitsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('master.units.index') }}",
                type: "GET",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                data: d => {
                    d.fCari = document.getElementById('globalSearch')?.value || '';
                    d.group = $('#fGroupNama').val() || '';
                    d.status = $('#fStatusUnit').val() || '';
                }
            },
            order: [
                [2, 'asc']
            ],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
                {
                    data: 'uk_kode',
                    name: 'uk_kode'
                },
                {
                    data: 'nama_unit',
                    name: 'nama_unit'
                },
                {
                    data: 'group_nama',
                    name: 'group_nama'
                },
                {
                    data: 'is_active',
                    name: 'is_active',
                    searchable: true,
                    render: function(data) {
                        const aktif = data == 1 || String(data).toLowerCase() === 'aktif';
                        return aktif ?
                            '<span class="badge bg-success-subtle text-success-emphasis">Aktif</span>' :
                            '<span class="badge bg-danger-subtle text-danger-emphasis">Nonaktif</span>';
                    }
                },

            ],
            language: {
                emptyTable: "Tidak ada data Unit Kerja.",
                processing: '',
                info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(difilter dari _MAX_ data)",
                lengthMenu: "_MENU_",
                paginate: {
                    first: "«",
                    last: "»",
                    next: "›",
                    previous: "‹"
                }
            },
            dom: "<'position-relative'rt>" +
                "<'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'" +
                "<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",

            drawCallback: function() {
                const $lenWrap = $('div.dataTables_length');
                const $select = $lenWrap.find('select');
                const $label = $lenWrap.find('label');

                // Bersihkan text label bawaan agar rapih
                $label.contents().filter(function() {
                    return this.nodeType === 3
                }).remove();

                // Styling dropdown dan info tabel
                $lenWrap.addClass('d-flex align-items-center m-0');
                $label.addClass('mb-0 d-flex align-items-center gap-2');
                $select
                    .addClass('px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                    .css({
                        borderColor: '#e5e7eb'
                    })
                    .removeClass('form-select');

                $('div.dataTables_info').addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');

                // Styling pagination
                const $p = $('div.dataTables_paginate'),
                    $all = $p.find('a'),
                    $nums = $all.not('.previous,.next');
                $p.addClass('d-flex align-items-center justify-content-end gap-1');
                $nums.addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent').removeClass('paginate_button');
                $p.find('a.current').addClass('px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');
                $p.find('.previous').text('‹').addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body');
                $p.find('.next').text('›').addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body');
                $p.find('a.disabled').addClass('opacity-50');
            }
        });

        /* Pencarian global (debounce manual) */
        const input = document.getElementById('globalSearch');
        if (input) {
            let t;
            input.addEventListener('input', e => {
                clearTimeout(t);
                t = setTimeout(() => dt.search(e.target.value).draw(), 300);
            });
        }

        /* Empty state toggler */
        dt.on('draw', function() {
            const hasData = dt.rows({
                filter: 'applied'
            }).data().length > 0;
            document.getElementById('emptyState').classList.toggle('d-none', hasData);
            document.getElementById('tableWrap').classList.toggle('d-none', !hasData);
        });

        /* Tombol sinkronisasi (placeholder) */
        document.getElementById('btnSync')?.addEventListener('click', function() {
            alert('Fitur sinkronisasi Unit Kerja akan tersedia segera.');
        });

         // Redraw ketika filter berubah
    $('#fGroupNama, #fStatusUnit').on('change', function() {
        dt.draw();
    });

    // Reset filter
    $('#btnResetFilter').on('click', function() {
        $('#fGroupNama, #fStatusUnit, #globalSearch').val('');
        dt.search('').columns().search('').draw();
    });
    })();


</script>
@endpush