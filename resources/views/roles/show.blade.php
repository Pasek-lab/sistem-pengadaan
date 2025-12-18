{{-- resources/views/roles/show.blade.php --}}
@extends('layouts.app')

@section('page_title', 'View Role Detail')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#" class="text-decoration-none text-secondary">Administrator</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('roles.index') }}" class="text-decoration-none text-secondary">Role</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    Detail
</li>
@endsection

@section('content')
<div class="container-fluid py-3">

    <div class="row g-4 align-items-start">
        {{-- KIRI: Info Role + Permissions --}}
        <div class="col-12 col-lg-4 col-xl-3">
            <div class="card border-0 shadow-sm sticky-top" style="top: 84px;">
                <div class="card-body">
                    <h4 class="mb-3 text-dark fw-semibold">{{ $role->name }}</h4>

                    <h6 class="text-muted mb-2">Permissions</h6>
                    @php
// Kelompokkan permission ke modul (prefix sebelum ".")
$grouped = [];
foreach ($role->permissions as $p) {
    $name = $p->name;

    // Hilangkan prefix "pengadaan." jika ada
    if (Str::startsWith($name, 'pengadaan.')) {
        $name = Str::after($name, 'pengadaan.');
    }

    // Pecah menjadi modul dan aksi
    [$module, $action] = array_pad(explode('.', $name, 2), 2, null);
    $module = $module ?: 'misc';
    $action = $action ?: 'read';
    $grouped[$module][] = $action;
}

// Normalisasi sinonim CRUD -> bentuk dasar
$normalize = function (string $a): string {
    $a = strtolower($a);
    return match (true) {
        in_array($a, ['create','store'], true) => 'create',
        in_array($a, ['read','view','index','show','list'], true) => 'read',
        in_array($a, ['update','edit'], true) => 'update',
        in_array($a, ['delete','destroy'], true) => 'delete',
        default => $a,
    };
};

// Label tampilan
$labelMap = [
    'crud' => 'CRUD',
    'create' => 'Create',
    'read' => 'Read',
    'update' => 'Update',
    'delete' => 'Delete',
    'import' => 'Import',
    'export' => 'Export',
    'sync' => 'Sync',
    // tambahkan label lain bila ada aksi khusus
];

// Urutan prioritas tampilan aksi di dalam satu modul
$order = ['crud','create','read','update','delete','import','export','sync'];

// Join natural: "A dan B" / "A, B, dan C"
$andJoin = function (array $items): string {
    $n = count($items);
    if ($n === 0) return '';
    if ($n === 1) return $items[0];
    if ($n === 2) return $items[0].' dan '.$items[1];
    return implode(', ', array_slice($items, 0, -1)).' dan '.end($items);
};

$moduleLines = [];

foreach ($grouped as $module => $actionsRaw) {
    // normalisasi + unik
    $actions = array_values(array_unique(array_map($normalize, $actionsRaw)));

    // cek kelengkapan CRUD
    $hasCreate = in_array('create', $actions, true);
    $hasRead   = in_array('read', $actions, true);
    $hasUpdate = in_array('update', $actions, true);
    $hasDelete = in_array('delete', $actions, true);

    $parts = [];

    if ($hasCreate && $hasRead && $hasUpdate && $hasDelete) {
        // mulai dengan "CRUD"
        $parts[] = 'crud';
        // buang aksi CRUD dari daftar, sisakan non-CRUD
        $actions = array_values(array_diff($actions, ['create','read','update','delete']));
    }

    // Tambahkan aksi non-CRUD (atau semua aksi jika CRUD tidak lengkap)
    $parts = array_merge($parts, $actions);

    // Sort berdasarkan prioritas $order lalu alfabetis untuk sisanya
    usort($parts, function($a, $b) use ($order) {
        $ia = array_search($a, $order, true);
        $ib = array_search($b, $order, true);
        $ia = $ia === false ? 999 : $ia;
        $ib = $ib === false ? 999 : $ib;
        return $ia <=> $ib ?: strcmp($a, $b);
    });

    // Konversi ke label
    $labels = array_map(fn($x) => $labelMap[$x] ?? Str::title($x), $parts);

    $moduleTitle = Str::title(str_replace(['_', '-'], ' ', $module));

    // Satu baris per modul
    $moduleLines[] = $andJoin($labels).' '.$moduleTitle;
}
@endphp


                        @if (count($moduleLines))
                        <ul class="list-unstyled small mb-3">
                            @foreach ($moduleLines as $text)
                            <li class="mb-2">
                                <i class="bi bi-check2-circle text-success"></i> {{ $text }}
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <p class="text-muted small mb-3">
                            <i class="bi bi-x-circle text-danger"></i> No permissions assigned.
                        </p>
                        @endif

                </div>
            </div>
        </div>

        {{-- KANAN: Users Assigned (DataTables) --}}
        <div class="col-12 col-lg-8 col-xl-9">
            <div class="container py-4 bg-white border border-200 rounded-3 shadow-sm">
                {{-- Header + Search --}}
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">

                    <h5 class="fw-bold text-dark mb-3">Total User ({{ $role->users->count() }})</h5>

                    <div class="flex-grow-1 me-3" style="max-width:300px">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-0">
                                <i class="bi bi-search text-secondary"></i>
                            </span>
                            <input id="usersSearch" type="text" class="form-control border-0 bg-light"
                                placeholder="Cari user pada role ini" autocomplete="off">
                        </div>
                    </div>
                </div>

                {{-- Empty State --}}
                <div id="usersEmptyState" class="text-center py-5 d-none">
                    <div class="mb-2">
                        <i class="bi bi-people" style="font-size:42px; opacity:.3;"></i>
                    </div>
                    <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada user pada role ini</h6>
                    <p class="text-secondary mb-0">Tambahkan user ke role untuk mulai melihat daftar.</p>
                </div>

                {{-- Tabel --}}
                <div class="table-responsive" id="usersTableWrap">
                    <table id="roleUsersTable" class="table table-hover align-middle table-bordered mb-0">
                        <thead class="text-secondary small">
                            <tr class="text-uppercase">
                                <th style="width:6%">No</th>
                                <th style="width:28%">Pengguna</th>
                                <th style="width:36%">Email</th>
                                <th style="width:20%">Tanggal Bergabung</th>
                                <th style="width:10%" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    .dataTables_wrapper .dataTables_info {
        padding-top: 0;
        margin: 0
    }

    .dataTables_length label {
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: .5rem
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: .25rem
    }

    /* Header & border lembut */
    #roleUsersTable.dataTable>thead>tr>th {
        border-bottom: 0;
        background: #f8fafc
    }

    #roleUsersTable.table-bordered>:not(caption)>*>* {
        border-color: #eef2f7
    }

    #roleUsersTable tbody tr:hover {
        background-color: #fafcff
    }

    .input-group .form-control::placeholder {
        color: #9aa3af
    }

    .dataTables_wrapper .dataTables_scroll {
        overflow: hidden !important
    }

    #roleUsersTable {
        width: 100% !important;
        table-layout: auto
    }

    div.dataTables_processing {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important
    }

    /* hilangkan garis vertikal di tabel Users Assigned */
    #roleUsersTable.table-bordered> :not(caption)>*>* {
        border-right: none !important;
        border-left: none !important;
    }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        const dt = $('#roleUsersTable').DataTable({
            processing: false,
            serverSide: true,
            ajax: {
                url: "{{ route('roles.users.datatable', $role->id) }}",
                type: "GET",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            },
            order: [
                [3, 'desc']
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
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'email',
                    name: 'email'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
            ],
            language: {
                emptyTable: "Tidak ada user untuk role ini.",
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
            // Footer layout sama seperti halaman Permission
            dom: "<'position-relative'rt>" +
                "<'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'" +
                "  <'dt-left d-flex align-items-center gap-3'l i>" +
                "  <'dt-right'p>" +
                ">",
            drawCallback: function() {
                /*** LENGTH + INFO ***/
                const $lenWrap = $('div.dataTables_length');
                const $select = $lenWrap.find('select');
                const $label = $lenWrap.find('label');

                // buang text "Show ... entries"
                $label.contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();
                $lenWrap.addClass('d-flex align-items-center m-0');
                $label.addClass('mb-0 d-flex align-items-center gap-2');
                $select.addClass('px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                    .css({
                        borderColor: '#e5e7eb'
                    })
                    .removeClass('form-select');

                $('div.dataTables_info')
                    .removeClass('small')
                    .addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');

                /*** PAGINATION ***/
                const $p = $('div.dataTables_paginate');
                const $all = $p.find('a');
                const $nums = $all.not('.previous, .next');

                $p.addClass('d-flex align-items-center justify-content-end gap-1');
                $nums.addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                    .removeClass('paginate_button');

                $p.find('a.current')
                    .addClass('px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');

                $p.find('.previous').text('‹').addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body')
                    .css({
                        borderColor: '#e5e7eb'
                    });
                $p.find('.next').text('›').addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body')
                    .css({
                        borderColor: '#e5e7eb'
                    });

                $p.find('a.disabled').addClass('opacity-50');

                /*** BADGE TOTAL ***/
                const info = this.api().page.info();
                document.getElementById('userCount').textContent = `Total: ${info.recordsTotal}`;

                /*** Empty state toggle ***/
                const hasData = this.api().rows({
                    filter: 'applied'
                }).data().length > 0;
                document.getElementById('usersEmptyState').classList.toggle('d-none', hasData);
                document.getElementById('usersTableWrap').classList.toggle('d-none', !hasData);
            }
        });

        // Search dengan debounce (sama seperti Permission)
        const searchInput = document.getElementById('usersSearch');
        if (searchInput) {
            let t;
            searchInput.addEventListener('input', e => {
                clearTimeout(t);
                t = setTimeout(() => dt.search(e.target.value).draw(), 250);
            });
        }

        // adjust kolom jika grid berubah
        setTimeout(() => dt.columns.adjust(), 150);
    })();
</script>
@endpush