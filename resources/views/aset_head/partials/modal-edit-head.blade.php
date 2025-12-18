<div class="modal fade" id="modalEditAsetHead" tabindex="-1" aria-labelledby="modalEditAsetHeadLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable ">
        <div class="modal-content border-0 shadow-lg rounded-4">
            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:38px; height:38px;">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalEditPengadaanLabel">
                        Form Edit Kebutuhan Aset
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="formEditAsetHead" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    {{-- MENAMPILKAN SEMUA ERROR VALIDASI DI ATAS --}}
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <h5 class="alert-heading">Terjadi Kesalahan Validasi</h5>
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="row">
                        {{-- Kolom Kiri --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_nama_aset" class="form-label">Nama Aset</label>
                                <input type="text" name="nama_aset" id="edit_nama_aset" class="form-control  mt-1 @error('nama_aset') is-invalid @enderror" required>
                                @error('nama_aset')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_jumlah" class="form-label">Jumlah</label>
                                    <input type="number" name="jumlah" id="edit_jumlah" class="form-control @error('jumlah') is-invalid @enderror" min="1" required>
                                    @error('jumlah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="edit_tahun_aset" class="form-label">Tahun Aset</label>
                                    <input type="number" name="tahun_aset" id="edit_tahun_aset" class="form-control @error('tahun_aset') is-invalid @enderror" required>
                                    @error('tahun_aset')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_master_unit_id" class="form-label">Unit Pemakai</label>
                                    <select
                                        name="master_unit_id"
                                        id="edit_master_unit_id"
                                        class="form-select js-select2"
                                        data-placeholder="-- Pilih Unit --"
                                        data-dropdown-parent="#modalEditAsetHead"
                                        required>
                                        <option></option> {{-- diperlukan untuk allowClear + placeholder --}}
                                        @foreach($masterUnits as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                                        @endforeach
                                    </select>
                                    @error('master_unit_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="edit_sumber_aset" class="form-label">Sumber Aset</label>
                                    <input type="text" name="sumber_aset" id="edit_sumber_aset" class="form-control @error('sumber_aset') is-invalid @enderror" required>
                                    @error('sumber_aset')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                        </div>
                        

                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">
                            <div class="d-flex flex-column gap-1">
                                <label class="form-label">Klasifikasi Aset</label>
                                <select name="master_aset_lv1_id" id="edit_master_aset_lv1_id" class="form-select mb-2 js-select2 @error('master_aset_lv1_id') is-invalid @enderror" 
                                data-placeholder="Pilih Level 1" required>
                                    <option></option>
                                    @foreach($masterAsetLv1 as $item)
                                    <option value="{{ $item->id }}">{{ $item->kode }} - {{ $item->penjelasan }}</option>
                                    @endforeach
                                </select>
                                <select name="master_aset_lv2_id" id="edit_master_aset_lv2_id" class="form-select mb-2 js-select2 @error('master_aset_lv2_id') is-invalid @enderror" data-placeholder="Pilih Level 2" required>
                                    {{-- Opsi diisi oleh JS --}}
                                </select>
                                <select name="master_aset_lv3_id" id="edit_master_aset_lv3_id" class="form-select mb-2 js-select2 @error('master_aset_lv3_id') is-invalid @enderror" data-placeholder="Pilih Level 3" required>
                                    {{-- Opsi diisi oleh JS --}}
                                </select>
                                <select name="master_aset_lv4_id" id="edit_master_aset_lv4_id" class="form-select mb-2 js-select2 @error('master_aset_lv4_id') is-invalid @enderror" data-placeholder="Pilih Level 4" required>
                                    {{-- Opsi diisi oleh JS --}}
                                </select>
                                <select name="master_aset_lv5_id" id="edit_master_aset_lv5_id" class="form-select js-select2 @error('master_aset_lv5_id') is-invalid @enderror" data-placeholder="Pilih Level 5" required>
                                    {{-- Opsi diisi oleh JS --}}
                                </select>
                                @error('master_aset_lv5_id')
                                <div class="d-block invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                                <label for="edit_keterangan" class="form-label">Keterangan</label>
                                <textarea name="keterangan" id="edit_keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror"></textarea>
                                @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"> 
                        Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>