@extends('layouts.app')

@section('page_title', 'Management SDM')
@section('breadcrumb')
<li class="breadcrumb-item">
    {{-- Breadcrumb level-1: kategori halaman --}}
    <a href="#" class="text-decoration-none text-secondary">Master Data</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    {{-- Breadcrumb aktif: judul halaman --}}
    SDM
</li>
@endsection

@section('content')
<div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

    {{-- Header aksi: info last-sync + tombol sync + global search --}}
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
        <div class="d-flex align-items-center gap-3">
            {{-- Info kapan terakhir sinkronisasi --}}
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

            {{-- Tombol sinkronisasi (placeholder/coming soon) --}}
            <button id="btnSync" class="btn btn-primary" type="button" title="Sinkronisasi SDM (coming soon)">
                <i class="bi bi-arrow-repeat me-1"></i> Sinkronisasi
            </button>
        </div>

        {{-- Pencarian global (mengikat ke DataTables search) --}}
        <div class="flex-grow-1" style="max-width:520px">
            <div class="input-group">
                <span class="input-group-text bg-light border-0">
                    <i class="bi bi-search text-secondary"></i>
                </span>
                <input id="globalSearch" type="text" class="form-control border-0 bg-light"
                    placeholder="Cari " autocomplete="off">
            </div>
        </div>
    </div>

    {{-- Empty State: muncul saat tidak ada data --}}
    <div id="emptyState" class="text-center py-5 d-none">
        <div class="mb-2"><i class="bi bi-people" style="font-size:42px; opacity:.3;"></i></div>
        <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada data SDM</h6>
        <p class="text-secondary mb-0">Silakan lakukan sinkronisasi untuk memuat data dari sistem pusat.</p>
    </div>

    {{-- Tabel utama (server-side DataTables) --}}
    <div class="table-responsive" id="tableWrap">
        <table id="sdmTable" class="table table-hover align-middle mb-0 px-2">
            <thead class="text-secondary">
                <tr class="text-uppercase align-middle">
                    {{-- Kolom # untuk toggle child-row/detail --}}
                    <th style="width:36px" class="text-center py-3">#</th>
                    {{-- Nama SDM (kolom utama untuk pengurutan) --}}
                    <th style="width:28%" class="py-3">Nama</th>
                    {{-- Nomor identitas (NIP/NIR) --}}
                    <th style="width:27%" class="py-3">Email</th>
                    {{-- Master unit/instansi tempat SDM berada --}}
                    <th style="width:27%" class="py-3">Master Unit</th>
                    {{-- Status aktif SDM (badge hijau/merah) --}}
                    <th style="width:12%" class="py-3">Status Aktif</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</div>
@endsection

@push('styles')
<style>
    /* 🔧 Konsistensi UI dengan halaman Permission/Users */
    .dataTables_wrapper .dataTables_info {
        padding-top: 0 !important;
        margin: 0 !important;
    }

    /* 🔧 Tata letak dropdown page length */
    .dataTables_length label {
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    /* 🔧 Spasi pagination */
    .dataTables_wrapper .dataTables_paginate {
        padding-top: .25rem;
    }

    /* 🧾 Header tabel lebih kontras & tanpa border bawah */
    table.dataTable>thead>tr>th {
        border-bottom: 0;
        background: #f8fafc;
    }

    /* 🧱 Warna border tabel lebih lembut */
    table.dataTable.table-bordered>:not(caption)>*>* {
        border-color: #eef2f7;
    }

    /* ✨ Efek hover baris */
    #sdmTable tbody tr:hover {
        background-color: #fafcff;
    }

    /* 🔎 Placeholder input lebih halus */
    .input-group .form-control::placeholder {
        color: #9aa3af;
    }

    /* 🧰 Hindari overflow scroll wrapper DT */
    .dataTables_wrapper .dataTables_scroll {
        overflow: hidden !important;
    }

    /* 📐 Lebar tabel penuh + layout otomatis */
    #sdmTable {
        width: 100% !important;
        table-layout: auto;
    }

    /* ⏳ Hilangkan dekorasi default loading DataTables */
    div.dataTables_processing {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }

    /* ▶️ Kolom ikon toggle child row (detail) */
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

    /* 🧩 Kartu child detail di bawah baris */
    .child-card {
        position: relative;
        background: #f8fafc;
    }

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

    /* 🏷️ Layout label–value (dl.row) */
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

    /* 🪪 Ukuran badge di child detail */
    .child-card .badge {
        font-size: .70rem;
        padding: .15rem .35rem;
    }

    /* 🔤 Small text utility */
    .small {
        font-size: .8125rem;
    }
</style>
@endpush

@push('scripts')
<script>
    (function() {
        /* UTILITIES */
        function escapeHtml(str) {
            if (str === undefined || str === null) return '';
            return String(str)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        /* RENDER CHILD ROW */
        function formatChildRow(row) {
            const induk = row.nomor_induk || '-';
            const nik = row.nik || '-';
            const jk = row.jk || '-';
            const hp = row.hp || '-';
            const jenis = row.jenis || '-';

            // Badge status SDM jika tersedia
            const sdmBadge = row.status_sdm_nama ?
                `<span class="badge bg-secondary-subtle text-secondary-emphasis">${escapeHtml(row.status_sdm_nama)}</span>` :
                `<span class="badge bg-secondary-subtle text-secondary-emphasis">N/A</span>`;

            // Kartu detail (dipasang sebagai child row)
            return `
      <div class="rounded-3 border shadow-sm bg-body-tertiary p-3 position-relative small child-card">
        <dl class="row mb-0">
          <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
            <i class="bi bi-person-badge text-primary me-2"></i>Nomor Induk
          </dt>
          <dd class="col-12 col-sm-9 col-md-10 mb-2 text-dark">${escapeHtml(induk)}</dd>

          <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
            <i class="bi bi-card-heading text-primary me-2"></i>NIP/NIR
            </dt>
            <dd class="col-12 col-sm-9 col-md-10 mb-2 text-dark">${escapeHtml(row.nip_nir || '-')}</dd>


          <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
            <i class="bi bi-person-vcard text-primary me-2"></i>NIK
          </dt>
          <dd class="col-12 col-sm-9 col-md-10 mb-2 text-dark">${escapeHtml(nik)}</dd>

          <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
            <i class="bi bi-gender-ambiguous text-primary me-2"></i>Jenis Kelamin
          </dt>
          <dd class="col-12 col-sm-9 col-md-10 mb-2 text-dark">${escapeHtml(jk)}</dd>

          <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
            <i class="bi bi-telephone text-primary me-2"></i>No HP
          </dt>
          <dd class="col-12 col-sm-9 col-md-10 mb-2 text-dark">${escapeHtml(hp)}</dd>

          <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
          <i class="bi bi-tags text-primary me-2"></i>Jenis
        </dt>
        <dd class="col-12 col-sm-9 col-md-10 mb-2 text-dark">${escapeHtml(jenis)}</dd>

          <dt class="col-12 col-sm-3 col-md-2 text-uppercase text-secondary fw-semibold">
            <i class="bi bi-patch-check text-primary me-2"></i>Status SDM
          </dt>
          <dd class="col-12 col-sm-9 col-md-10 mb-0">${sdmBadge}</dd>
        </dl>
      </div>`;
        }

        /* INIT DATATABLES */
        const dt = $('#sdmTable').DataTable({
            processing: true, // tampilkan indikator proses
            serverSide: true, // mode server-side
            ajax: { // sumber data via route index
                url: "{{ route('master.sdm.index') }}",
                type: "GET",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                // Kirim nilai pencarian global sebagai parameter tambahan
                data: d => {
                    d.fCari = document.getElementById('globalSearch')?.value || ''
                }
            },
            // Urut default: kolom nama (index 2)
            order: [
                [2, 'asc']
            ],
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],

            // Definisi kolom (urut: #, photo, nama, nip_nir, unit, status)
            columns: [{ // ▶️ Kolom toggle child (ikon plus/minus)
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'details-control text-center align-middle',
                    defaultContent: '<i class="bi bi-plus-square toggle-details" role="button" aria-label="Detail"></i>'
                },
                { // 👤 Nama
                    data: 'nama',
                    name: 'nama'
                },
                { // 📧 Email
                    data: 'email',
                    name: 'email'
                },
                { // 🏢 Master Unit
                    data: 'master_unit_nama',
                    name: 'unit.nama_unit'
                },
                { // ✅/❌ Status aktif (ditampilkan sebagai badge)
                    data: 'status_aktif_nama',
                    name: 'status_aktif_nama',
                    searchable: false,
                    render: function(data) {
                        const isAktif = String(data || '').toLowerCase() === 'aktif';
                        return isAktif ?
                            '<span class="badge bg-success-subtle text-success-emphasis">Aktif</span>' :
                            `<span class="badge bg-danger-subtle text-danger-emphasis">${escapeHtml(data||'Nonaktif')}</span>`;
                    }
                },
            ],

            // 🔤 Terjemahan label UI DataTables
            language: {
                emptyTable: "Tidak ada data SDM.",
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

            // 🧩 Struktur DOM (rt + footer custom)
            dom: "<'position-relative'rt>" +
                "<'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'" +
                "<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",

            // 🎨 Styling ulang komponen DataTables setelah draw
            drawCallback: function() {
                const $lenWrap = $('div.dataTables_length');
                const $select = $lenWrap.find('select');
                const $label = $lenWrap.find('label');

                // Bersihkan text label bawaan agar rapih
                $label.contents().filter(function() {
                    return this.nodeType === 3
                }).remove();

                // Gaya dropdown page length
                $lenWrap.addClass('d-flex align-items-center m-0');
                $label.addClass('mb-0 d-flex align-items-center gap-2');
                $select
                    .addClass('px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                    .css({
                        borderColor: '#e5e7eb'
                    })
                    .removeClass('form-select');

                // Gaya info jumlah data
                $('div.dataTables_info').addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');

                // Gaya pagination
                const $p = $('div.dataTables_paginate'),
                    $all = $p.find('a'),
                    $nums = $all.not('.previous,.next');
                $p.addClass('d-flex align-items-center justify-content-end gap-1');
                $nums.addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent').removeClass('paginate_button');
                $p.find('a.current').addClass('px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');
                $p.find('.previous').text('‹').addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body').css({
                    borderColor: '#e5e7eb'
                });
                $p.find('.next').text('›').addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body').css({
                    borderColor: '#e5e7eb'
                });
                $p.find('a.disabled').addClass('opacity-50');
            }
        });

        /* =========================
         * 🔀 TOGGLE CHILD ROW
         *  - Klik ikon plus/minus untuk buka/tutup detail
         * ========================= */
        $('#sdmTable tbody').on('click', 'td.details-control', function() {
            const tr = $(this).closest('tr');
            const row = dt.row(tr);
            const $ico = $(this).find('i.toggle-details');

            if (row.child.isShown()) {
                // Tutup detail
                row.child.hide();
                tr.removeClass('shown');
                $ico.removeClass('bi-dash-square').addClass('bi-plus-square');
            } else {
                // Buka detail
                row.child(formatChildRow(row.data()), 'bg-transparent').show();
                tr.addClass('shown');
                $ico.removeClass('bi-plus-square').addClass('bi-dash-square');
            }
        });

        /* PENCARIAN GLOBAL (debounce) */
        const input = document.getElementById('globalSearch');
        if (input) {
            let t;
            input.addEventListener('input', e => {
                clearTimeout(t);
                t = setTimeout(() => dt.search(e.target.value).draw(), 250);
            });
        }

        /* EMPTY STATE TOGGLER */
        dt.on('draw', function() {
            const hasData = dt.rows({
                filter: 'applied'
            }).data().length > 0;
            document.getElementById('emptyState').classList.toggle('d-none', hasData);
            document.getElementById('tableWrap').classList.toggle('d-none', !hasData);
        });

        /* TOMBOL SINKRONISASI (placeholder) */
        document.getElementById('btnSync')?.addEventListener('click', function() {
            alert('Fitur sinkronisasi akan tersedia segera.');
        });
    })();
</script>
@endpush