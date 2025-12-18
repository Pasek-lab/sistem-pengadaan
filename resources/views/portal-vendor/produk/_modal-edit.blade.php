<div class="modal fade" id="modalEditProduk" tabindex="-1" aria-labelledby="modalEditProdukLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:44px; height:44px;">
                        <i class="bi bi-pencil-square fs-4"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-primary" id="modalEditProdukLabel">
                        Edit Produk
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form Edit --}}
            {{-- Action diisi oleh JS, Method tetap POST (karena 'enctype'), tapi kita override dengan @method('PUT') --}}
            <form id="formEditProduk" action="#" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body pt-3">
                    <div class="row">

                        {{-- Container Select Vendor untuk Admin --}}
                        <div class="col-12 mb-3 d-none" id="edit_vendor_wrap">
                            <label for="edit_vendor_id" class="form-label bg-warning-subtle px-2 py-1 rounded">
                                Pemilik Produk (Vendor)
                            </label>
                            <select class="form-select" id="edit_vendor_id" name="vendor_id">
                                {{-- Option diisi via JS --}}
                            </select>
                        </div>

                        {{-- 1. Nama Produk --}}
                        <div class="col-12 mb-3">
                            <label for="edit_nama" class="form-label">
                                Nama Produk / Barang <span class="text-danger">*</span>
                            </label>

                            <input type="text" class="form-control" id="edit_nama" name="nama"
                                placeholder="Contoh: Laptop, Printer, AC Split (Tanpa Merk)" required>

                            {{-- Helper text agar vendor paham --}}
                            <div class="form-text text-muted small">
                                Cukup isi nama jenis produk / barang. Merk dan Tipe diisi di kolom terpisah.
                            </div>

                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_merk" class="form-label">Merk / Brand <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_merk" name="merk" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_tipe" class="form-label">Tipe / Model <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_tipe" name="tipe" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 2. Kategori --}}
                        <div class="col-md-6 mb-3">
                            <label for="edit_kategori_id" class="form-label">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="edit_kategori_id" name="marketplace_kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                {{-- @foreach ($kategori as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                                @endforeach --}}
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 3. Harga --}}
                        <div class="col-md-6 mb-3">
                            <label for="edit_harga" class="form-label">
                                Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="edit_harga" name="harga" min="0"
                                required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_stok" class="form-label">Stok Tersedia <span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="edit_stok" name="stok" min="0"
                                required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_satuan" class="form-label">Satuan <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_satuan" name="satuan" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 4. Deskripsi --}}
                        <div class="col-12 mb-3">
                            <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- 5. Gambar --}}
                        <div class="col-12 mb-3">
                            <label for="edit_gambar" class="form-label">Ganti Gambar Produk (Opsional)</label>
                            <input class="form-control" type="file" id="edit_gambar" name="gambar"
                                accept="image/png, image/jpeg, image/webp">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah gambar.</div>
                            <div class="invalid-feedback"></div>

                            {{-- Wadah untuk menampilkan gambar saat ini --}}
                            <div id="edit_gambar_preview_wrap" class="mt-3" style="display:none;">
                                <small class="text-muted">Gambar Saat Ini:</small><br>
                                <img id="edit_gambar_preview" src="" alt="Gambar Produk"
                                    class="img-thumbnail" style="max-height: 100px;">
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
