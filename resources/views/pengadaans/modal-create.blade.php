<div class="modal fade" id="modalCreatePengadaan" tabindex="-1" aria-labelledby="modalCreatePengadaanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-plus-circle-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalCreatePengadaanLabel">
                        Form Tambah Pengadaan
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form --}}
            <form action="{{ route('pengadaans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body pt-3">

                    {{-- Validasi Error --}}
                    @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
                        <h6 class="fw-semibold mb-2">
                            <i class="bi bi-exclamation-circle me-2"></i> Terjadi Kesalahan Validasi
                        </h6>
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Form Konten --}}
                    <div class="row">
                        {{-- Field Aset Head --}}
                        <div class="col-12 mb-3">
                            <label for="aset_head_ids" class="form-label">
                                Pilih Aset yang Akan Dipaketkan <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex gap-2">
                                <select name="aset_head_ids[]" id="aset_head_ids"
                                    class="form-select flex-grow-1 @error('aset_head_ids') is-invalid @enderror"
                                    data-placeholder="Ketik nama aset, lalu tekan tombol Cari..." multiple required>
                                </select>

                                <button type="button" id="btn-search-aset"
                                    class="btn btn-outline-secondary btn-search-aset"
                                    data-search-url="{{ route('pengadaans.search-aset-head') }}">
                                    Cari
                                </button>
                            </div>
                            @error('aset_head_ids')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>



                        {{-- Field Vendor --}}
                        <div class="col-12 mb-3">
                            <label for="vendor_ids" class="form-label">
                                Pilih Vendor Peserta<span class="text-danger">*</span>
                            </label>
                            <select name="vendor_ids[]" id="vendor_ids"
                                class="form-select @error('vendor_ids') is-invalid @enderror"
                                data-placeholder="Pilih vendor peserta..." multiple required>
                                @foreach ($vendors as $vendor)
                                <option value="{{ $vendor->id }}">{{ $vendor->nama }}</option>
                                @endforeach
                            </select>
                            @error('vendor_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>


                        {{-- Identifikasi Kebutuhan --}}
                        <div class="col-md-6 mb-3">
                            <label for="master_kebutuhan_id" class="form-label">Identifikasi Kebutuhan<span class="text-danger">*</span></label>
                            <select name="master_kebutuhan_id" id="master_kebutuhan_id"
                                class="form-select @error('master_kebutuhan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kebutuhan --</option>
                                @foreach ($identifikasiKebutuhans as $kebutuhan)
                                <option value="{{ $kebutuhan->id }}"
                                    {{ old('master_kebutuhan_id') == $kebutuhan->id ? 'selected' : '' }}>
                                    {{ $kebutuhan->penjelasan }}
                                </option>
                                @endforeach
                            </select>
                            @error('master_kebutuhan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Cara Pengadaan --}}
                        <div class="col-md-6 mb-3">
                            <label for="master_cara_pengadaan_id" class="form-label">Cara Pengadaan<span class="text-danger">*</span></label>
                            <select name="master_cara_pengadaan_id" id="master_cara_pengadaan_id"
                                class="form-select @error('master_cara_pengadaan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Cara Pengadaan --</option>
                                @foreach ($caraPengadaans as $cara)
                                <option value="{{ $cara->id }}"
                                    {{ old('master_cara_pengadaan_id') == $cara->id ? 'selected' : '' }}>
                                    {{ $cara->penjelasan }}
                                </option>
                                @endforeach
                            </select>
                            @error('master_cara_pengadaan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalCreatePengadaan = document.getElementById('modalCreatePengadaan');
        if (!modalCreatePengadaan) return;

        const asetSelectJQ = $('#aset_head_ids');
        const vendorSelectJQ = $('#vendor_ids');
        const kebutuhanSelectJQ = $('#master_kebutuhan_id');
        const caraSelectJQ = $('#master_cara_pengadaan_id');
        const btnSearch = document.getElementById('btn-search-aset');
        let asetKeyword = '';

        // ---------- TEMPLATE OPTION ASET (dengan tabel detil + total nilai) ----------
        function formatAsetOption(state) {
            if (!state.id) return state.text;
            if (state.selected) {
                return null; // HIDE selected options from dropdown list
            }


            const summaryJson = $(state.element).attr('data-summary') || '[]';
            const summary = JSON.parse(summaryJson);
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
                    const qty = Number(row.jumlah_aset) || 0;
                    const unitPriceRaw = Number(row.nilai_perolehan_awal) || 0; // harga per item
                    const lineTotalRaw = unitPriceRaw * qty; // harga * jumlah

                    const unitPrice = formatter.format(unitPriceRaw);
                    const lineTotal = formatter.format(lineTotalRaw);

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
                rowsHtml = `<div class="text-muted small fst-italic mt-1">Tidak ada rincian detil.</div>`;
            }

            return $(`
        <div class="w-100">
            <div class="fw-semibold mb-1">${state.text}</div>
            ${rowsHtml}
        </div>
    `);
        }


        function formatAsetSelection(state) {
            return state.text || '';
            if (state.selected) {
                return null; // item tidak akan ditampilkan di dropdown
            }
        }

        // ---------- INIT Select2 ASET ----------
        asetSelectJQ.select2({
            dropdownParent: $(modalCreatePengadaan),
            width: '100%',
            placeholder: 'Ketik nama aset, lalu tekan tombol Cari...',
            templateResult: formatAsetOption,
            templateSelection: formatAsetSelection,
            escapeMarkup: m => m,
            // ⬇️ Matikan search lokal: apapun term-nya, tetap tampilkan semua option
            matcher: function(params, data) {
                return data;
            }
        });

        // ---------- INIT Select2 VENDOR ----------
        vendorSelectJQ.select2({
            dropdownParent: $(modalCreatePengadaan),
            width: '100%',
            placeholder: 'Pilih vendor peserta...'
        });

        // ---------- INIT Select2 KEBUTUHAN ----------
        kebutuhanSelectJQ.select2({
            dropdownParent: $(modalCreatePengadaan),
            width: '100%',
            placeholder: '-- Pilih Kebutuhan --',
            minimumResultsForSearch: Infinity // sembunyikan search box
        });

        // ---------- INIT Select2 CARA PENGADAAN ----------
        caraSelectJQ.select2({
            dropdownParent: $(modalCreatePengadaan),
            width: '100%',
            placeholder: '-- Pilih Cara Pengadaan --',
            minimumResultsForSearch: Infinity
        });

        // Reset saat modal dibuka
        modalCreatePengadaan.addEventListener('shown.bs.modal', function() {
            asetSelectJQ.empty().trigger('change');
            asetKeyword = '';
            vendorSelectJQ.val(null).trigger('change');
            kebutuhanSelectJQ.val('').trigger('change');
            caraSelectJQ.val('').trigger('change');

            // pastikan search field kosong
            const $searchField = $('.select2-container--open .select2-search__field');
            $searchField.val('');
        });

        // Simpan keyword dari search box Select2 aset
        asetSelectJQ.on('select2:open', function() {
            const $searchField = $('.select2-container--open .select2-search__field'); // ⬅️ ganti selector
            $searchField.val(asetKeyword || '');
            $searchField.off('input.aset').on('input.aset', function() {
                asetKeyword = this.value;
            });
        });

        // BERSIHKAN search saat dropdown vendor dibuka
        vendorSelectJQ.on('select2:open', function() {
            asetKeyword = '';
            const $searchField = $('.select2-container--open .select2-search__field'); // ⬅️ ganti selector
            $searchField.val('');
        });

        // Tombol CARI aset → baru ke server di sini
        btnSearch.addEventListener('click', async function() {
            const url = this.dataset.searchUrl;

            const $searchField = $('.select2-container--open .select2-search__field');
            const keyword = ($searchField.val() || asetKeyword || '').toString().trim();

            if (!keyword) {
                alert('Silakan ketik kata kunci pada dropdown terlebih dahulu.');
                return;
            }

            // SIMPAN ID yang sudah dipilih
            const selectedIds = asetSelectJQ.val() || [];

            // DATA selected untuk nanti restore
            const selectedMap = {};
            asetSelectJQ.find('option:selected').each(function() {
                selectedMap[this.value] = {
                    text: $(this).text(),
                    summary: $(this).attr('data-summary') || '[]'
                };
            });

            btnSearch.disabled = true;
            btnSearch.innerHTML =
                '<span class="spinner-border spinner-border-sm ms-1 me-2"></span>';

            try {
                const response = await fetch(url + '?q=' + encodeURIComponent(keyword), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();
                const items = result.data ?? [];

                // HAPUS semua option yang tidak terpilih
                asetSelectJQ.find('option').not(':selected').remove();

                // Append hasil pencarian BARU, tapi exclude yang sudah selected
                items.forEach(item => {

                    // ⬇️ SKIP item yang SUDAH dipilih (Laptop tidak muncul lagi)
                    if (selectedIds.includes(String(item.id))) return;

                    const opt = new Option(
                        `${item.nama_aset} (Unit: ${item.nama_unit ?? 'N/A'})`,
                        item.id,
                        false,
                        false
                    );
                    $(opt).attr('data-summary', JSON.stringify(item.detil_summary || []));
                    asetSelectJQ.append(opt);
                });

                // Restore pilihan
                asetSelectJQ.val(selectedIds).trigger('change');

                asetSelectJQ.select2('open');

            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan saat mencari aset.');
            } finally {
                btnSearch.disabled = false;
                btnSearch.innerHTML = 'Cari';

                asetKeyword = '';
                const $searchField2 = $('.select2-container--open .select2-search__field');
                $searchField2.val('');
            }
        });
    });
</script>


<style>
    #modalCreatePengadaan .select2-results__option .table {
        font-size: 11px;
    }

    #modalCreatePengadaan .select2-results__option .table td {
        padding: 2px 4px;
        border-top: none;
    }

    /* Samakan gaya semua dropdown di dalam modal (LEBIH RAMPING) */
    #modalCreatePengadaan .form-select,
    #modalCreatePengadaan .select2-container--default .select2-selection--single,
    #modalCreatePengadaan .select2-container--default .select2-selection--multiple {
        border-radius: 0.45rem;
        border-color: #d0d7e2;
        background-color: #fff;
        min-height: 38px;
        /* TURUNKAN TINGGI */
        display: flex;
        align-items: center;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    /* Padding agar teks tidak terlalu tinggi */
    #modalCreatePengadaan .select2-selection__rendered {
        padding-left: 0.55rem !important;
        padding-right: 0.55rem !important;
        line-height: 34px !important;
        /* Sesuaikan agar vertikal pas */
    }

    /* Tinggi area klik Select2 (single-select) */
    #modalCreatePengadaan .select2-selection--single {
        height: 38px !important;
    }

    #modalCreatePengadaan .select2-selection__arrow {
        height: 38px !important;
    }

    /* Fokus tetap rapi */
    #modalCreatePengadaan .form-select:focus,
    #modalCreatePengadaan .select2-container--default .select2-selection--single:focus,
    #modalCreatePengadaan .select2-container--default .select2-selection--multiple:focus,
    #modalCreatePengadaan .select2-container--default.select2-container--open .select2-selection--single,
    #modalCreatePengadaan .select2-container--default.select2-container--open .select2-selection--multiple {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.12rem rgba(37, 99, 235, 0.18);
    }

    /* Sesuaikan juga tombol CARI agar sejajar */
    #modalCreatePengadaan .btn-search-aset {
        min-height: 38px;
        /* Turunkan */
        padding-inline: 1rem;
        border-radius: 0.45rem;
        display: inline-flex;
        align-items: center;
    }
</style>