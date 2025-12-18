@extends('layouts.app')
@section('page_title', 'Detail Kebutuhan Aset')

{{-- Breadcrumb --}}
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="#" class="text-decoration-none text-secondary">Pengadaan</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('aset-head.index') }}" class="text-decoration-none text-secondary">Daftar Kebutuhan</a>
</li>
<li class="breadcrumb-item active text-black" aria-current="page">
    Detail
</li>
@endsection

@section('content')
@include('partials._toasts')
<div class="container-fluid">
    <div class="row">
        {{-- Kartu Informasi Aset Head --}}
        <div class="col-12 my-4">
            <div class="card border-0 shadow-sm overflow-hidden">
                {{-- HEADER --}}
                <div class="bg-primary bg-opacity-10 border-bottom px-4 pt-3 pb-2">
                    <h5 class="fw-semibold text-primary mb-0">
                        <i class="bi bi-info-circle me-2"></i> Informasi Kebutuhan Aset
                    </h5>
                </div>

                {{-- BODY --}}
                <div class="card-body px-4 py-4">
                    <div class="row g-4">
                        {{-- KIRI --}}
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                {{-- ✅ Tambahkan baris STATUS di atas Nama Aset --}}
                                @php
                                [$statusText, $statusClass] = match ((int) ($asetHead->status ?? 0)) {
                                1 => ['Kebutuhan', 'bg-primary text-white'],
                                2 => ['Revisi', 'bg-warning text-dark'],
                                3 => ['Disetujui', 'bg-success text-white'],
                                4 => ['Pengadaan', 'bg-info text-white'],
                                5 => ['Realisasi', 'bg-success text-white'],
                                6 => ['Diputihkan', 'bg-secondary text-white'],
                                default => ['Tidak Diketahui', 'bg-secondary text-white'],
                                };
                                @endphp
                                <dt class="col-sm-4">Status</dt>
                                <dd class="col-sm-8">
                                    <span class="badge {{ $statusClass }} px-3 py-2">{{ $statusText }}</span>
                                </dd>

                                {{-- Lanjut ke data lainnya --}}
                                <dt class="col-sm-4">Nama Aset</dt>
                                <dd class="col-sm-8">{{ $asetHead->nama_aset }}</dd>

                                <dt class="col-sm-4">Unit</dt>
                                <dd class="col-sm-8">{{ $asetHead->masterUnit->nama_unit ?? 'N/A' }}</dd>

                                <dt class="col-sm-4">Tahun Aset</dt>
                                <dd class="col-sm-8">{{ $asetHead->tahun_aset }}</dd>
                            </dl>
                        </div>

                        {{-- KANAN --}}
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Sumber</dt>
                                <dd class="col-sm-8">{{ $asetHead->sumber_aset }}</dd>

                                <dt class="col-sm-4">Jumlah</dt>
                                <dd class="col-sm-8">{{ $asetHead->jumlah }} Unit</dd>

                                <dt class="col-sm-4">Kategori</dt>
                                <dd class="col-sm-8">
                                    @php
                                    $kode = optional($asetHead->masterAsetLv5)->kode;
                                    $desk = optional($asetHead->masterAsetLv5)->penjelasan;
                                    @endphp
                                    @if ($kode)
                                    <span
                                        class="badge bg-light text-body border font-monospace me-2">{{ $kode }}</span>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
                                    <br>
                                    <small class="text-muted">{{ $desk ?? '' }}</small>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        {{-- Daftar Detil Aset --}}
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">

                        {{-- 1. Judul (Tetap di kiri) --}}
                        <h5 class="card-title mb-0">Rincian Detil Aset ({{ $asetHead->details->count() }} dari
                            {{ $asetHead->jumlah }})
                        </h5>

                        {{-- 2. Buat grup untuk kedua tombol (Akan ada di kanan) --}}
                        <div class="d-flex align-items-center gap-2">

                            {{-- Tombol Tambah Detil --}}
                            <button class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#modalTambahAsetDetil">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Detil Aset
                            </button>

                            {{-- TOMBOL AKSI MASSAL BARU --}}
                            <button class="btn btn-secondary" id="bulkActionButton" data-bs-toggle="modal"
                                data-bs-target="#modalBulkEditAsetDetil" disabled>
                                <i class="bi bi-pencil-square me-1"></i> Edit Item Terpilih (0)
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                        <label class="form-check-label" for="selectAllCheckbox">
                            Pilih Semua Item
                        </label>
                    </div>
                    <div class="accordion" id="asetDetailAccordion">
                        @forelse ($asetHead->details as $detail)
                        @include('aset_head.partials.detil-row', [
                        'detail' => $detail,
                        'loop' => $loop,
                        'asetHead' => $asetHead,
                        ])
                        @empty
                        <div class="alert alert-info text-center">
                            Belum ada data detil aset yang ditambahkan.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Panggil semua modal dengan semua data yang diperlukan --}}
@include('aset_head.partials.modal-tambah-detil', [
'asetHead' => $asetHead,
'masterUnits' => $masterUnits,
])
@include('aset_head.partials.modal-edit-detil', [
'asetHead' => $asetHead,
'masterUnits' => $masterUnits,
])
@include('aset_head.partials.modal-bulk-edit', [
'masterUnits' => $masterUnits,
'asetHead' => $asetHead,
])
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- 1. Ambil semua elemen yang kita butuhkan ---
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const allItemCheckboxes = document.querySelectorAll('.bulk-select-item');
        const bulkActionButton = document.getElementById('bulkActionButton');
        const bulkModal = document.getElementById('modalBulkEditAsetDetil');
        const bulkIdsContainer = document.getElementById('bulk-ids-container');

        // --- 2. Fungsi untuk update tombol Aksi Massal ---
        function updateBulkActionButton() {
            const selectedCount = document.querySelectorAll('.bulk-select-item:checked').length;

            if (selectedCount > 0) {
                bulkActionButton.disabled = false;
                bulkActionButton.innerHTML =
                    `<i class="bi bi-pencil-square me-1"></i> Edit Item Terpilih (${selectedCount})`;
            } else {
                bulkActionButton.disabled = true;
                bulkActionButton.innerHTML = `<i class="bi bi-pencil-square me-1"></i> Edit Item Terpilih (0)`;
            }
        }

        // --- 3. Event listener untuk "Pilih Semua" ---
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                allItemCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateBulkActionButton();
            });
        }

        // --- 4. Event listener untuk setiap checkbox item ---
        allItemCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                // Jika ada 1 yang tidak tercentang, "Pilih Semua" batal
                if (!this.checked) {
                    selectAllCheckbox.checked = false;
                }
                // Cek jika semua tercentang
                else if (document.querySelectorAll('.bulk-select-item:checked').length ===
                    allItemCheckboxes.length) {
                    selectAllCheckbox.checked = true;
                }
                updateBulkActionButton();
            });
        });

        // --- 5. Event listener SAAT MODAL AKSI MASSAL DIBUKA ---
        if (bulkModal) {
            bulkModal.addEventListener('show.bs.modal', function(event) {
                // Kosongkan container ID lama
                bulkIdsContainer.innerHTML = '';

                // Ambil semua ID yang tercentang
                const selectedCheckboxes = document.querySelectorAll('.bulk-select-item:checked');

                if (selectedCheckboxes.length === 0) {
                    event.preventDefault();
                    return;
                }

                // Masukkan semua ID ke dalam form sebagai input hidden
                selectedCheckboxes.forEach(checkbox => {
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'ids[]'; // Kirim sebagai array 'ids'
                    hiddenInput.value = checkbox.value;
                    bulkIdsContainer.appendChild(hiddenInput);
                });

                // Reset isi form modal
                this.querySelector('form').reset();
                if (typeof $ !== 'undefined') {
                    $(this.querySelector('form')).find('.js-select2').val(null).trigger('change');
                }
            });
        }

        // --- 6. Modal Edit Detil ---
        const modalEditDetil = document.getElementById('modalEditAsetDetil');
        if (modalEditDetil) {
            modalEditDetil.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                if (!button) return;

                // 1. Ambil data JSON.
                const detail = JSON.parse(button.getAttribute('data-detail'));
                const form = this.querySelector('form');

                // 2. Reset form
                form.reset();
                if (typeof $ !== 'undefined') {
                    $(form).find('.js-select2').val(null).trigger('change');
                }

                // 3. Mengisi data umum
                form.querySelector('#edit_merk').value = detail.merk ?? '';
                form.querySelector('#edit_tipe').value = detail.tipe ?? '';
                form.querySelector('#edit_serial_number').value = detail.serial_number ?? '';
                form.querySelector('#edit_nilai_perolehan_awal').value = detail.nilai_perolehan_awal ?? '';
                form.querySelector('#edit_kondisi').value = detail.kondisi ?? 'B';
                form.querySelector('#edit_is_boleh_pinjam').value = detail.is_boleh_pinjam ? '1' : '0';

                const unitSelect = form.querySelector('#edit_master_unit_id');
                if (unitSelect) {
                    unitSelect.value = detail.master_unit_id ?? '';
                    if (typeof $ !== 'undefined') {
                        $(unitSelect).trigger('change');
                    }
                }
                form.querySelector('#edit_catatan_pengisi').value = detail.catatan_pengisi ?? '';

                // 4. Mengisi data spesifik
                // A. Spesifik Tanah
                if (detail.detail_tanah) {
                    const data = detail.detail_tanah;
                    form.querySelector('#edit_nomor_sertifikat').value = data.nomor_sertifikat ?? '';
                    form.querySelector('#edit_status_sertifikat').value = data.status_sertifikat ?? '';
                    form.querySelector('#edit_no_psp').value = data.no_psp ?? '';
                    form.querySelector('#edit_luas').value = data.luas ?? '';
                    form.querySelector('#edit_penggunaan').value = data.penggunaan ?? '';
                    form.querySelector('#edit_provinsi').value = data.provinsi ?? '';
                    form.querySelector('#edit_kab_kota').value = data.kab_kota ?? '';
                    form.querySelector('#edit_kecamatan').value = data.kecamatan ?? '';
                    form.querySelector('#edit_kel_desa').value = data.kel_desa ?? '';
                    form.querySelector('#edit_alamat').value = data.alamat ?? '';
                    form.querySelector('#edit_koordinat').value = data.koordinat ?? '';
                }

                // B. Spesifik Gedung
                if (detail.detail_gedung) {
                    const data = detail.detail_gedung;
                    form.querySelector('#edit_nama_bangunan').value = data.nama_bangunan ?? '';
                    form.querySelector('#edit_type').value = data.type ?? '';
                    form.querySelector('#edit_luas_bangunan').value = data.luas_bangunan ?? '';
                    form.querySelector('#edit_jumlah_lantai').value = data.jumlah_lantai ?? '';
                    form.querySelector('#edit_tahun_bangun').value = data.tahun_bangun ?? '';
                    form.querySelector('#edit_konstruksi').value = data.konstruksi ?? '';
                    form.querySelector('#edit_no_sk_psp').value = data.no_sk_psp ?? '';
                    form.querySelector('#edit_tgl_perolehan').value = data.tgl_perolehan ?? '';
                    form.querySelector('#edit_umur_ekonomis').value = data.umur_ekonomis ?? '';
                    form.querySelector('#edit_fungsi').value = data.fungsi ?? '';
                    form.querySelector('#edit_koordinat').value = data.koordinat ?? '';
                }

                // C. Spesifik Peralatan & Mesin
                const pm = detail.detail_peralatan_mesin;
                if (pm) {
                    form.querySelector('#edit_pabrikan').value = pm.pabrikan || '';
                    form.querySelector('#edit_pm_tipe').value = pm.tipe || '';
                    form.querySelector('#edit_pm_nomor_seri').value = pm.nomor_seri || '';
                    form.querySelector('#edit_tahun_buat').value = pm.tahun_buat || '';
                    form.querySelector('#edit_kapasitas').value = pm.kapasitas || '';
                    form.querySelector('#edit_no_polisi').value = pm.no_polisi || '';
                    form.querySelector('#edit_no_rangka').value = pm.no_rangka || '';
                    form.querySelector('#edit_no_mesin').value = pm.no_mesin || '';
                    form.querySelector('#edit_no_bpkb').value = pm.no_bpkb || '';
                    form.querySelector('#edit_no_stnk').value = pm.no_stnk || '';
                    form.querySelector('#edit_kapasitas_mesin').value = pm.kapasitas_mesin || '';
                    form.querySelector('#edit_warna').value = pm.warna || '';
                    form.querySelector('#edit_processor').value = pm.processor || '';
                    form.querySelector('#edit_ram').value = pm.ram || '';
                    form.querySelector('#edit_storage').value = pm.storage || '';
                    form.querySelector('#edit_os').value = pm.os || '';
                    form.querySelector('#edit_spesifikasi_teknis').value = pm.spesifikasi_teknis || '';
                }

                // D. Spesifik Jalan & Jaringan
                if (detail.detail_jalan_jaringan) {
                    const jj = detail.detail_jalan_jaringan;
                    form.querySelector('#edit_panjang').value = jj.panjang ?? '';
                    form.querySelector('#edit_lebar').value = jj.lebar ?? '';
                    form.querySelector('#edit_jenis_konstruksi').value = jj.jenis_konstruksi ?? '';
                    form.querySelector('#edit_tahun_bangun').value = jj.tahun_bangun ?? '';
                    form.querySelector('#edit_jj_kondisi').value = jj.kondisi ?? '';
                }

                // E. Spesifik Aset Tetap Lainnya
                if (detail.detail_aset_tetap_lainnya) {
                    const atl = detail.detail_aset_tetap_lainnya;
                    form.querySelector('#edit_jenis').value = atl.jenis ?? '';
                    form.querySelector('#edit_identifikasi_khusus').value = atl.identifikasi_khusus ?? '';
                    form.querySelector('#edit_pencipta').value = atl.pencipta ?? '';
                    form.querySelector('#edit_tahun_terbit').value = atl.tahun_terbit ?? '';
                    form.querySelector('#edit_deskripsi').value = atl.deskripsi ?? '';
                }

                // F. Spesifik KDP
                if (detail.detail_kdp) {
                    const kdp = detail.detail_kdp;
                    form.querySelector('#edit_nama_proyek').value = kdp.nama_proyek ?? '';
                    form.querySelector('#edit_tahun_anggaran').value = kdp.tahun_anggaran ?? '';
                    form.querySelector('#edit_nilai_kontrak').value = kdp.nilai_kontrak ?? '';
                    form.querySelector('#edit_progres').value = kdp.progres ?? '';
                    form.querySelector('#edit_kontraktor').value = kdp.kontraktor ?? '';
                    form.querySelector('#edit_rencana_selesai').value = kdp.rencana_selesai ?? '';
                }

                // G. Spesifik Takberwujud
                if (detail.detail_takberwujud) {
                    const tb = detail.detail_takberwujud;
                    form.querySelector('#edit_tb_jenis').value = tb.jenis ?? '';
                    form.querySelector('#edit_nomor_registrasi').value = tb.nomor_registrasi ?? '';
                    form.querySelector('#edit_pemegang_hak').value = tb.pemegang_hak ?? '';
                    form.querySelector('#edit_masa_berlaku').value = tb.masa_berlaku ?? '';
                    form.querySelector('#edit_tb_deskripsi').value = tb.deskripsi ?? '';
                }

                // 5. Set Form Action URL
                const updateUrl = `{{ url('aset-detil') }}/${detail.id}`;
                form.setAttribute('action', updateUrl);
            });
        }

        // --- 7. Logika untuk membuka kembali modal jika ada error validasi ---
        @if($errors -> any())
            (function() {
                if ("{{ old('form_type') }}" === 'create_detil') {
                    const modalTambah = new bootstrap.Modal(document.getElementById('modalTambahAsetDetil'));
                    modalTambah.show();
                } else if ("{{ old('form_type') }}" === 'edit_detil') {
                    const modalEdit = new bootstrap.Modal(document.getElementById('modalEditAsetDetil'));
                    const form = modalEdit._element.querySelector('form');
                    const errorEditId = "{{ session('error_edit_id') }}";

                    if (errorEditId && form) {
                        const updateUrl = `{{ url('aset-detil') }}/${errorEditId}`;
                        form.setAttribute('action', updateUrl);
                        modalEdit.show();
                    } else {
                        modalEdit.show();
                    }
                }
            })();
        @endif

        // --- 3. Submit form edit via AJAX (AGAR TIDAK MENAMPILKAN JSON POLOS) ---
        const formEdit = modalEditDetil.querySelector('form');
        if (formEdit) {
            formEdit.addEventListener('submit', function(e) {
                e.preventDefault();

                const submitBtn = formEdit.querySelector('.btn-submit-edit') || formEdit.querySelector('[type="submit"]');
                const originalText = submitBtn ? submitBtn.innerHTML : '';

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...';
                }

                const formData = new FormData(formEdit);

                fetch(formEdit.action, {
                        method: formEdit.method || 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => {
                                throw err;
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            showGlobalToast(data.success, 'success');

                            const modalInstance = bootstrap.Modal.getInstance(modalEditDetil);
                            if (modalInstance) modalInstance.hide();

                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            showGlobalToast(data.error || 'Gagal memperbarui detil aset.', 'danger');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);

                        // error validasi dari Laravel: { errors: { field: [msg] } }
                        if (error.errors) {
                            let html = '<ul class="mb-0 small">';
                            Object.values(error.errors).forEach(msgArr => {
                                msgArr.forEach(msg => {
                                    html += `<li>${msg}</li>`;
                                });
                            });
                            html += '</ul>';

                            showGlobalToast(html, 'danger');
                        } else {
                            showGlobalToast(error.message || 'Terjadi kesalahan pada server.', 'danger');
                        }
                    })
                    .finally(() => {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalText;
                        }
                    });
            });
        }

        // --- 8. Handle Form Tambah Detil Aset ---
        const formTambah = document.getElementById('formTambahDetilAset');
        if (formTambah) {
            formTambah.addEventListener('submit', function(e) {
                e.preventDefault();

                const submitBtn = this.querySelector('.btn-submit-create');
                const originalText = submitBtn.innerHTML;

                // Tampilkan loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...';

                // Kirim form via AJAX
                const formData = new FormData(this);

                fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => {
                                throw err;
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Tampilkan toast sukses
                            showGlobalToast(data.success, 'success');

                            // Tutup modal
                            const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambahAsetDetil'));
                            if (modal) {
                                modal.hide();
                            }

                            // Refresh halaman setelah 1.5 detik
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            throw new Error(data.error || 'Terjadi kesalahan');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);

                        if (error.errors) {
                            let html = '<ul class="mb-0 small">';
                            Object.values(error.errors).forEach(msgArr => {
                                msgArr.forEach(msg => {
                                    html += `<li>${msg}</li>`;
                                });
                            });
                            html += '</ul>';

                            showGlobalToast(html, 'danger');
                        } else {
                            showGlobalToast(error.message || 'Terjadi kesalahan pada server.', 'danger');
                        }
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });

            });
        }

        // --- Handle Form Bulk Edit Aset Detil ---
        const formBulkEdit = document.getElementById('formBulkEditAsetDetil');
        if (formBulkEdit) {
            formBulkEdit.addEventListener('submit', function(e) {
                e.preventDefault();

                const submitBtn = this.querySelector('.btn-primary');
                const originalText = submitBtn.innerHTML;

                // tampilkan loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...';

                const formData = new FormData(this);

                fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showGlobalToast(data.success, 'success');

                            // Tutup modal
                            const modal = bootstrap.Modal.getInstance(document.getElementById('modalBulkEditAsetDetil'));
                            if (modal) modal.hide();

                            // Refresh halaman atau datatable setelah 1.5 detik
                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            showGlobalToast(data.error || 'Terjadi kesalahan saat update massal.', 'danger');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showGlobalToast('Terjadi kesalahan koneksi ke server.', 'danger');
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });
            });
        }
    });
</script>
@endpush