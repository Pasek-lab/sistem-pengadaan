@extends('layouts.app')
@section('page_title', 'Management User')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#" class="text-decoration-none text-secondary">Administrator</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    User
</li>
@endsection

@section('content')

{{-- CARD: FILTER PENCARIAN --}}
<div class="container bg-white border border-200 rounded-3 shadow-sm mt-3" style="--bs-border-color:#e5e7eb;">
    <div class="p-3">
        <div class="row g-3 align-items-end">

            {{-- ---------- Row 1: filter teks (nama, identitas, email) ---------- --}}
            <div class="col-12 col-md-4">
                <label for="fNama" class="form-label small text-secondary mb-1">Nama</label>
                <input id="fNama" type="text" class="form-control" placeholder="Cari nama…">
            </div>

            <div class="col-12 col-md-4">
                <label for="fIdentitas" class="form-label small text-secondary mb-1">Identitas</label>
                <input id="fIdentitas" type="text" class="form-control" placeholder="Cari identitas…">
            </div>

            <div class="col-12 col-md-4">
                <label for="fEmail" class="form-label small text-secondary mb-1">Email</label>
                <input id="fEmail" type="text" class="form-control" placeholder="Cari email…">
            </div>

            {{-- ---------- Row 2: filter select (role global, kategori, status) ---------- --}}
            <div class="col-12 col-md-4">
                <label for="fRole" class="form-label small text-secondary mb-1">Role Global</label>
                {{-- Select multiple: akan digantikan UI kustom (dropdown checklist) oleh JS --}}
                <select id="fRole" class="form-select" multiple data-placeholder="— Semua Role Global —">
                    @foreach ($roles as $r)
                    <option value="{{ $r->name }}">{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label for="fCategory" class="form-label small text-secondary mb-1">Kategori</label>
                <select id="fCategory" class="form-select">
                    <option value="">— Semua Kategori —</option>
                    @foreach ($categories as $c)
                    <option value="{{ $c }}">{{ ucfirst($c) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label for="fStatus" class="form-label small text-secondary mb-1">Status</label>
                <select id="fStatus" class="form-select">
                    <option value="">— Semua Status —</option>
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>

            {{-- ---------- Row 3: filter unit & role unit + tombol reset ---------- --}}
            @isset($units)
            <div class="col-12 col-md-4">
                <label for="fUnit" class="form-label small text-secondary mb-1">Unit Kerja</label>
                <select id="fUnit" class="form-select">
                    <option value="">— Semua Unit —</option>
                    @foreach ($units as $u)
                    <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                    @endforeach
                </select>
            </div>
            @endisset

            <div class="col-12 col-md-4">
                <label for="fUnitRole" class="form-label small text-secondary mb-1">Role Unit</label>
                <select id="fUnitRole" class="form-select">
                    <option value="">— Semua Role Unit —</option>
                    @foreach ($roles as $r)
                    <option value="{{ $r->name }}">{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4">
                {{-- Label invisible untuk menjaga alignment tombol dengan input di atas --}}
                <label class="form-label small invisible">_</label>
                <button id="btnResetFilter" type="button" class="btn btn-outline-primary">Reset Filter</button>
            </div>

        </div>
    </div>
</div>

{{-- TABEL DATA USER --}}
<div class="container bg-white border border-200 rounded-3 shadow-sm mt-3" style="--bs-border-color:#e5e7eb;">

    {{-- Empty State --}}
    <div id="emptyState" class="text-center py-5 d-none">
        <div class="mb-2"><i class="bi bi-people" style="font-size:42px; opacity:.3;"></i></div>
        <h6 class="fw-semibold mb-1" style="color:#111827;">Data User Tersebut Tidak Ada</h6>
    </div>

    {{-- Aksi atas tabel: tombol tambah + global search di header tabel --}}
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-2 mt-3 px-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
            <i class="bi bi-plus-circle me-1"></i> Tambah User
        </button>
        <div class="flex-grow-1 " style="max-width:520px">
            <div class="input-group">
                <span class="input-group-text bg-light border-0">
                    <i class="bi bi-search text-secondary"></i>
                </span>
                <input id="globalSearch" type="text" class="form-control border-0 bg-light"
                    placeholder="Cari User (nama, email, dll.)" autocomplete="off">
            </div>
        </div>
    </div>

    {{-- Tabel DataTables + wrapper responsif --}}
    <div class="table-responsive" id="tableWrap">
        <table id="usersTable" class="table table-hover align-middle table-border mb-0 px-2">
            <thead class="text-secondary small">
                <tr class="text-uppercase align-middle">
                    {{-- Kolom # : ikon expand/collapse child row --}}
                    <th>#</th>
                    <th style="width:6%">No</th>
                    <th style="width:20%">Nama</th>
                    <th style="width:20%">Email</th>
                    <th style="width:20%">Roles (Global)</th>
                    <th style="width:20%">Roles (Unit)</th>
                    <th style="width:8%" class="text-center">Aksi Roles Unit</th>
                    <th style="width:8%" class="text-center">Status</th>
                    <th style="width:8%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- MODAL PARTIALS --}}
@include('users.modal-create', ['roles' => $roles, 'categories' => $categories])
@include('users.modal-edit', ['roles' => $roles, 'categories' => $categories])
@include('users.modal-delete')
@include('users.modal-edit-unit-roles')
@include('users.modal-delete-unit-roles')

<style>
    /* ---- 5.1 Konsistensi info/paginate DataTables ---- */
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

    table.dataTable>thead>tr>th {
        border-bottom: 0;
        background: #f8fafc
    }

    table.dataTable.table-bordered>:not(caption)>*>* {
        border-color: #eef2f7
    }

    #usersTable tbody tr:hover {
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

    #usersTable {
        width: 100% !important;
        table-layout: auto
    }

    div.dataTables_processing {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important
    }

    /* ---- 5.2 Tombol close kecil pada chip role unit ---- */
    .btn-close-xs {
        color: #dc3545;
        text-decoration: none;
        opacity: .7;
        font-weight: bold;
        line-height: 1;
        vertical-align: middle
    }

    .btn-close-xs:hover {
        opacity: 1;
        transform: scale(1.2)
    }

    /* ---- 5.3 Kolom kontrol expand + warna saat terbuka ---- */
    td.details-control {
        width: 36px;
        cursor: pointer;
    }

    td.details-control i {
        font-size: 1.05rem;
        color: #6b7280;
    }

    tr.shown td.details-control i {
        color: #0d6efd;
    }

    /* ---- 5.4 Aksen kiri child row ---- */
    .child-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #0d6efd;
        border-top-left-radius: .5rem;
        border-bottom-left-radius: .5rem;
    }

    /* ---- 5.5 Tabel child dua kolom (label/value) ---- */
    .child-two-col th {
        width: 240px;
        text-transform: uppercase;
        color: #6b7280;
        font-weight: 600;
        letter-spacing: .02em;
        white-space: nowrap;
        vertical-align: top;
    }

    .child-two-col td {
        color: #111827;
    }

    .child-two-col tbody tr+tr th,
    .child-two-col tbody tr+tr td {
        border-top: 1px solid #eef2f7;
        padding-top: .6rem;
    }

    /* ---- 5.6 Perkecil font child row ---- */
    .table+.child .rounded-3,
    .child-card,
    .small {
        font-size: .8125rem;
    }

    /* ≈13px */

    /* ---- 5.7 Spasi definisi list pada child ---- */
    dl.row>dt,
    dl.row>dd {
        padding-top: .35rem;
        padding-bottom: .35rem;
    }

    dl.row>dt+dd {
        border-top: 1px solid #eef2f7;
    }

    dl.row>dt:first-of-type+dd {
        border-top: 0;
    }

    .child .badge,
    .child-card .badge {
        font-size: .70rem;
        padding: .15rem .35rem;
    }

    /* ---- 5.8 Responsif label/value di layar kecil ---- */
    @media (max-width: 576px) {
        .child-two-col th {
            width: 160px;
        }
    }

    /* ---- 5.9 UI filter Role Global (tanpa Select2) ---- */
    .role-filter-wrap .btn-role {
        border: 1px solid #e5e7eb;
        background: #fff;
        text-align: left;
        min-height: 38px;
        /* setara tinggi form-control */
    }

    .role-filter-wrap .btn-role:focus {
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
        border-color: #bfdbfe;
    }

    .role-filter-menu {
        width: 100%;
        max-height: 320px;
        overflow: auto;
    }

    .role-filter-menu .form-check {
        padding: .25rem .5rem;
    }

    /* Chip ringkas untuk label role terpilih pada tombol */
    .role-chip {
        display: inline-flex;
        align-items: center;
        gap: .25rem;
        padding: .15rem .4rem;
        border-radius: .4rem;
        font-size: 12px;
        font-weight: 600;
        background: #eef2ff;
        color: #4338ca;
        border: 1px solid #c7d2fe;
    }

    .role-chip .x {
        font-size: 14px;
        line-height: 1;
        opacity: .8;
        cursor: pointer;
    }

    .role-chip .x:hover {
        opacity: 1;
        transform: scale(1.1);
    }

    /* Pastikan dropdown tidak ketutup layout container */
    .role-filter-wrap .dropdown-menu {
        inset: auto !important;
        transform: none !important;
        margin-top: .25rem;
        width: 100%;
    }

    .role-filter-wrap .dropdown-toggle::after {
        display: none !important;
    }
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js"></script>
<script>
    /* escapeHtml: amankan teks yang ditampilkan supaya tidak injeksi HTML/script.*/
    function escapeHtml(str) {
        if (str === undefined || str === null) return '';
        return String(str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    /* TEMPLATE CHILD ROW (DETAIL USER) */
    function formatChildRow(row) {
        const rolesGlobal = row.roles_formatted ||
            '<span class="badge bg-secondary-subtle text-secondary-emphasis">N/A</span>';
        const rolesUnit = row.unit_roles_formatted ||
            '<span class="badge bg-secondary-subtle text-secondary-emphasis">N/A</span>';
        const statusHtml = row.status_formatted || (
            String(row.status) === '1' ?
            '<span class="badge bg-success-subtle text-success-emphasis">Aktif</span>' :
            '<span class="badge bg-danger-subtle text-danger-emphasis">Nonaktif</span>'
        );

        // Struktur: definition list untuk layout label-value yang rapi
        return `
        <div class="rounded-3 border shadow-sm bg-body-tertiary p-3 position-relative small child-card">
            <dl class="row mb-0">
            <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
                <i class="bi bi-mortarboard text-primary me-2"></i>Category
            </dt>
            <dd class="col-12 col-sm-9 col-md-10 mb-2 text-dark">
                ${escapeHtml(row.category ?? '-')}
            </dd>

            <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
                <i class="bi bi-credit-card-2-front text-primary me-2"></i>Identitas
            </dt>
            <dd class="col-12 col-sm-9 col-md-10 mb-2 text-dark">
                ${escapeHtml(row.identitas ?? '-')}
            </dd>

            <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
                <i class="bi bi-shield-check text-primary me-2"></i>Roles (Global)
            </dt>
            <dd class="col-12 col-sm-9 col-md-10 mb-2">
                <div class="d-flex flex-wrap gap-1">${rolesGlobal}</div>
            </dd>

            <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
                <i class="bi bi-diagram-3 text-primary me-2"></i>Roles (Unit)
            </dt>
            <dd class="col-12 col-sm-9 col-md-10 mb-2">
                <div class="d-flex flex-wrap gap-1">${rolesUnit}</div>
            </dd>

            <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
                <i class="bi bi-toggle2-on text-primary me-2"></i>Status
            </dt>
            <dd class="col-12 col-sm-9 col-md-10 mb-0">
                ${statusHtml}
            </dd>
            </dl>
        </div>
        `;
    }

    /* HAPUS CHIP ROLE-UNIT DARI CHILD ROW */
    function confirmDeleteUnitRole(el) {
        const url = $(el).data('url');
        const roleName = $(el).data('role-name');
        const unitName = $(el).data('unit-name');
        const userName = $(el).data('user-name');

        if (confirm(`Hapus role '${roleName}' di unit '${unitName}' untuk user '${userName}'?`)) {
            $.ajax({
                url: url,
                method: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    $('#usersTable').DataTable().ajax.reload(null,
                        false); // Refresh tabel tanpa reset paging
                },
                error: function(xhr) {
                    alert('Gagal menghapus role.');
                    console.error('Error:', xhr.responseText);
                }
            });
        }
    }


    /*  UI FILTER ROLE GLOBAL (CUSTOM) */
    function buildRoleFilterUI() {
        const $select = $('#fRole');
        if (!$select.length) return;

        // Simpan pilihan awal (jika ada di server)
        const selected = new Set([...($select.val() || [])]);
        // Sembunyikan select asli — UI diganti dropdown custom
        $select.addClass('d-none');

        // Rangka wrapper dropdown
        const $wrap = $('<div class="role-filter-wrap dropdown"></div>');
        const $btn = $(`
        <button class="btn btn-role w-100 dropdown-toggle d-flex align-items-center justify-content-between"
                type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="label flex-grow-1 text-truncate">— Semua Role Global —</span>
            <i class="bi bi-chevron-down ms-2"></i>
        </button>
        `);
        const id = 'roleFilterMenu';
        const $menu = $(`<div class="dropdown-menu p-2 shadow-sm" id="${id}"></div>`);

        // (Opsional) Kotak pencarian - dihapus pada versi ini (kosong),
        // kalau perlu aktifkan kembali sesuai kebutuhan.
        const $search = $(``);

        // Checkbox "Pilih semua" untuk subset yang tampil.
        const $selectAll = $(`
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" id="roleAll">
            <label class="form-check-label small" for="roleAll">Pilih semua</label>
        </div>
        `);

        // Container list item role
        const $list = $(`<div class="role-filter-menu"></div>`);

        // Ambil semua opsi dari <option>
        const options = [];
        $select.find('option').each(function() {
            const val = $(this).attr('value');
            const text = $(this).text();
            options.push({
                val,
                text
            });
        });

        // Render daftar role (dengan filter teks jika aktif)
        function renderList(filterText = '') {
            $list.empty();
            const ft = filterText.trim().toLowerCase();
            const filtered = ft ? options.filter(o => o.text.toLowerCase().includes(ft)) : options;

            filtered.forEach(o => {
                const checked = selected.has(o.val) ? 'checked' : '';
                $list.append(`
                    <div class="form-check">
                        <input class="form-check-input role-item" type="checkbox" id="role-${o.val}"
                            value="${escapeHtml(o.val)}" ${checked}>
                        <label class="form-check-label" for="role-${o.val}">${escapeHtml(o.text)}</label>
                    </div>
                `);
            });

            // Sinkron state "Pilih semua" untuk subset yang sedang tampil
            const allShownChecked = filtered.length > 0 && filtered.every(o => selected.has(o.val));
            $('#roleAll').prop('checked', allShownChecked);
        }

        // Tulis balik pilihan ke <select multiple> (agar terbaca DataTables)
        function syncBackToSelect() {
            $select.val([...selected]);
            $select.trigger('change'); // penting: memicu reload DataTables
        }

        // Label tombol berupa chip max 3 item + penanda “+N”
        function renderButtonLabel() {
            const arr = [...selected].map(v => {
                const o = options.find(x => x.val === v);
                return o ? o.text : v;
            });

            if (arr.length === 0) {
                $btn.find('.label').html('— Semua Role —');
                return;
            }
            const max = 3;
            const chips = arr.slice(0, max).map(txt =>
                `<span class="role-chip">${escapeHtml(txt)}</span>`
            ).join(' ');
            const more = arr.length > max ? ` <span class="text-secondary small">+${arr.length - max}</span>` : '';
            $btn.find('.label').html(chips + more);
        }

        // Rakit & pasang ke DOM
        $menu.append($search).append($selectAll).append($list);
        $wrap.append($btn).append($menu);
        $select.after($wrap);

        // Render awal
        renderList();
        renderButtonLabel();

        // Event: perubahan item role checklist
        $menu.on('change', '.role-item', function() {
            const v = this.value;
            if (this.checked) selected.add(v);
            else selected.delete(v);
            renderButtonLabel();
            syncBackToSelect();

            // Sinkron state "Pilih semua" untuk subset visible
            const ft = ''; // karena search dimatikan
            const subset = options;
            const allShownChecked = subset.length > 0 && subset.every(o => selected.has(o.val));
            $('#roleAll').prop('checked', allShownChecked);
        });

        // Event: pilih semua / batal semua (subset visible)
        $menu.on('change', '#roleAll', function() {
            const subset = options;
            if (this.checked) subset.forEach(o => selected.add(o.val));
            else subset.forEach(o => selected.delete(o.val));
            renderList('');
            renderButtonLabel();
            syncBackToSelect();
        });

        // Kembalikan API reset untuk tombol "Reset Filter"
        return {
            reset() {
                selected.clear();
                renderList('');
                renderButtonLabel();
                syncBackToSelect();
            }
        };
    }

    /* INISIALISASI HALAMAN (jQuery ready) */
    $(function() {
        // Buat komponen Role Filter custom & ambil API reset-nya
        const roleFilterAPI = buildRoleFilterUI();

        // Inisialisasi DataTables (server-side)
        const dt = $('#usersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('users.index') }}",
                // Kirim semua nilai filter ke server
                data: d => {
                    d.fNama = $('#fNama').val();
                    d.fIdentitas = $('#fIdentitas').val();
                    d.fEmail = $('#fEmail').val();
                    d.fRole = $('#fRole').val(); // dari <select> yang disinkron UI custom
                    d.fCategory = $('#fCategory').val();
                    d.fStatus = $('#fStatus').val();
                    if ($('#fUnit').length) d.fUnit = $('#fUnit').val();
                    d.fUnitRole = $('#fUnitRole').val();
                }
            },
            order: [
                [2, 'asc']
            ], // Default urut Nama ASC
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            columns: [
                // 0) Kolom control (ikon expand/collapse child row)
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'details-control text-center align-middle',
                    defaultContent: '<i class="bi bi-plus-square toggle-details" role="button" aria-label="Detail"></i>'
                },
                // 1) Index (otomatis dari DataTables)
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                // 2) Nama
                {
                    data: 'name',
                    name: 'name'
                },
                // 3) Email
                {
                    data: 'email',
                    name: 'email'
                },
                // 4) Roles (Global) – sudah diformat HTML dari server
                {
                    data: 'roles_formatted',
                    name: 'roles.name',
                    orderable: false,
                    searchable: false
                },
                // 5) Roles (Unit) – sudah diformat HTML dari server
                {
                    data: 'unit_roles_formatted',
                    name: 'roleUnitAssignments.unit.nama_unit',
                    orderable: false,
                    searchable: false
                },
                // 6) Aksi Roles Unit – tombol untuk edit role unit per user
                {
                    data: 'action_unit_roles',
                    name: 'action_unit_roles',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
                // 7) Status – badge aktif/nonaktif
                {
                    data: 'status_formatted',
                    name: 'status',
                    searchable: false
                },
                // 8) Aksi – tombol edit/delete global
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
            ],
            language: {
                emptyTable: "Tidak ada data user.",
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
            // 11.3 DOM layout kustom: table + footer (length, info, paginate)
            dom: "<'position-relative'rt>" +
                "<'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'" +
                "<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",
            // 11.4 Beautify komponen length/info/paginate setiap draw
            drawCallback: function() {
                const $lenWrap = $('div.dataTables_length');
                const $select = $lenWrap.find('select');
                const $label = $lenWrap.find('label');

                // Bersihkan teks default "Show x entries"
                $label.contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();

                // Tambahkan gaya bootstrap-ish yang konsisten
                $lenWrap.addClass('d-flex align-items-center m-0');
                $label.addClass('mb-0 d-flex align-items-center gap-2');
                $select.addClass(
                        'px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                    .css({
                        borderColor: '#e5e7eb'
                    }).removeClass('form-select');

                $('div.dataTables_info').addClass(
                    'm-0 text-secondary small fw-semibold d-flex align-items-center');

                // Pagination: angka dibuat chip, tombol prev/next jadi bulat
                const $p = $('div.dataTables_paginate'),
                    $all = $p.find('a'),
                    $nums = $all.not('.previous,.next');
                $p.addClass('d-flex align-items-center justify-content-end gap-1');
                $nums.addClass(
                        'px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                    .removeClass('paginate_button');
                $p.find('a.current').addClass(
                    'px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');
                $p.find('.previous').text('‹').addClass(
                    'px-2 py-1 mx-1 rounded-circle bg-white text-body').css({
                    borderColor: '#e5e7eb'
                });
                $p.find('.next').text('›').addClass(
                    'px-2 py-1 mx-1 rounded-circle bg-white text-body').css({
                    borderColor: '#e5e7eb'
                });
                $p.find('a.disabled').addClass('opacity-50');
            }
        });

        // Toggle child row saat kolom kontrol diklik
        $('#usersTable tbody').on('click', 'td.details-control', function() {
            const tr = $(this).closest('tr');
            const row = dt.row(tr);
            const $icon = $(this).find('i.toggle-details');

            if (row.child.isShown()) {
                // Tutup child
                row.child.hide();
                tr.removeClass('shown');
                $icon.removeClass('bi-dash-square').addClass('bi-plus-square');
            } else {
                // Buka child (render via formatChildRow)
                row.child(formatChildRow(row.data()), 'bg-transparent').show();
                tr.addClass('shown');
                $icon.removeClass('bi-plus-square').addClass('bi-dash-square');
            }
        });

        // Global search (debounced)
        let t;
        $('#globalSearch').on('input', function(e) {
            clearTimeout(t);
            const v = e.target.value;
            t = setTimeout(() => dt.search(v).draw(), 250);
        });

        // Perubahan filter memicu reload DataTables (debounce untuk teks)
        const reloadDebounced = _.debounce(() => dt.ajax.reload(), 400);
        $('#fNama, #fIdentitas, #fEmail').on('keyup', reloadDebounced);
        $('#fCategory, #fStatus, #fUnitRole').on('change', () => dt.ajax.reload());
        if ($('#fUnit').length) $('#fUnit').on('change', () => dt.ajax.reload());
        // Penting: UI custom role sudah memanggil $select.trigger('change') -> reload di bawah
        $('#fRole').on('change', () => dt.ajax.reload());

        // Tombol Reset Filter: kosongkan semua input & panggil API reset role
        $('#btnResetFilter').on('click', () => {
            $('#fNama, #fIdentitas, #fEmail').val('');
            $('#fCategory, #fStatus, #fUnitRole').val('');
            if ($('#fUnit').length) $('#fUnit').val('');
            if (roleFilterAPI) roleFilterAPI.reset(); // kosongkan pilihan role global
            dt.ajax.reload();
        });

        // Tampilkan/hilangkan empty state sesuai ada/tidaknya data
        dt.on('draw', function() {
            const hasData = dt.rows({
                filter: 'applied'
            }).data().length > 0;
            document.getElementById('emptyState').classList.toggle('d-none', hasData);
            document.getElementById('tableWrap').classList.toggle('d-none', !hasData);
        });

        // Modal Edit (global user)
        $('#usersTable tbody').on('click', '.btn-edit', function() {
            const url = $(this).data('url');
            $.get(url, res => {
                const $modal = $('#modalEdit'),
                    $form = $('#editForm');

                // Set action form ke endpoint update user
                $form.attr('action', `{{ url('users') }}/${res.id}`);

                // Prefill nilai-nilai form
                $modal.find('#editName').val(res.name);
                $modal.find('#editUsername').val(res.username);
                $modal.find('#editEmail').val(res.email);
                $modal.find('#editCategory').val(res.category ?? '');
                $modal.find('#editIdentitas').val(res.identitas ?? '');
                $modal.find('#editStatus').val(String(res.status));

                // Checklist role global
                $form.find('input[name="roles[]"]').prop('checked', false);
                (res.roles ?? []).forEach(r => {
                    $form.find(`input[name="roles[]"][value="${r}"]`).prop('checked',
                        true);
                });

                $modal.modal('show');
            }).fail(() => alert('Gagal memuat data user.'));
        });

        // Modal Delete (global user)
        $('#confirmDeleteModal').on('show.bs.modal', function(e) {
            const btn = $(e.relatedTarget);
            $(this).find('#deleteForm').attr('action', btn.data('action'));
            $(this).find('.delete-target').html(`user <strong>${btn.data('name')}</strong>`);
        });

        // Modal Edit Roles per Unit
        let allUnits = [],
            allRoles = [],
            currentAssignments = {};
        $('#usersTable tbody').on('click', '.btn-edit-unit-roles', function() {
            const userName = $(this).data('user-name');
            const userId = $(this).data('user-id');
            const url = $(this).data('url');
            const updateUrl = "{{ url('users') }}/" + userId + "/assignments";

            $('#userNameInModal').text(userName);
            $('#formEditUnitRoles').attr('action', updateUrl);

            $.get(url, function(data) {
                allUnits = data.units;
                allRoles = data.roles;
                currentAssignments = data.assignments;

                const $pilihUnit = $('#pilihUnit');
                $pilihUnit.empty().append('<option value="">-- Pilih Unit --</option>');
                allUnits.forEach(unit => {
                    $pilihUnit.append(
                        `<option value="${unit.id}">${unit.nama_unit}</option>`);
                });

                $('#rolesChecklistContainer').addClass('d-none');
                $('#btnSimpanUnitRoles').prop('disabled', true);

                $('#modalEditUnitRoles').modal('show');
            }).fail(() => alert('Gagal memuat data.'));
        });

        // 2. Saat sebuah unit dipilih dari dropdown
        $('#pilihUnit').on('change', function() {
            const unitId = $(this).val();
            const $checklistContainer = $('#rolesChecklistContainer');
            const $checklist = $('#rolesChecklist');

            $('#selectedUnitId').val(unitId); // Set nilai untuk hidden input

            if (!unitId) {
                $checklistContainer.addClass('d-none');
                $('#btnSimpanUnitRoles').prop('disabled', true);
                return;
            }

            const assignedRoleIds = (currentAssignments[unitId] || []).map(id => parseInt(id));

            $checklist.empty();
            allRoles.forEach(role => {
                const isChecked = assignedRoleIds.includes(parseInt(role.id)) ? 'checked' : '';
                $checklist.append(`
                    <div class="col">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="roles[]"
                                   id="role-${unitId}-${role.id}" value="${role.id}" ${isChecked}>
                            <label class="form-check-label" for="role-${unitId}-${role.id}">${role.name}</label>
                        </div>
                    </div>
                `);
            });

            $checklistContainer.removeClass('d-none');
            $('#btnSimpanUnitRoles').prop('disabled', false);
        });

        // 3. Saat form di-submit via AJAX
        $('#formEditUnitRoles').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const url = form.attr('action');
            const errorContainer = $('#rolesError');

            // Reset pesan error setiap kali submit
            errorContainer.addClass('d-none').text('');

            // [VALIDASI BARU] Cek apakah ada role yang dicentang
            if (form.find('input[name="roles[]"]:checked').length === 0) {
                errorContainer.text('Anda harus memilih setidaknya satu role.').removeClass('d-none');
                return; // Hentikan proses submit
            }

            $.ajax({
                url: url,
                method: 'PUT',
                data: form.serialize(),
                success: function(response) {
                    $('#modalEditUnitRoles').modal('hide');
                    dt.ajax.reload(null, false);
                    // Tampilkan toast sukses jika ada
                    const toastSuccessEl = document.getElementById('toastSuccess');
                    if (toastSuccessEl) {
                        const toastBody = toastSuccessEl.querySelector('.toast-body');
                        toastBody.innerHTML =
                            `<i class="bi bi-check-circle me-2"></i> ${response.success}`;
                        const toast = new bootstrap.Toast(toastSuccessEl);
                        toast.show();
                    }
                },
                error: function(xhr) {
                    // [ERROR HANDLING BARU] Tampilkan pesan validasi dari server
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        if (errors.roles) {
                            errorContainer.text(errors.roles[0]).removeClass('d-none');
                        }
                    } else {
                        alert(
                            'Gagal memperbarui role unit. Terjadi kesalahan pada server.');
                    }
                    console.error('Error:', xhr.responseText);
                }
            });
        });
    });

    /* Konfirm delete role unit */
    function confirmDeleteUnitRole(element) {
        // Ambil data dari atribut tombol
        const url = element.getAttribute('data-url');
        const roleName = element.getAttribute('data-role-name');
        const unitName = element.getAttribute('data-unit-name');
        const userName = element.getAttribute('data-user-name');

        // Isi data ke dalam modal
        document.getElementById('roleName').textContent = roleName;
        document.getElementById('unitName').textContent = unitName;
        document.getElementById('userName').textContent = userName;
        document.getElementById('formDeleteUnitRole').action = url;

        // Tampilkan modal
        const modal = new bootstrap.Modal(document.getElementById('modalDeleteUnitRole'));
        modal.show();
    }
    /* BOOTSTRAP TOAST (opsional) */
    document.addEventListener('DOMContentLoaded', function() {
        const toastElList = [].slice.call(document.querySelectorAll('.toast'))
        toastElList.map(function(toastEl) {
            const t = new bootstrap.Toast(toastEl, {
                delay: 3000
            })
            t.show()
        })
    })

    // === TAMBAHAN: DELETE USER (AJAX + TOAST) ===
    // ini dipisah supaya tidak mengganggu kode di atas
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
            method: 'POST', // spoof method
            data: $form.serialize() + '&_method=DELETE',
            success: function(resp) {
                $modal.modal('hide');

                // reload datatable tanpa reset halaman
                const dt = $('#usersTable').DataTable();
                dt.ajax.reload(null, false);

                // pakai helper dari partials._toasts (sudah kamu punya)
                if (window.showGlobalToast) {
                    window.showGlobalToast(
                        resp?.success || 'User berhasil dihapus.',
                        'success',
                        3000,
                        'Berhasil!'
                    );
                }
            },
            error: function(xhr) {
                $modal.modal('hide');

                let msg = 'Terjadi kesalahan saat menghapus user.';
                if (xhr.responseJSON?.error) msg = xhr.responseJSON.error;
                else if (xhr.responseJSON?.message) msg = xhr.responseJSON.message;

                if (window.showGlobalToast) {
                    window.showGlobalToast(
                        msg,
                        'danger',
                        3500,
                        'Gagal!'
                    );
                }
                console.error('Delete user error:', xhr.responseText);
            },
            complete: function() {
                // === ✅ Setelah selesai, kembalikan tombol ke semula ===
                $submitBtn.prop('disabled', false).html(originalBtnHtml);
            }
        });
    });

    $.ajaxSetup({
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    });

    /** Util: tampilkan error validasi ke dalam form (bootstrap) */
    function applyValidationErrors($form, errors) {
        // Bersihkan state lama
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').remove();

        if (!errors) return;
        Object.keys(errors).forEach((name) => {
            const messages = errors[name];
            // cari input by name="..."
            const $field = $form.find(`[name="${name}"]`);
            if ($field.length) {
                $field.addClass('is-invalid');
                // sisipkan feedback setelah field
                const $fb = $(`<div class="invalid-feedback">${messages[0]}</div>`);
                if ($field.parent('.input-group').length) {
                    $field.parent('.input-group').after($fb);
                } else {
                    $field.after($fb);
                }
            }
        });
    }

    /** Util: toast global */
    function showToast(msg, type = 'success', title = 'Berhasil!') {
        if (window.showGlobalToast) {
            window.showGlobalToast(msg, type, 3200, title);
        } else {
            // fallback
            alert(msg);
        }
    }

    $(function() {
        const dt = $('#usersTable').DataTable();

        // ---------- CREATE USER (AJAX) ----------
        $(document).on('submit', '#formCreateUser', function(e) {
            e.preventDefault();
            const $form = $(this);
            const action = $form.attr('action') || "{{ route('users.store') }}";
            const $btn = $form.find('button[type="submit"]');
            const oldHtml = $btn.html();

            // reset error
            applyValidationErrors($form, null);

            $btn.prop('disabled', true).html(`<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...`);

            $.ajax({
                url: action,
                method: 'POST',
                data: $form.serialize(),
                success: function(resp) {
                    $('#modalCreate').modal('hide');
                    dt.ajax.reload(null, false);
                    showToast(resp?.success || 'User berhasil dibuat.', 'success', 'Berhasil!');
                    // reset form bila perlu
                    $form[0].reset();
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        applyValidationErrors($form, xhr.responseJSON.errors);
                    } else {
                        const msg = xhr.responseJSON?.message || 'Gagal membuat user.';
                        showToast(msg, 'danger', 'Gagal!');
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).html(oldHtml);
                }
            });
        });

        // ---------- EDIT USER (AJAX) ----------
        $(document).on('submit', '#editForm', function(e) {
            e.preventDefault();
            const $form = $(this);
            const action = $form.attr('action'); // sudah kamu set waktu buka modal edit
            const $btn = $form.find('button[type="submit"]');
            const oldHtml = $btn.html();

            applyValidationErrors($form, null);

            $btn.prop('disabled', true).html(`<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...`);

            $.ajax({
                url: action,
                method: 'POST', // spoof ke PUT
                data: $form.serialize() + '&_method=PUT',
                success: function(resp) {
                    $('#modalEdit').modal('hide');
                    dt.ajax.reload(null, false);
                    showToast(resp?.success || 'Perubahan user tersimpan.', 'success', 'Berhasil!');
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        applyValidationErrors($form, xhr.responseJSON.errors);
                    } else {
                        const msg = xhr.responseJSON?.message || 'Gagal menyimpan perubahan.';
                        showToast(msg, 'danger', 'Gagal!');
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false).html(oldHtml);
                }
            });
        });

        // ---------- DELETE UNIT ROLE (AJAX) ----------
        $(document).on('submit', '#formDeleteUnitRole', function(e) {
            e.preventDefault();
            const $form = $(this);
            const action = $form.attr('action');
            const $btn = $form.find('button[type="submit"]');
            const oldHtml = $btn.html();

            $btn.prop('disabled', true).html(`<span class="spinner-border spinner-border-sm me-1"></span>Menghapus...`);

            $.ajax({
                url: action,
                method: 'POST', // spoof
                data: $form.serialize() + '&_method=DELETE',
                success: function(resp) {
                    $('#modalDeleteUnitRole').modal('hide');
                    dt.ajax.reload(null, false);
                    showToast(resp?.success || 'Role unit berhasil dihapus.', 'success', 'Berhasil!');
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Gagal menghapus role unit.';
                    showToast(msg, 'danger', 'Gagal!');
                },
                complete: function() {
                    $btn.prop('disabled', false).html(oldHtml);
                }
            });
        });
    });
</script>
@endpush