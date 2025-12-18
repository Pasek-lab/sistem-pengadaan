<div class="modal fade" id="modalCreateAsetHead" tabindex="-1" aria-labelledby="modalCreateAsetHeadLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-plus-circle-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalCreateAsetHeadLabel">
                        Form Tambah Kebutuhan Aset
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form --}}
            <form action="{{ route('aset-head.store') }}" method="POST" enctype="multipart/form-data">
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
                        {{-- Kolom Kiri --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_aset" class="form-label">Nama Aset<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="nama_aset" id="nama_aset"
                                    class="form-control mt-1 @error('nama_aset') is-invalid @enderror"
                                    value="{{ old('nama_aset') }}" placeholder="Contoh: PC All-in-One" required>
                                @error('nama_aset')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6 mb-3">
                                    <label for="jumlah" class="form-label">Jumlah<span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="jumlah" id="jumlah"
                                        class="form-control @error('jumlah') is-invalid @enderror"
                                        value="{{ old('jumlah') }}" min="1" required>
                                    @error('jumlah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tahun_aset" class="form-label">Tahun Aset<span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="tahun_aset" id="tahun_aset"
                                        class="form-control @error('tahun_aset') is-invalid @enderror"
                                        value="{{ old('tahun_aset') }}" placeholder="YYYY" required>
                                    @error('tahun_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6 mb-3">
                                    <label for="master_unit_id" class="form-label">Unit Pemakai<span
                                            class="text-danger">*</span></label>
                                    <select name="master_unit_id" id="master_unit_id"
                                        class="form-select js-select2 @error('master_unit_id') is-invalid @enderror"
                                        data-placeholder="Pilih Unit Pemakai…" required>
                                        <option></option>
                                        @foreach ($masterUnits as $unit)
                                            <option value="{{ $unit->id }}" @selected(old('master_unit_id', $activeUnitId) == $unit->id)>
                                                {{ $unit->nama_unit }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('master_unit_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="sumber_aset" class="form-label">Sumber Dana<span
                                            class="text-danger">*</span></label>

                                    <select name="sumber_aset" id="sumber_aset"
                                        class="form-select @error('sumber_aset') is-invalid @enderror" required>
                                        <option value="" disabled selected>— Pilih Sumber Aset —</option>
                                        <option value="PNBP/BLU"
                                            {{ old('sumber_aset') == 'PNBP/BLU' ? 'selected' : '' }}>PNBP/BLU</option>
                                        <option value="RM BOPTN"
                                            {{ old('sumber_aset') == 'RM BOPTN' ? 'selected' : '' }}>RM BOPTN</option>
                                        <option value="RM" {{ old('sumber_aset') == 'RM' ? 'selected' : '' }}>RM
                                        </option>
                                    </select>

                                    @error('sumber_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">
                            <div class="d-flex flex-column gap-1"> {{-- kasih jarak vertikal yang lega --}}
                                <label class="form-label">Klasifikasi Aset<span class="text-danger">*</span></label>

                                <select name="master_aset_lv1_id"
                                    class="form-select js-select2 @error('master_aset_lv1_id') is-invalid @enderror"
                                    data-placeholder="Pilih Level 1" required>
                                    <option></option>
                                    @foreach ($masterAsetLv1 as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('master_aset_lv1_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->kode }} - {{ $item->penjelasan }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="master_aset_lv2_id"
                                    class="form-select js-select2 @error('master_aset_lv2_id') is-invalid @enderror"
                                    data-placeholder="Pilih Level 2" disabled required>
                                    <option></option>
                                </select>

                                <select name="master_aset_lv3_id"
                                    class="form-select js-select2 @error('master_aset_lv3_id') is-invalid @enderror"
                                    data-placeholder="Pilih Level 3" disabled required>
                                    <option></option>
                                </select>

                                <select name="master_aset_lv4_id"
                                    class="form-select js-select2 @error('master_aset_lv4_id') is-invalid @enderror"
                                    data-placeholder="Pilih Level 4" disabled required>
                                    <option></option>
                                </select>

                                {{-- PERHATIKAN: ID DITAMBAHKAN DISINI (create_master_aset_lv5_id) --}}
                                <select name="master_aset_lv5_id" id="create_master_aset_lv5_id"
                                    class="form-select js-select2 @error('master_aset_lv5_id') is-invalid @enderror"
                                    data-placeholder="Pilih Level 5" disabled required>
                                    <option></option>
                                </select>

                                @error('master_aset_lv5_id')
                                    <div class="d-block invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>


                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan<span
                                    class="text-danger">*</span></label>
                            <textarea name="keterangan" id="keterangan" rows="3"
                                class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Info Section --}}
                    <hr>
                    <h5 class="mt-3 text-primary">Informasi Detil Aset (Template)</h5>
                    <div id="infoCreateAsetHead" class="alert alert-primary py-2 mb-3 border-0 rounded-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Isi data di bawah ini sebagai <strong>nilai default</strong> untuk semua item.
                        Data unik seperti Serial Number bisa diisi nanti setelah data dibuat.
                    </div>

                    {{-- Partial form-umum-detil --}}
                    @include('aset_head.partials.form-umum-detil', [
                        'prefix' => '',
                        'detail' => null,
                        'masterUnits' => $masterUnits ?? [],
                        'defaultUnitId' => old('master_unit_id'),
                        'hide_unit' => true,
                        'hide_photo' => true,
                        'hide_kondisi' => true,
                    ])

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

@push('scripts')
    <script>
        $(document).on('click', '#modalCreateAsetHead #btnIsiKlasifikasi', function() {
            // 1. Ambil ID
            let asetLv5Id = $('#create_master_aset_lv5_id').val();

            // 2. Validasi
            if (!asetLv5Id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aset Belum Dipilih',
                    text: 'Silakan pilih Nama Aset (Level 5) terlebih dahulu pada form di atas.'
                });
                return;
            }

            // 3. Konfirmasi
            Swal.fire({
                title: 'Isi Otomatis?',
                text: "Kolom Merk dan Tipe akan diisi sesuai klasifikasi aset yang dipilih.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Isi Otomatis!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const btn = $(this);
                    const originalBtnText = btn.html();
                    btn.prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-1"></span>Loading...');

                    $.ajax({
                        url: `/aset-head/get-klasifikasi/${asetLv5Id}`,
                        type: 'GET',
                        success: function(response) {
                            // 4. ISI FIELD (Target Spesifik Modal Create)
                            // Pastikan response key-nya 'merk' dan 'tipe' (sesuai controller baru)
                            $('#modalCreateAsetHead #merk').val(response.merk);
                            $('#modalCreateAsetHead #tipe').val(response.tipe);

                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                            });
                            Toast.fire({
                                icon: 'success',
                                title: 'Data berhasil diisi otomatis'
                            });
                        },
                        error: function(xhr) {
                            console.error(xhr);
                            Swal.fire('Gagal', 'Gagal mengambil data klasifikasi.', 'error');
                        },
                        complete: function() {
                            btn.prop('disabled', false).html(originalBtnText);
                        }
                    });
                }
            });
        });
    </script>
@endpush
