<div class="modal fade" id="modalCreateProduk" tabindex="-1" aria-labelledby="modalCreateProdukLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-plus-circle-fill fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalCreateProdukLabel">
                        Tambah Produk Baru
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form Create --}}
            {{-- Perhatikan: 'enctype' penting untuk upload gambar --}}
            <form id="formCreateProduk" action="{{ route('portal-vendor.produk.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body pt-3">
                    <div class="row">

                        {{-- KHUSUS ADMIN: PILIH VENDOR --}}
                        @if (isset($isAdmin) && $isAdmin)
                            <div class="col-12 mb-3">
                                <label for="create_vendor_id" class="form-label bg-warning-subtle px-2 py-1 rounded">
                                    Pemilik Produk (Vendor) <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="create_vendor_id" name="vendor_id" required>
                                    <option value="">-- Pilih Vendor Pemilik --</option>
                                    @foreach ($vendors as $v)
                                        <option value="{{ $v->id }}">{{ $v->nama }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text text-muted">Sebagai Admin, Anda wajib menentukan pemilik produk
                                    ini.</div>
                                <div class="invalid-feedback"></div>
                            </div>
                        @endif
                        {{-- 1. Nama Produk --}}
                        <div class="col-12 mb-3">
                            <label for="create_nama" class="form-label">
                                Nama Produk / Barang <span class="text-danger">*</span>
                            </label>
                            {{-- Ubah placeholder --}}
                            <input type="text" class="form-control" id="create_nama" name="nama"
                                placeholder="Contoh: Laptop, Printer, AC Split (Tanpa Merk)" required>
                            <div class="form-text text-muted small">
                                Cukup isi nama jenis barang / produk. Merk dan Tipe diisi di kolom terpisah.
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="create_merk" class="form-label">Merk / Brand <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="create_merk" name="merk"
                                placeholder="Contoh: Lenovo" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="create_tipe" class="form-label">Tipe / Model <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="create_tipe" name="tipe"
                                placeholder="Contoh: Ideapad Slim 3i" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 2. Kategori --}}
                        <div class="col-md-6 mb-3">
                            <label for="create_kategori_id" class="form-label">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="create_kategori_id" name="marketplace_kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 3. Harga --}}
                        <div class="col-md-6 mb-3">
                            <label for="create_harga" class="form-label">
                                Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="create_harga" name="harga" min="0"
                                required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="create_stok" class="form-label">Stok Awal <span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="create_stok" name="stok" min="0"
                                value="1" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="create_satuan" class="form-label">Satuan <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="create_satuan" name="satuan"
                                placeholder="Contoh: Unit, Pcs, Box, Rim" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 4. Deskripsi --}}
                        <div class="col-12 mb-3">
                            <label for="create_deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="create_deskripsi" name="deskripsi" rows="3"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 5. Gambar --}}
                        <div class="col-12 mb-3">
                            <label for="create_gambar" class="form-label">Gambar Produk</label>
                            <input class="form-control" type="file" id="create_gambar" name="gambar"
                                accept="image/png, image/jpeg, image/webp">
                            <div class="invalid-feedback"></div>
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
