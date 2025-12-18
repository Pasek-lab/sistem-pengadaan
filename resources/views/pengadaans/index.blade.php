@extends('layouts.app')
@section('page_title', 'Data Pengadaan')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="#" class="text-decoration-none text-secondary">Pengadaan</a>
    </li>
    <li class="breadcrumb-item active text-black" aria-current="page">
        Daftar Pengadaan
    </li>
@endsection

@section('content')
    @include('partials._toasts')

    <div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">

        {{-- Header + Aksi (disamakan dengan halaman Permission) --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
            @if($isLembaga)
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreatePengadaan">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Pengadaan
                </button>
            @endif
            <div class="flex-grow-1" style="max-width:520px">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">
                        <i class="bi bi-search text-secondary"></i>
                    </span>
                    <input id="globalSearchPengadaan" type="text" class="form-control border-0 bg-light"
                           placeholder="Cari Pengadaan" autocomplete="off">
                </div>
            </div>
        </div>

        {{-- Empty State (disamakan style dengan patokan) --}}
        <div id="emptyStatePengadaan" class="text-center py-5 d-none">
            <div class="mb-2">
                <i class="bi bi-bag-check" style="font-size:42px; opacity:.3;"></i>
            </div>
            <h6 class="fw-semibold mb-1" style="color:#111827;">Belum ada pengadaan</h6>
            <p class="text-secondary mb-3">Silakan tambah pengadaan baru.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreatePengadaan">
                <i class="bi bi-plus-circle me-1"></i> Tambah Pengadaan
            </button>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive" id="tableWrapPengadaan">
            <table id="pengadaanTable" class="table table-hover align-middle mb-0 px-2" style="width:100%">
                <thead class="text-secondary small">
                    <tr class="text-uppercase">
                        {{-- Kolom kontrol child row --}}
                        <th style="width:2%"></th>
                        <th style="width:5%">No</th>
                        <th style="width:35%">Identifikasi Kebutuhan</th>
                        <th style="width:30%">Cara Pengadaan</th>
                        <th style="width:10%" class="text-center">File BAST</th>
                        <th style="width:10%" class="text-center">Status</th>
                        <th style="width:10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    @include('pengadaans.modal-create')
    @include('pengadaans.modal-edit')
    @include('pengadaans.modal-delete')
    @include('pengadaans.modal-update-status')
    @include('pengadaans.modal-berkas-vendor')
    @include('pengadaans.modal-pilih-pemenang')
@endsection

@push('styles')
<style>
    /* ====== GAYA DATATABLE GLOBAL (disamakan dengan halaman Permission) ====== */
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

    table.dataTable > thead > tr > th {
        border-bottom: 0;
        background: #f8fafc;
    }

    table.dataTable.table-bordered>:not(caption)>*>* {
        border-color: #eef2f7;
    }

    #pengadaanTable tbody tr:hover {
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

    #pengadaanTable {
        width: 100% !important;
        table-layout: auto;
    }

    div.dataTables_processing {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }

    /* ====== KHUSUS PENGADAAN (child row) ====== */
    /* Icon expand/collapse */
    td.details-control {
        cursor: pointer;
        text-align: center;
        vertical-align: middle;
    }

    /* Child row wrapper */
    .dt-child-wrap {
        background: #f9fafb;
        border: 1px solid #eef2f7;
        border-radius: .75rem;
        padding: 1rem;
    }

    .dt-child-title {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: .25rem;
    }

    .dt-child-subtitle {
        color: #64748b;
        font-size: .875rem;
        margin-bottom: .5rem;
    }

    .dt-list {
        margin: 0;
        padding-left: 1.2rem;
    }

    .dt-list li {
        margin-bottom: .25rem;
    }

    .border-top-dashed {
        border-top: 1px dashed #e5e7eb;
    }
</style>
@endpush

@push('scripts')
<script>
    // 1. DEFINISI ROLE (Wajib ditaruh paling atas)
    const IS_OPERATOR_LEMBAGA = {{ isset($isLembaga) && $isLembaga ? 'true' : 'false' }};
    const VENDOR_DOCS_ENDPOINT = "{{ route('pengadaans.vendor-docs', '') }}";

    (function($) {
        'use strict';

        /* ====== Helper Debounce ====== */
        function debounce(fn, delay) {
            let t;
            return (...args) => {
                clearTimeout(t);
                t = setTimeout(() => fn.apply(this, args), delay);
            };
        }

        /* =========================================
           FORMAT CHILD ROW (DETAIL PENGADAAN)
           ========================================= */
        function formatChildRow(d) {
            const aset    = Array.isArray(d.aset_items) ? d.aset_items : [];
            const vendors = Array.isArray(d.vendor_items) ? d.vendor_items : [];
            const jadwals = Array.isArray(d.jadwal_items) ? d.jadwal_items : [];

            const currency = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
            });

            let totalPengadaan = 0;

            /* ====== BAGIAN ASET ====== */
            const asetHtml = aset.length
                ? aset
                    .map((a) => {
                        const namaAset = a?.nama_aset ?? '-';
                        const unit     = a?.unit ?? 'N/A';
                        const detil    = Array.isArray(a.detil_summary) ? a.detil_summary : [];

                        let detilTable =
                            `<div class="text-secondary small fst-italic mt-1">Tidak ada rincian detil.</div>`;

                        if (detil.length) {
                            const rows = detil
                                .map((row, idx) => {
                                    const unitPriceRaw = Number(row.nilai_perolehan_awal) || 0;
                                    const qty          = Number(row.jumlah_aset) || 0;
                                    const lineTotalRaw = unitPriceRaw * qty;
                                    totalPengadaan    += lineTotalRaw;

                                    return `
                                      <tr>
                                          <td class="text-muted small">${idx + 1}</td>
                                          <td class="small"><strong>${row.merk || '-'}</strong></td>
                                          <td class="text-muted small">${row.tipe || '-'}</td>
                                          <td class="small">${qty ? qty + ' unit' : '-'}</td>
                                          <td class="small fw-semibold text-end">${currency.format(unitPriceRaw)}</td>
                                          <td class="small fw-semibold text-end">${currency.format(lineTotalRaw)}</td>
                                      </tr>`;
                                })
                                .join('');

                            detilTable = `
                              <div class="table-responsive mt-2">
                                  <table class="table table-sm align-middle mb-0">
                                      <thead>
                                          <tr>
                                              <th style="width:5%;">No</th>
                                              <th style="width:30%;">Merk / Nama</th>
                                              <th style="width:18%;">Tipe</th>
                                              <th style="width:12%;">Jumlah</th>
                                              <th style="width:17%;" class="text-end">Nilai Satuan</th>
                                              <th style="width:18%;" class="text-end">Total Nilai</th>
                                          </tr>
                                      </thead>
                                      <tbody>${rows}</tbody>
                                  </table>
                              </div>`;
                        }

                        return `
                          <div class="mb-3">
                              <div><strong>${namaAset}</strong></div>
                              <div class="text-muted small">Unit: <span class="fw-semibold">${unit}</span></div>
                              ${detilTable}
                          </div>`;
                    })
                    .join('')
                : `<div class="text-secondary">Belum ada aset.</div>`;

            const totalHtml = `
                <div class="border-top-dashed pt-2 mt-1 text-end fw-semibold">
                    Total Nilai Pengadaan: ${currency.format(totalPengadaan)}
                </div>`;

            /* ====== BAGIAN VENDOR ====== */
            const vendorHtml = vendors.length
                ? `<ol class="list-group list-group-flush list-group-numbered bg-transparent">
                    ${vendors
                        .map((v) => {
                            const nama        = v?.nama ?? v?.vendor_nama ?? '-';
                            const vendorId    = v?.id ?? v?.vendor_id ?? '';
                            const pengadaanId = d.id || d.pengadaan_id || '';
                            const pengadaanTxt = (d.master_kebutuhan || '').replace(/"/g, '&quot;');
                            const vendorText   = (nama || '').replace(/"/g, '&quot;');

                            const isWinner   = d.winner_vendor_id == vendorId;
                            const showDocsBtn = IS_OPERATOR_LEMBAGA || isWinner;
                            let btnDocs      = '';
                            let badgePiala   = isWinner
                                ? '<i class="bi bi-trophy-fill text-warning ms-1" title="Pemenang"></i>'
                                : '';

                            if (showDocsBtn) {
                                btnDocs = `
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary btn-vendor-docs ms-2 py-0 px-2"
                                        style="font-size: 0.8rem;"
                                        data-pengadaan-id="${pengadaanId}"
                                        data-pengadaan-text="${pengadaanTxt}"
                                        data-vendor-id="${vendorId}"
                                        data-vendor-name="${vendorText}">
                                        <i class="bi bi-file-earmark-text me-1"></i> Berkas
                                    </button>
                                `;
                            }

                            return `
                                <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1 px-0 border-0 border-bottom border-secondary-subtle"
                                    style="border-bottom-style: dashed !important;">
                                    <div class="flex-grow-1 ms-2">
                                        <span class="fw-semibold">${nama}</span> ${badgePiala}
                                    </div>

                                    <div>
                                        ${btnDocs}
                                    </div>
                                </li>
                            `;
                        })
                        .join('')}
                </ol>`
                : `<div class="text-secondary small fst-italic">Belum ada vendor.</div>`;

            /* ====== BAGIAN JADWAL ====== */
            let jadwalListHtml = '';
            if (jadwals.length > 0) {
                jadwalListHtml = jadwals
                    .map((j, i) => {
                        const keg   = j.kegiatan || '-';
                        const start = j.waktu_mulai_formatted || j.tgl_mulai || '-';
                        const end   = j.waktu_selesai_formatted || j.tgl_selesai || 'TBA';

                        return `
                            <div class="${i > 0 ? 'border-top-dashed pt-2 mt-2' : ''}">
                                <div><strong>${keg}</strong></div>
                                <div class="small text-muted"><i class="bi bi-calendar-event me-1"></i>${start} — ${end}</div>
                            </div>`;
                    })
                    .join('');
            } else {
                jadwalListHtml = `<div class="fst-italic text-muted">Belum ada jadwal.</div>`;
            }

            const actionsJadwal = d.jadwal_actions_html || '';

            return `
                <div class="dt-child-wrap p-3 bg-light rounded-3 border">
                    <div class="row mb-3">
                        <div class="col-md-3 fw-bold text-secondary">Daftar Aset</div>
                        <div class="col-md-9 bg-white p-3 rounded border shadow-sm">
                            ${asetHtml}
                            ${totalHtml}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 fw-bold text-secondary">Daftar Vendor</div>
                        <div class="col-md-9 bg-white p-3 rounded border shadow-sm">
                            ${vendorHtml}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 fw-bold text-secondary">Jadwal Pengadaan</div>
                        <div class="col-md-9 bg-white p-3 rounded border shadow-sm">
                            <div class="d-flex justify-content-between align-items-start mb-2 border-bottom pb-2">
                                <div class="dt-child-subtitle small text-muted">Urutan kegiatan & rentang waktu</div>
                                <div>${actionsJadwal}</div>
                            </div>
                            ${jadwalListHtml}
                        </div>
                    </div>
                </div>`;
        }

        /* ====== OPEN EDIT MODAL ====== */
        function openEditModal(id) {
            const modalEl = document.getElementById('modalEditPengadaan');
            const modal   = new bootstrap.Modal(modalEl);
            const form    = document.getElementById('formEditPengadaan');
            const url     = `{{ url('pengadaans') }}/${id}/edit`;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'application/json',
                },
            })
                .then(async (r) => {
                    let body = null;
                    try {
                        body = await r.json();
                    } catch (e) {
                        console.error('JSON Error:', e);
                    }
                    if (!r.ok) throw new Error(body?.error || body?.message || `HTTP ${r.status}`);
                    return body;
                })
                .then((data) => {
                    if (!data) return;

                    form.action = `{{ url('pengadaans') }}/${id}`;

                    /* === ASET === */
                    const asetHeadSelect = $('#edit_aset_head_ids');
                    asetHeadSelect.empty();

                    (data.available_aset_heads || []).forEach((aset) => {
                        const selectedIds = data.selected_aset_head_ids || [];
                        const isSelected  =
                            selectedIds.includes(aset.id) || selectedIds.includes(String(aset.id));
                        const text = `${aset.nama_aset} (Unit: ${aset.nama_unit ?? 'N/A'})`;
                        const opt  = new Option(text, aset.id, false, isSelected);
                        $(opt).attr('data-summary', JSON.stringify(aset.detil_summary || []));
                        asetHeadSelect.append(opt);
                    });
                    asetHeadSelect.trigger('change');

                    /* === VENDOR === */
                    const vendorSelect = $('#edit_vendor_ids');
                    vendorSelect.empty();

                    (data.all_vendors || []).forEach((vendor) => {
                        const selectedVendorIds = data.selected_vendor_ids || [];
                        const isSelected =
                            selectedVendorIds.includes(vendor.id) ||
                            selectedVendorIds.includes(String(vendor.id));
                        const opt = new Option(vendor.nama, vendor.id, false, isSelected);
                        vendorSelect.append(opt);
                    });
                    vendorSelect.trigger('change');

                    /* === FIELD LAIN === */
                    $('#edit_master_kebutuhan_id').val(data.kebutuhan_id).trigger('change');
                    $('#edit_master_cara_pengadaan_id').val(data.cara_pengadaan).trigger('change');
                    $('#edit_status').val(data.status).trigger('change');

                    /* === FILE BAST === */
                    const currentFileWrap = $('#currentFileWrap');
                    const currentFileLink = $('#currentFileLink');

                    if (data.pengadaan && data.pengadaan.file_bast) {
                        const storageUrl = `{{ rtrim(Storage::url(''), '/') }}/${data.pengadaan.file_bast}`;
                        currentFileLink.attr('href', storageUrl);
                        currentFileWrap.show();
                    } else {
                        currentFileWrap.hide();
                        currentFileLink.attr('href', '#');
                    }

                    window.CURRENT_JADWAL = data.jadwals || [];
                    $('#edit_file_bast').val('');

                    modal.show();
                })
                .catch((err) => {
                    console.error('Error fetch edit:', err);
                    alert('Gagal memuat data: ' + err.message);
                });
        }
        window.openEditModal = openEditModal;

        /* ====== AJAX SUBMIT FORM ====== */
        function ajaxSubmitForm($form, {
            methodOverride = null,
            successMsg     = 'Berhasil disimpan.',
            loadingText    = 'Menyimpan...'
        } = {}) {
            const action     = $form.attr('action');
            const $submitBtn = $form.find('button[type="submit"]');
            const oldHtml    = $submitBtn.html();

            $submitBtn.prop('disabled', true).html(
                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> ${loadingText}`
            );

            let payload = new FormData($form[0]);
            if (methodOverride) payload.append('_method', methodOverride);

            $.ajax({
                url: action,
                method: 'POST',
                data: payload,
                processData: false,
                contentType: false,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'application/json',
                },
                success: function(resp) {
                    const $modal = $form.closest('.modal');
                    if ($modal.length) {
                        const bs = bootstrap.Modal.getInstance($modal[0]) || new bootstrap.Modal($modal[0]);
                        bs.hide();
                    }

                    window.pengadaanDt?.ajax.reload(null, false);

                    if (window.showGlobalToast) {
                        window.showGlobalToast(
                            resp?.message || resp?.success || successMsg,
                            'success',
                            3000,
                            'Berhasil!'
                        );
                    } else {
                        alert(successMsg);
                    }

                    if ($modal.attr('id') === 'modalCreatePengadaan') {
                        $form.trigger('reset');
                        $form.find('select').val(null).trigger('change');
                    }
                },
                error: function(xhr) {
                    let msg = 'Terjadi kesalahan. Periksa isian Anda.';

                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                        msg = xhr.responseJSON.errors[firstKey]?.[0] || msg;
                    } else if (xhr.responseJSON?.message) {
                        msg = xhr.responseJSON.message;
                    }

                    alert(msg);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html(oldHtml);
                },
            });
        }

        /* ====== MAIN DOCUMENT READY ====== */
        $(function() {
            const $tbl = $('#pengadaanTable');

            /* === DATATABLE INIT (dom + language disamakan dengan Permission) === */
            const table = $.fn.DataTable.isDataTable($tbl)
                ? $tbl.DataTable()
                : $tbl.DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('pengadaans.index') }}",
                    columns: [
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            className: 'details-control text-center align-middle',
                            defaultContent: '<i class="bi bi-plus-square toggle-details" role="button" aria-label="Detail"></i>',
                        },
                        {
                            data: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'master_kebutuhan',
                            name: 'masterKebutuhan.penjelasan'
                        },
                        {
                            data: 'master_cara_pengadaan',
                            name: 'masterCaraPengadaan.penjelasan'
                        },
                        {
                            data: 'file_bast_download',
                            name: 'file_bast',
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                        },
                        {
                            data: 'status_formatted',
                            name: 'status',
                            className: 'text-center'
                        },
                        {
                            data: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                        },
                    ],
                    order: [[2, 'asc']],
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    language: {
                        emptyTable: "Tidak ada data pengadaan.",
                        processing: '',
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                        infoEmpty: "Tidak ada data",
                        infoFiltered: "(disaring dari _MAX_ data)",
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
                         "<'dt-left d-flex align-items-center gap-3'l i>" +
                         "<'dt-right'p>>",
                    drawCallback: function() {
                        const api = this.api();

                        // === Styling kontrol DataTables (copy dari halaman Permission) ===
                        const $lenWrap = $('div.dataTables_length');
                        const $select  = $lenWrap.find('select');
                        const $label   = $lenWrap.find('label');

                        $label.contents().filter(function() {
                            return this.nodeType === 3;
                        }).remove();
                        $lenWrap.addClass('d-flex align-items-center m-0');

                        $select
                            .addClass('px-1 pe-1 py-1 rounded-3 bg-white text-body fw-semibold border shadow-sm')
                            .css({ borderColor: '#e5e7eb' })
                            .removeClass('form-select');

                        $label.addClass('mb-0 d-flex align-items-center gap-2');

                        $('div.dataTables_info')
                            .addClass('m-0 text-secondary small fw-semibold d-flex align-items-center');

                        const $p    = $('div.dataTables_paginate'),
                              $all  = $p.find('a'),
                              $nums = $all.not('.previous, .next');

                        $p.addClass('d-flex align-items-center justify-content-end gap-1');
                        $nums
                            .addClass('px-2 py-1 m-1 rounded-3 text-body text-decoration-none bg-transparent')
                            .removeClass('paginate_button');

                        $p.find('a.current')
                            .addClass('px-3 py-1 mx-1 rounded-pill bg-primary text-white shadow-sm border-0');

                        $p.find('.previous').text('‹')
                            .addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body')
                            .css({ borderColor: '#e5e7eb' });

                        $p.find('.next').text('›')
                            .addClass('px-2 py-1 mx-1 rounded-circle bg-white text-body')
                            .css({ borderColor: '#e5e7eb' });

                        $p.find('a.disabled').addClass('opacity-50');

                        // === Tooltip (sama seperti sebelumnya) ===
                        const tooltipTriggerList = [].slice.call(
                            document.querySelectorAll('[data-bs-toggle="tooltip"]')
                        );
                        tooltipTriggerList.map((el) => {
                            const old = bootstrap.Tooltip.getInstance(el);
                            if (old) old.dispose();
                            return new bootstrap.Tooltip(el);
                        });

                        // === Empty state show/hide (sama seperti sebelumnya) ===
                        const hasData = api.rows({ filter: 'applied' }).data().length > 0;
                        $('#emptyStatePengadaan').toggleClass('d-none', hasData);
                        $('#tableWrapPengadaan').toggleClass('d-none', !hasData);
                    },
                });

            window.pengadaanDt = table;

            /* === GLOBAL SEARCH === */
            const searchInput = document.getElementById('globalSearchPengadaan');
            if (searchInput) {
                const handle = debounce((v) => table.search(v).draw(), 250);
                searchInput.addEventListener('input', (e) => handle(e.target.value));
            }

            /* === TOGGLE CHILD ROW === */
            $tbl
                .find('tbody')
                .off('click', 'td.details-control')
                .on('click', 'td.details-control', function() {
                    const tr  = $(this).closest('tr');
                    const row = table.row(tr);
                    const $ico = $(this).find('i.toggle-details');

                    if (row.child.isShown()) {
                        row.child.hide();
                        tr.removeClass('shown');
                        $ico.removeClass('bi-dash-square').addClass('bi-plus-square');
                    } else {
                        row.child(formatChildRow(row.data()), 'bg-transparent').show();
                        tr.addClass('shown');
                        $ico.removeClass('bi-plus-square').addClass('bi-dash-square');
                    }
                });

            /* === DELETE CONFIRM === */
            $('#confirmDeleteModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                $(this).find('#deleteForm').attr('action', button.data('url'));
                $(this).find('.delete-target').html(`<strong>${button.data('name')}</strong>`);
            });

            $(document).on('submit', '#deleteForm', function(e) {
                e.preventDefault();
                ajaxSubmitForm($(this), {
                    methodOverride: 'DELETE',
                    successMsg: 'Data berhasil dihapus.',
                    loadingText: 'Menghapus...',
                });
            });

            /* === RESET MODAL === */
            $('#modalCreatePengadaan, #modalEditPengadaan').on('hidden.bs.modal', function() {
                $(this).find('form')[0].reset();
                $(this).find('select').val(null).trigger('change');
                $('#currentFileWrap').hide();
            });

            /* === SUBMIT FORM CREATE === */
            $(document).on('submit', '#modalCreatePengadaan form', function(e) {
                e.preventDefault();
                ajaxSubmitForm($(this), {
                    successMsg: 'Pengadaan berhasil ditambahkan.'
                });
            });

            /* === SUBMIT FORM EDIT === */
            $(document).on('submit', '#modalEditPengadaan form', function(e) {
                e.preventDefault();
                ajaxSubmitForm($(this), {
                    methodOverride: 'PUT',
                    successMsg: 'Pengadaan berhasil diperbarui.',
                    loadingText: 'Menyimpan...',
                });
            });

            /* === UPDATE STATUS === */
            $(document).on('submit', '#modalUpdateStatus #formUpdateStatus', function(e) {
                e.preventDefault();
                ajaxSubmitForm($(this), {
                    methodOverride: 'PUT',
                    successMsg: 'Status berhasil diperbarui.',
                    loadingText: 'Update status...',
                });
            });

            /* === SUBMIT FORM PILIH PEMENANG === */
            $(document).on('submit', '#formPilihPemenang', function(e) {
                e.preventDefault();
                ajaxSubmitForm($(this), {
                    successMsg: 'Pemenang berhasil ditetapkan!',
                    loadingText: 'Menyimpan...',
                    methodOverride: null
                });
            });

            /* === LOGIKA PILIH PEMENANG === */
            $(document).on('click', '.btn-pilih-pemenang', function() {
                const pengadaanId   = $(this).data('pengadaan-id');
                const pengadaanText = $(this).data('pengadaan-text') || '';
                const vendors       = $(this).data('vendors');

                $('#formPilihPemenang').attr('action', `/pengadaans/${pengadaanId}/pilih-pemenang`);

                if (!pengadaanId) return;

                const $list = $('#winnerVendorList');
                $list.empty();
                $('#pilihPengadaanInfo').text('Pengadaan: ' + pengadaanText);

                if (!vendors || vendors.length === 0) {
                    $list.html(
                        `<div class="alert alert-info mb-0">Belum ada vendor yang terdaftar.</div>`
                    );
                } else {
                    const html = vendors
                        .map(
                            (v) => `
                                <div class="card mb-2 border-1 shadow-sm hover-bg-light">
                                    <div class="card-body p-3">
                                        <div class="form-check d-flex align-items-center">
                                            <input class="form-check-input me-2" type="radio" name="vendor_id" value="${v.id}" required />
                                            <label class="form-check-label">${v.nama}</label>
                                        </div>
                                    </div>
                                </div>`
                        )
                        .join('');

                    $list.html(html);


                }

                const modal = new bootstrap.Modal(document.getElementById('modalPilihPemenang'));
                modal.show();
            });

            /* === DOKUMEN VENDOR === */
            $(document).off("click", ".btn-vendor-docs");
            $(document).on("click", ".btn-vendor-docs", function (e) {
                e.preventDefault();
                e.stopPropagation();

                const btn         = $(this);
                const pengadaanId = btn.data("pengadaan-id");
                const vendorId    = btn.data("vendor-id");
                const vendorName  = btn.data("vendor-name");

                $("#modalVendorDocsLabel").text("Dokumen Vendor: " + vendorName);

                $("#vendorDocsBody").html(`
                    <div class="text-center py-4 text-muted">
                        <div class="spinner-border spinner-border-sm mb-2"></div>
                        <div>Memuat dokumen vendor...</div>
                    </div>
                `);

                $("#modalVendorDocs").modal("show");

                $.ajax({
                    url: `${VENDOR_DOCS_ENDPOINT}/${pengadaanId}`,
                    method: "GET",
                    data: { vendor_id: vendorId },
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        Accept: "application/json"
                    },
                    success: function (resp) {

                        if (!resp.status || resp.items.length === 0) {
                            $("#vendorDocsBody").html(`
                                <div class="alert alert-warning mb-0">
                                    Vendor <strong>${resp.vendor_nama ?? vendorName}</strong> belum mengunggah dokumen penawaran.
                                </div>
                            `);
                            return;
                        }

                        let html = `<ul class="list-group rounded-4 overflow-hidden">`;

                        resp.items.forEach(item => {
                            html += `
                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-semibold">${item.jenis_dokumen}</div>
                                        <div class="text-muted small">Diperbarui: ${item.updated_at}</div>
                                    </div>
                                    <a href="${item.file_url}" target="_blank" class="btn btn-sm btn-primary ms-3">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </li>
                            `;
                        });

                        html += `</ul>`;

                        $("#vendorDocsBody").html(html);
                    },

                    error: function (xhr) {
                        console.error(xhr.responseText);
                        $("#vendorDocsBody").html(`
                            <div class="alert alert-danger">
                                Gagal memuat dokumen vendor.
                            </div>
                        `);
                    }
                });
            });
        });
    })(jQuery);
    // === END FULL SCRIPT ===
</script>
@endpush
