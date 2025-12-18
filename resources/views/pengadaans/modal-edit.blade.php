<!-- =========================
     MODAL EDIT PENGADAAN (gabung jadwal)
     ========================= -->
<div class="modal fade" id="modalEditPengadaan" tabindex="-1" aria-labelledby="modalEditPengadaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:38px; height:38px;">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalEditPengadaanLabel">
                        Edit Data Pengadaan
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            {{-- Form --}}
            <form id="formEditPengadaan" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Body --}}
                <div class="modal-body pt-3 pb-0">
                    <div class="row">
                        {{-- Pilih Aset --}}
                        <div class="col-md-12 mb-3">
                            <label for="edit_aset_head_ids" class="form-label">
                                Pilih Aset Yang Akan Dipaketkan <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex gap-2">
                                <select name="aset_head_ids[]" id="edit_aset_head_ids"
                                    class="form-select flex-grow-1"
                                    data-placeholder="Ketik nama aset..." multiple required>
                                    {{-- opsi akan diisi / dipreload lewat JavaScript, sertakan data-summary seperti di create --}}
                                </select>

                                <button type="button"
                                    id="btn-edit-search-aset"
                                    class="btn btn-outline-secondary btn-search-aset"
                                    data-search-url="{{ route('pengadaans.search-aset-head') }}">
                                    Cari
                                </button>
                            </div>
                        </div>

                        {{-- Pilih Vendor --}}
                        <div class="col-md-12 mb-3">
                            <label for="edit_vendor_ids" class="form-label">
                                Pilih Vendor Peserta<span class="text-danger">*</span>
                            </label>
                            <select name="vendor_ids[]" id="edit_vendor_ids"
                                class="form-select"
                                data-placeholder="Pilih vendor peserta..." multiple required>
                                {{-- isi via controller / JS --}}
                            </select>
                        </div>

                        {{-- Identifikasi Kebutuhan --}}
                        <div class="col-md-6 mb-3">
                            <label for="edit_master_kebutuhan_id" class="form-label">
                                Identifikasi Kebutuhan<span class="text-danger">*</span>
                            </label>
                            <select name="master_kebutuhan_id" id="edit_master_kebutuhan_id" class="form-select" required>
                                <option value="">-- Pilih Kebutuhan --</option>
                                @foreach ($identifikasiKebutuhans as $kebutuhan)
                                <option value="{{ $kebutuhan->id }}">{{ $kebutuhan->penjelasan }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Cara Pengadaan --}}
                        <div class="col-md-6 mb-3">
                            <label for="edit_master_cara_pengadaan_id" class="form-label">
                                Cara Pengadaan<span class="text-danger">*</span>
                            </label>
                            <select name="master_cara_pengadaan_id" id="edit_master_cara_pengadaan_id" class="form-select" required>
                                <option value="">-- Pilih Cara Pengadaan --</option>
                                @foreach ($caraPengadaans as $cara)
                                <option value="{{ $cara->id }}">{{ $cara->penjelasan }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">
                            <label for="edit_status" class="form-label">
                                Status Pengadaan<span class="text-danger">*</span>
                            </label>
                            <select name="status" id="edit_status" class="form-select" required>
                                <option value="0">Dibuat</option>
                                <option value="1">Diajukan</option>
                                <option value="2">Revisi</option>
                                <option value="3">Disetujui</option>
                                <option value="4">BAST-0</option>
                                <option value="5">BAST</option>
                                <option value="6">Selesai</option>
                            </select>
                        </div>

                        {{-- File BAST --}}
                        <div class="col-md-12 mb-3 mt-2">
                            <label for="edit_file_bast" class="form-label">Upload File BAST Baru (Opsional)</label>
                            <input type="file" name="file_bast" id="edit_file_bast" class="form-control">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah file yang sudah ada.</div>

                            <div class="mt-2" id="currentFileWrap" style="display:none;">
                                File saat ini:
                                <a href="#" id="currentFileLink" target="_blank"
                                    class="fw-semibold text-primary text-decoration-none">Lihat File</a>
                            </div>
                        </div>
                    </div>

                    <!-- ============= JADWAL (muncul hanya saat Status = Disetujui/BAST) ============= -->
                    <div id="edit_jadwal_wrap" class="d-none border-top mt-3 pt-3">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fw-semibold text-primary mb-0">Jadwal Pengadaan</h5>
                            <button type="button" id="btnAddJadwalRow" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
                            </button>
                        </div>

                        <div id="jadwalList" class="vstack gap-2">

                            <!-- Template baris jadwal pertama -->
                            <div class="card border-200 shadow-sm">
                                <div class="card-body">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-1">
                                            <label class="form-label">No<span class="text-danger">*</span></label>
                                            <input type="number" min="1" class="form-control jadwal-urutan"
                                                name="jadwal[0][urutan]" placeholder="1">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Kegiatan <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control jadwal-kegiatan"
                                                name="jadwal[0][kegiatan]" placeholder="Contoh: Pendaftaran Vendor">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Mulai<span class="text-danger">*</span></label>
                                            <input type="date" class="form-control jadwal-start"
                                                name="jadwal[0][timestamp_start]" placeholder="yyyy-mm-dd">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Selesai</label>
                                            <input type="date" class="form-control jadwal-end"
                                                name="jadwal[0][timestamp_end]" placeholder="yyyy-mm-dd">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button" class="btn btn-light border removeJadwalRow" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Template baris jadwal pertama -->

                        </div>
                        <input type="hidden" name="with_schedule" id="with_schedule" value="0">
                    </div>
                    <!-- ============= /JADWAL ============= -->

                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 mt-1 justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- =========================
     SCRIPT
   ========================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEditPengadaan   = document.getElementById('modalEditPengadaan');
    if (!modalEditPengadaan) return;

    const editAsetSelectJQ     = $('#edit_aset_head_ids');
    const btnEditSearch        = document.getElementById('btn-edit-search-aset');
    let   editAsetKeyword      = '';

    const editVendorSelectJQ   = $('#edit_vendor_ids');
    const editKebutuhanSelectJQ= $('#edit_master_kebutuhan_id');
    const editCaraSelectJQ     = $('#edit_master_cara_pengadaan_id');

    // =========================
    //  ASET: TEMPLATE OPTION
    // =========================
    function formatEditAsetOption(state) {
        if (!state.id) return state.text;

        // sembunyikan opsi yang sudah selected dari list
        if (state.selected) return null;

        const summaryJson = $(state.element).attr('data-summary') || '[]';
        let summary = [];
        try { summary = JSON.parse(summaryJson); } catch(e) { summary = []; }

        let rowsHtml = '';

        if (summary.length) {
            const formatter = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
            });

            rowsHtml += `
                <div class="table-responsive mt-1">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:6%;">No</th>
                                <th style="width:30%;">Merk / Nama</th>
                                <th style="width:20%;">Tipe</th>
                                <th style="width:12%;">Jumlah</th>
                                <th style="width:16%;">Nilai Satuan</th>
                                <th style="width:16%;">Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            summary.forEach((row, idx) => {
                const qty          = Number(row.jumlah_aset) || 0;
                const unitPriceRaw = Number(row.nilai_perolehan_awal) || 0;
                const lineTotalRaw = unitPriceRaw * qty;

                const unitPrice    = formatter.format(unitPriceRaw);
                const lineTotal    = formatter.format(lineTotalRaw);

                rowsHtml += `
                    <tr>
                        <td class="text-muted small">${idx + 1}</td>
                        <td class="small"><strong>${row.merk || '-'}</strong></td>
                        <td class="text-muted small">${row.tipe || '-'}</td>
                        <td class="small">${qty || '-'}</td>
                        <td class="small fw-semibold">${unitPrice}</td>
                        <td class="small fw-semibold">${lineTotal}</td>
                    </tr>
                `;
            });

            rowsHtml += `
                        </tbody>
                    </table>
                </div>
            `;
        } else {
            rowsHtml = `
                <div class="text-muted small fst-italic mt-1">
                    Tidak ada rincian detil.
                </div>
            `;
        }

        return $(`
            <div class="w-100">
                <div class="fw-semibold mb-1">${state.text}</div>
                ${rowsHtml}
            </div>
        `);
    }

    function formatEditAsetSelection(state) {
        return state.text || '';
    }

    // =========================
    //  ASET: INIT SELECT2
    // =========================
    function initEditAsetSelect2() {
        if (!editAsetSelectJQ.length) return;

        // Ambil value yang sudah diset (dari preload edit)
        const currentVal = editAsetSelectJQ.val() || [];
        const selectedSet = new Set((currentVal || []).map(String));

        // Kalau sudah pernah init select2 → destroy dulu
        if (editAsetSelectJQ.hasClass('select2-hidden-accessible')) {
            editAsetSelectJQ.off('select2:open').select2('destroy');
        }

        // HANYA sisakan <option> yang memang sudah terpilih
        editAsetSelectJQ.find('option').each(function () {
            const val = String(this.value);
            if (!selectedSet.has(val)) {
                $(this).remove();
            }
        });

        // Set lagi value yang terpilih
        editAsetSelectJQ.val(currentVal);

        // Init Select2
        editAsetSelectJQ.select2({
            dropdownParent: $(modalEditPengadaan),
            width: '100%',
            placeholder: 'Ketik nama aset...',
            templateResult: formatEditAsetOption,
            templateSelection: formatEditAsetSelection,
            escapeMarkup: function (m) { return m; },
            matcher: function (params, data) {
                // tidak pakai filter lokal, semua di-handle oleh tombol Cari
                return data;
            }
        });

        // Saat dropdown dibuka -> hasil di panel kosong (hanya selected yang ada di DOM dan disembunyikan)
        editAsetSelectJQ.on('select2:open', function () {
            const $searchField = $('.select2-container--open .select2-search__field');
            $searchField.val('');      // kosongkan input search
            editAsetKeyword = '';      // reset keyword
            $searchField
                .off('input.editAset')
                .on('input.editAset', function () {
                    editAsetKeyword = this.value;
                });
        });
    }

    // =========================
    //  ASET: TOMBOL CARI
    // =========================
    if (btnEditSearch) {
        btnEditSearch.addEventListener('click', async function () {
            const url = this.dataset.searchUrl;

            // baca dari search field ATAU dari editAsetKeyword (fallback)
            const $searchField = $('.select2-container--open .select2-search__field');
            const keyword = ($searchField.val() || editAsetKeyword || '').toString().trim();

            // ID yang sudah terpilih
            const selectedIds = (editAsetSelectJQ.val() || []).map(String);

            // Jika keyword kosong → kosongkan list (kecuali yang sudah selected) dan jangan ke server
            if (!keyword) {
                const selectedOptions = editAsetSelectJQ.find('option:selected').clone();
                editAsetSelectJQ.empty().append(selectedOptions);
                editAsetSelectJQ.val(selectedIds).trigger('change');
                editAsetSelectJQ.select2('open');
                editAsetKeyword = '';
                return;
            }

            btnEditSearch.disabled = true;
            btnEditSearch.innerHTML =
                '<span class="spinner-border spinner-border-sm ms-1 me-2"></span>';

            try {
                const response = await fetch(url + '?q=' + encodeURIComponent(keyword), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const result = await response.json();
                const items  = result.data ?? [];

                // simpan dulu semua option yang sedang selected
                const selectedOptions = editAsetSelectJQ.find('option:selected').clone();

                // kosongkan select, lalu masukkan lagi option yang selected
                editAsetSelectJQ.empty().append(selectedOptions);

                // tambahkan hasil pencarian baru, skip yang sudah selected
                items.forEach(item => {
                    if (selectedIds.includes(String(item.id))) return;

                    const opt = new Option(
                        `${item.nama_aset} (Unit: ${item.nama_unit ?? 'N/A'})`,
                        item.id,
                        false,
                        false
                    );
                    $(opt).attr('data-summary', JSON.stringify(item.detil_summary || []));
                    editAsetSelectJQ.append(opt);
                });

                // set lagi value-nya supaya Select2 sadar
                editAsetSelectJQ.val(selectedIds).trigger('change');

                // buka lagi dropdown untuk menampilkan hasil baru
                editAsetSelectJQ.select2('open');
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan saat mencari aset.');
            } finally {
                btnEditSearch.disabled = false;
                btnEditSearch.innerHTML = 'Cari';

                editAsetKeyword = '';
                const $searchField2 = $('.select2-container--open .select2-search__field');
                $searchField2.val('');
            }
        });
    }

    // =========================
    //  SELECT2 LAIN (vendor, kebutuhan, cara)
    // =========================
    if (editVendorSelectJQ.length) {
        editVendorSelectJQ.select2({
            dropdownParent: $(modalEditPengadaan),
            width: '100%',
            placeholder: 'Pilih vendor peserta...'
        });
    }

    if (editKebutuhanSelectJQ.length) {
        editKebutuhanSelectJQ.select2({
            dropdownParent: $(modalEditPengadaan),
            width: '100%',
            placeholder: '-- Pilih Kebutuhan --',
            minimumResultsForSearch: Infinity
        });
    }

    if (editCaraSelectJQ.length) {
        editCaraSelectJQ.select2({
            dropdownParent: $(modalEditPengadaan),
            width: '100%',
            placeholder: '-- Pilih Cara Pengadaan --',
            minimumResultsForSearch: Infinity
        });
    }

    // =========================
    //  JADWAL (PUNYA KAMU, TIDAK DIUBAH)
    // =========================
    (function() {
        const statusEl      = document.getElementById('edit_status');
        const wrap          = document.getElementById('edit_jadwal_wrap');
        const list          = document.getElementById('jadwalList');
        const btnAdd        = document.getElementById('btnAddJadwalRow');
        const withSchedule  = document.getElementById('with_schedule');
        const form          = document.getElementById('formEditPengadaan');

        let rowIndex = 1;

        function escapeHtml(str) {
            if (str === undefined || str === null) return '';
            return String(str)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function toDateInputValue(dbStr) {
            if (!dbStr) return '';
            const s = String(dbStr).trim();
            if (/^\d{4}-\d{2}-\d{2}$/.test(s)) return s;
            const m = s.match(/^(\d{4}-\d{2}-\d{2})\s+\d{2}:\d{2}(?::\d{2})?/);
            return m ? m[1] : '';
        }

        function toDbDate(inputVal) {
            if (!inputVal) return '';
            const s = String(inputVal).trim();
            return /^\d{4}-\d{2}-\d{2}$/.test(s) ? s : '';
        }

        function setRequiredInside(container, required) {
            const reqInputs = container.querySelectorAll('.jadwal-kegiatan, .jadwal-urutan, .jadwal-start');
            reqInputs.forEach(inp => {
                if (required) inp.setAttribute('required', 'required');
                else inp.removeAttribute('required');
            });
        }

        function toggleJadwalSection() {
            const currentStatus = String(statusEl.value);
            const show = ['3', '4', '5'].includes(currentStatus);
            if (show) {
                wrap.classList.remove('d-none');
                withSchedule.value = '1';
                setRequiredInside(wrap, true);
            } else {
                wrap.classList.add('d-none');
                withSchedule.value = '0';
                setRequiredInside(wrap, false);
            }
        }

        function buildRow(idx, data = {}) {
            const card = document.createElement('div');
            card.className = 'card border-200 shadow-sm';
            const jadwalId = data.id || '';

            card.innerHTML = `
                <input type="hidden" name="jadwal[${idx}][id]" value="${jadwalId}">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-1">
                            <label class="form-label">No<span class="text-danger">*</span></label>
                            <input type="number" min="1" class="form-control jadwal-urutan"
                                name="jadwal[${idx}][urutan]" placeholder="1"
                                value="${escapeHtml(data.urutan ?? '')}">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Kegiatan<span class="text-danger">*</span></label>
                            <input type="text" class="form-control jadwal-kegiatan"
                                name="jadwal[${idx}][kegiatan]" placeholder="Contoh: Pendaftaran Vendor"
                                value="${escapeHtml(data.kegiatan ?? '')}">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Mulai<span class="text-danger">*</span></label>
                            <input type="date" class="form-control jadwal-start"
                                name="jadwal[${idx}][timestamp_start]"
                                value="${toDateInputValue(data.timestamp_start)}"
                                placeholder="yyyy-mm-dd">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Selesai</label>
                            <input type="date" class="form-control jadwal-end"
                                name="jadwal[${idx}][timestamp_end]"
                                value="${toDateInputValue(data.timestamp_end)}"
                                placeholder="yyyy-mm-dd">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-light border removeJadwalRow" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            return card;
        }

        btnAdd?.addEventListener('click', function() {
            const row = buildRow(rowIndex++);
            list.appendChild(row);
            setRequiredInside(row, true);
        });

        list.addEventListener('click', function(e) {
            const btn = e.target.closest('.removeJadwalRow');
            if (!btn) return;
            const card = btn.closest('.card');
            if (card && list.children.length > 1) {
                card.remove();
            } else if (card) {
                card.querySelectorAll('input').forEach(i => i.value = '');
            }
        });

        statusEl?.addEventListener('change', function() {
            toggleJadwalSection();

            const currentStatus = String(statusEl.value);
            const show = ['3', '4', '5'].includes(currentStatus);
            if (show && list.children.length === 0) {
                list.appendChild(buildRow(rowIndex++));
            }
        });

        document.getElementById('modalEditPengadaan')?.addEventListener('shown.bs.modal', function() {
            // setiap kali modal dibuka, init select2 ASET sesuai data terbaru
            initEditAsetSelect2();

            toggleJadwalSection();

            list.innerHTML = '';
            rowIndex = 0;

            if (Array.isArray(window.CURRENT_JADWAL) && window.CURRENT_JADWAL.length > 0) {
                window.CURRENT_JADWAL.forEach(item => {
                    const row = buildRow(rowIndex++, item);
                    list.appendChild(row);
                    setRequiredInside(row, true);
                });
            } else {
                const currentStatus = String(statusEl.value);
                const show = ['3', '4', '5'].includes(currentStatus);
                if (show) {
                    list.appendChild(buildRow(rowIndex++));
                    setRequiredInside(list, true);
                }
            }

            window.CURRENT_JADWAL = [];
        });

        form?.addEventListener('submit', function() {
            if (withSchedule.value !== '1') {
                list.querySelectorAll('input').forEach(i => i.disabled = true);
                return;
            }
            list.querySelectorAll('.jadwal-start').forEach(inp => {
                inp.value = toDbDate(inp.value);
            });
            list.querySelectorAll('.jadwal-end').forEach(inp => {
                inp.value = toDbDate(inp.value);
            });
        });

        toggleJadwalSection();
    })();
});
</script>


<style>
    /* Detail tabel di dropdown aset (EDIT) */
    #modalEditPengadaan .select2-results__option .table {
        font-size: 11px;
    }

    #modalEditPengadaan .select2-results__option .table td {
        padding: 2px 4px;
        border-top: none;
    }

    /* Samakan gaya semua dropdown di dalam modal EDIT */
    #modalEditPengadaan .form-select,
    #modalEditPengadaan .select2-container--default .select2-selection--single,
    #modalEditPengadaan .select2-container--default .select2-selection--multiple {
        border-radius: 0.45rem;
        border-color: #d0d7e2;
        background-color: #fff;
        min-height: 38px;
        display: flex;
        align-items: center;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    #modalEditPengadaan .select2-selection__rendered {
        padding-left: 0.55rem !important;
        padding-right: 0.55rem !important;
        line-height: 34px !important;
    }

    #modalEditPengadaan .select2-selection--single {
        height: 38px !important;
    }

    #modalEditPengadaan .select2-selection__arrow {
        height: 38px !important;
    }

    #modalEditPengadaan .form-select:focus,
    #modalEditPengadaan .select2-container--default .select2-selection--single:focus,
    #modalEditPengadaan .select2-container--default .select2-selection--multiple:focus,
    #modalEditPengadaan .select2-container--default.select2-container--open .select2-selection--single,
    #modalEditPengadaan .select2-container--default.select2-container--open .select2-selection--multiple {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.12rem rgba(37, 99, 235, 0.18);
    }

    #modalEditPengadaan .btn-search-aset {
        min-height: 38px;
        padding-inline: 1rem;
        border-radius: 0.45rem;
        display: inline-flex;
        align-items: center;
    }
</style>