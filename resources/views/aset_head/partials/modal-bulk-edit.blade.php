<div class="modal fade" id="modalBulkEditAsetDetil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Aksi Massal (Bulk Edit)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formBulkEditAsetDetil" action="{{ route('aset-detil.bulk-update') }}" method="POST">
                @csrf
                @method('PATCH')

                {{-- Ini adalah tempat kita menyimpan ID yang akan di-update --}}
                <div id="bulk-ids-container">
                    {{-- JavaScript akan mengisi input hidden di sini --}}
                </div>

                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Hanya field yang diisi yang akan diperbarui untuk item-item yang dipilih.
                        Biarkan kosong jika tidak ingin mengubah.
                    </div>

                    {{-- =================================== --}}
                    {{-- == BAGIAN FORM INFORMASI UMUM == --}}
                    {{-- =================================== --}}
                    <h6 class="text-muted">Edit Massal Info Umum</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_merk" class="form-label">Ubah Merk Menjadi:</label>
                                <input type="text" name="merk" id="bulk_merk" class="form-control"
                                    placeholder="Biarkan kosong jika tidak diubah">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_tipe" class="form-label">Ubah Tipe Menjadi:</label>
                                <input type="text" name="tipe" id="bulk_tipe" class="form-control"
                                    placeholder="Biarkan kosong jika tidak diubah">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_kondisi" class="form-label">Ubah Kondisi Menjadi:</label>
                                <select name="kondisi" id="bulk_kondisi" class="form-select">
                                    <option value="">-- Biarkan (Tidak Diubah) --</option>
                                    <option value="B">Baik (B)</option>
                                    <option value="RR">Rusak Ringan (RR)</option>
                                    <option value="RB">Rusak Berat (RB)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_is_boleh_pinjam" class="form-label">Ubah Status Pinjam Menjadi:</label>
                                <select name="is_boleh_pinjam" id="bulk_is_boleh_pinjam" class="form-select">
                                    <option value="">-- Biarkan (Tidak Diubah) --</option>
                                    <option value="1">Boleh Dipinjam</option>
                                    <option value="0">Tidak Boleh Dipinjam</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_nilai_perolehan_awal" class="form-label">Ubah Nilai Perolehan Awal (Rp)
                                    Menjadi:</label>
                                <input type="number" name="nilai_perolehan_awal" id="bulk_nilai_perolehan_awal"
                                    class="form-control" placeholder="Biarkan kosong jika tidak diubah" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_master_unit_id" class="form-label">Pindahkan Unit Penempatan
                                    Ke:</label>
                                <select name="master_unit_id" id="bulk_master_unit_id" class="form-select js-select2"
                                    data-placeholder="Pilih Unit Penempatan…">
                                    <option></option>
                                    @foreach ($masterUnits as $unit)
                                    <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- ========================================= --}}
                    {{-- == BAGIAN FORM SPESIFIK (KONDISIONAL) == --}}
                    {{-- ========================================= --}}

                    {{-- Tampil jika ini Aset Gedung --}}
                    @if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.gedung'))
                    <hr>
                    <h6 class="text-muted">Edit Massal Info Spesifik Gedung</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_type" class="form-label">Tipe Bangunan</label>
                                <input type="text" name="type" id="bulk_type" class="form-control"
                                    placeholder="Contoh: Permanen">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_luas_bangunan" class="form-label">Luas Bangunan (m²)</label>
                                <input type="number" step="0.01" name="luas_bangunan" id="bulk_luas_bangunan"
                                    class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_jumlah_lantai" class="form-label">Jumlah Lantai</label>
                                <input type="number" name="jumlah_lantai" id="bulk_jumlah_lantai"
                                    class="form-control" min="1">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_tgl_perolehan" class="form-label">Tgl. Perolehan</label>
                                <input type="date" name="tgl_perolehan" id="bulk_tgl_perolehan"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_tahun_bangun" class="form-label">Tahun Bangun</label>
                                <input type="number" name="tahun_bangun" id="bulk_tahun_bangun"
                                    class="form-control" placeholder="YYYY" min="1000"
                                    max="{{ date('Y') }}">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_konstruksi" class="form-label">Konstruksi</label>
                                <input type="text" name="konstruksi" id="bulk_konstruksi"
                                    class="form-control" placeholder="Contoh: Beton Bertulang">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_fungsi" class="form-label">Fungsi</label>
                                <input type="text" name="fungsi" id="bulk_fungsi" class="form-control"
                                    placeholder="Contoh: Ruang Kelas">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_umur_ekonomis" class="form-label">Umur Ekonomis (Tahun)</label>
                                <input type="number" name="umur_ekonomis" id="bulk_umur_ekonomis"
                                    class="form-control" min="0">
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">*Hanya field non-unik yang bisa diubah massal. Untuk 'Nama Bangunan',
                        'No. SK PSP', dan 'Koordinat' silakan edit satu per satu.</small>
                    @endif

                    {{-- Tampil jika ini Aset Tanah --}}
                    @if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.tanah'))
                    <hr>
                    <h6 class="text-muted">Edit Massal Info Spesifik Tanah</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_status_sertifikat" class="form-label">Status Sertifikat</label>
                                <input type="text" name="status_sertifikat" id="bulk_status_sertifikat"
                                    class="form-control" placeholder="Contoh: Hak Pakai">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_no_psp" class="form-label">Nomor PSP</label>
                                <input type="text" name="no_psp" id="bulk_no_psp" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_luas" class="form-label">Luas Tanah (m²)</label>
                                <input type="number" step="0.01" name="luas" id="bulk_luas"
                                    class="form-control" min="0">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_penggunaan" class="form-label">Penggunaan</label>
                                <input type="text" name="penggunaan" id="bulk_penggunaan"
                                    class="form-control" placeholder="Contoh: Lahan Parkir">
                            </div>
                            {{-- <div class="mb-3">
                                    <label for="bulk_koordinat" class="form-label">Koordinat</label>
                                    <input type="text" name="koordinat" id="bulk_koordinat" class="form-control"
                                        placeholder="Contoh: -8.1158, 115.0911">
                                </div> --}}
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_alamat" class="form-label">Alamat</label>
                                <textarea name="alamat" id="bulk_alamat" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="bulk_provinsi" class="form-label">Provinsi</label>
                                <input type="text" name="provinsi" id="bulk_provinsi" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_kab_kota" class="form-label">Kabupaten/Kota</label>
                                <input type="text" name="kab_kota" id="bulk_kab_kota" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_kecamatan" class="form-label">Kecamatan</label>
                                <input type="text" name="kecamatan" id="bulk_kecamatan" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_kel_desa" class="form-label">Kelurahan/Desa</label>
                                <input type="text" name="kel_desa" id="bulk_kel_desa" class="form-control">
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">*Hanya field non-unik yang bisa diubah massal. Untuk 'Nomor
                        Sertifikat', 'Link Sertifikat', dan 'Koordinat', silakan edit satu per satu.</small>
                    @endif

                    {{-- Tampil jika ini Aset Peralatan & Mesin --}}
                    @if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.peralatan'))
                    <hr>
                    <h6 class="text-muted">Edit Massal Info Spesifik Peralatan & Mesin</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_pabrikan" class="form-label">Pabrikan</label>
                                <input type="text" name="pabrikan" id="bulk_pabrikan" class="form-control"
                                    placeholder="Contoh: Dell, Honda">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_tahun_buat" class="form-label">Tahun Pembuatan</label>
                                <input type="number" name="tahun_buat" id="bulk_tahun_buat"
                                    class="form-control" placeholder="YYYY" min="1900"
                                    max="{{ date('Y') + 1 }}">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_kapasitas" class="form-label">Kapasitas</label>
                                <input type="text" name="kapasitas" id="bulk_kapasitas" class="form-control"
                                    placeholder="Contoh: 1000 Watt, 2 PK">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_warna" class="form-label">Warna</label>
                                <input type="text" name="warna" id="bulk_warna" class="form-control"
                                    placeholder="Contoh: Hitam, Putih">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_processor" class="form-label">Processor</label>
                                <input type="text" name="processor" id="bulk_processor" class="form-control"
                                    placeholder="Contoh: Core i5">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_ram" class="form-label">RAM</label>
                                <input type="text" name="ram" id="bulk_ram" class="form-control"
                                    placeholder="Contoh: 8GB DDR4">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_storage" class="form-label">Storage</label>
                                <input type="text" name="storage" id="bulk_storage" class="form-control"
                                    placeholder="Contoh: 512GB SSD">
                            </div>
                            <div class="mb-3">
                                <label for="bulk_os" class="form-label">Operating System</label>
                                <input type="text" name="os" id="bulk_os" class="form-control"
                                    placeholder="Contoh: Windows 11 Pro">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="bulk_spesifikasi_teknis" class="form-label">Spesifikasi Teknis
                                    Lainnya</label>
                                <textarea name="spesifikasi_teknis" id="bulk_spesifikasi_teknis" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">*Field unik (No. Rangka, No. Mesin, No. Polisi, BPKB, STNK) hanya
                        bisa diubah satu per satu.</small>
                    @endif

                    {{-- Tampil jika ini Aset Jalan & Jaringan --}}
                    @if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.jalan'))
                    <hr>
                    <h6 class="text-muted">Edit Massal Info Spesifik Jalan & Jaringan</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_panjang" class="form-label">Panjang (meter)</label>
                                <input type="number" step="0.01" name="panjang" id="bulk_panjang"
                                    class="form-control" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_lebar" class="form-label">Lebar (meter)</label>
                                <input type="number" step="0.01" name="lebar" id="bulk_lebar"
                                    class="form-control" min="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_jenis_konstruksi" class="form-label">Jenis Konstruksi</label>
                                <input type="text" name="jenis_konstruksi" id="bulk_jenis_konstruksi"
                                    class="form-control" placeholder="Contoh: Aspal, Paving">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_tahun_bangun" class="form-label">Tahun Bangun/Pengadaan</label>
                                <input type="number" name="tahun_bangun" id="bulk_tahun_bangun"
                                    class="form-control" placeholder="YYYY" min="1900"
                                    max="{{ date('Y') + 1 }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_jj_kondisi" class="form-label">Kondisi Spesifik</label>
                                <input type="text" name="jj_kondisi" {{-- <--- PERBAIKAN --}}
                                    id="bulk_jj_kondisi" {{-- <--- PERBAIKAN --}} class="form-control"
                                    placeholder="Contoh: Aspal Baik, Paving Retak">
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Tampil jika ini Aset Tetap Lainnya --}}
                    @if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.atl'))
                    <hr>
                    <h6 class="text-muted">Edit Massal Info Aset Tetap Lainnya</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_jenis" class="form-label">Jenis</label>
                                <input type="text" name="jenis" id="bulk_jenis" class="form-control"
                                    placeholder="Contoh: Lukisan, Koleksi Buku">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_pencipta" class="form-label">Pencipta/Pengarang</label>
                                <input type="text" name="pencipta" id="bulk_pencipta" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_tahun_terbit" class="form-label">Tahun Terbit/Dibuat</label>
                                <input type="number" name="tahun_terbit" id="bulk_tahun_terbit"
                                    class="form-control" placeholder="YYYY" min="1500"
                                    max="{{ date('Y') + 1 }}">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="bulk_deskripsi" class="form-label">Deskripsi Singkat</label>
                                <textarea name="deskripsi" id="bulk_deskripsi" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">*Field 'Identifikasi Khusus' hanya bisa diubah satu per satu.</small>
                    @endif

                    {{-- Tampil jika ini Aset KDP --}}
                    @if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.kdp'))
                    <hr>
                    <h6 class="text-muted">Edit Massal Info Konstruksi Dalam Pengerjaan (KDP)</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_nama_proyek" class="form-label">Nama Proyek</label>
                                <input type="text" name="nama_proyek" id="bulk_nama_proyek"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_tahun_anggaran" class="form-label">Tahun Anggaran</label>
                                <input type="number" name="tahun_anggaran" id="bulk_tahun_anggaran"
                                    class="form-control" placeholder="YYYY" min="2000"
                                    max="{{ date('Y') + 1 }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_progres" class="form-label">Progres (%)</label>
                                <input type="number" name="progres" id="bulk_progres" class="form-control"
                                    min="0" max="100">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_kontraktor" class="form-label">Kontraktor Pelaksana</label>
                                <input type="text" name="kontraktor" id="bulk_kontraktor"
                                    class="form-control" placeholder="Contoh: PT. Karya Bangsa">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_rencana_selesai" class="form-label">Rencana Tgl. Selesai</glabel>
                                    <input type="date" name="rencana_selesai" id="bulk_rencana_selesai"
                                        class="form-control">
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">*Field 'Nilai Kontrak' hanya bisa diubah satu per satu.</small>
                    @endif

                    {{-- Tampil jika ini Aset Takberwujud --}}
                    @if (optional($asetHead->masterAsetLv1)->kode === config('pengadaan.lv1.takberwujud'))
                    <hr>
                    <h6 class="text-muted">Edit Massal Info Aset Takberwujud</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_jenis" class="form-label">Jenis Aset</label>
                                <input type="text" name="jenis" id="bulk_jenis" class="form-control"
                                    placeholder="Contoh: Lisensi Software">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_pemegang_hak" class="form-label">Pemegang Hak</label>
                                <input type="text" name="pemegang_hak" id="bulk_pemegang_hak"
                                    class="form-control" placeholder="Contoh: Universitas">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="bulk_masa_berlaku" class="form-label">Masa Berlaku (s/d)</label>
                                <input type="date" name="masa_berlaku" id="bulk_masa_berlaku"
                                    class="form-control">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="bulk_deskripsi" class="form-label">Deskripsi Singkat</label>
                                <textarea name="deskripsi" id="bulk_deskripsi" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">*Field 'Nomor Registrasi/Lisensi' hanya bisa diubah satu per
                        satu.</small>
                    @endif

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan Massal</button>
                </div>
            </form>
        </div>
    </div>
</div>