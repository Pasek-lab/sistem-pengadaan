@props([
    'prefix' => '',
    'detail' => null,
    'masterUnits' => [],
    'defaultUnitId' => null,
    'hide_kondisi' => false,
    'hide_autofield' => false,
])

<div class="row">
    {{-- Kolom Kiri --}}
    <div class="col-md-6">
        {{-- TOMBOL BARU: KLASIFIKASI --}}
        @if (!$hide_autofield)
            <div class="mb-3">
                {{-- GANTI CLASS DI SINI: --}}
                {{-- Dari 'd-flex justify-content-end' MENJADI 'd-flex justify-content-start' atau hapus class d-flex --}}
                <div class="d-flex justify-content-start align-items-center mb-1">
                    <button type="button" id="btnIsiKlasifikasi" class="btn btn-info btn-sm text-white shadow-sm">
                        <i class="bi bi-magic me-1"></i> Isi Otomatis Sesuai Klasifikasi
                    </button>
                </div>

                {{-- Ganti juga align text keterangan --}}
                <div class="text-start">
                    <small class="text-muted fst-italic" style="font-size: 0.75rem;">
                        *Mengisi Merk & Tipe berdasarkan data Klasifikasi Aset (Level 5 & 3)
                    </small>
                </div>
            </div>
        @endif

        <div class="mb-3">
            <label for="{{ $prefix }}merk" class="form-label">Merk / Pabrikan<span
                    class="text-danger">*</span></label>
            <input type="text" name="{{ $prefix }}merk" id="{{ $prefix }}merk" class="form-control"
                placeholder="Contoh: Dell, Honda" value="{{ old('merk', optional($detail)->merk) }}" required>
        </div>
        <div class="mb-3">
            <label for="{{ $prefix }}tipe" class="form-label">Tipe / Model<span
                    class="text-danger">*</span></label>
            <input type="text" name="{{ $prefix }}tipe" id="{{ $prefix }}tipe" class="form-control"
                placeholder="Contoh: Latitude 5420, Vario 125" value="{{ old('tipe', optional($detail)->tipe) }}"
                required>
        </div>
        <div class="mb-3">
            <label for="{{ $prefix }}serial_number" class="form-label">Serial Number (Opsional)</label>
            <input type="text" name="{{ $prefix }}serial_number" id="{{ $prefix }}serial_number"
                class="form-control" placeholder="Nomor seri unik"
                value="{{ old('serial_number', optional($detail)->serial_number) }}">
        </div>
        @if (empty($hide_photo))
            <div class="mb-3">
                <label for="{{ $prefix }}link_foto_terkini" class="form-label">Upload Foto Terkini
                    (Opsional)</label>
                <input class="form-control" type="file" name="{{ $prefix }}link_foto_terkini"
                    id="{{ $prefix }}link_foto_terkini" accept="image/png, image/jpeg">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
            </div>
        @endif

    </div> {{-- <-- Penutup div col-md-6 (Kolom Kiri) --}}

    {{-- Kolom Kanan --}}
    <div class="col-md-6"> {{-- <--- INI DIV YANG HILANG SEBELUMNYA --}}

        @if (empty($hide_kondisi))
            <div class="mb-3">
                <label for="{{ $prefix }}kondisi" class="form-label">Kondisi Awal</label>
                <select name="{{ $prefix }}kondisi" id="{{ $prefix }}kondisi" class="form-select"
                    required>
                    <option value="B" @selected(old('kondisi', optional($detail)->kondisi) == 'B')>Baik (B)</option>
                    <option value="RR" @selected(old('kondisi', optional($detail)->kondisi) == 'RR')>Rusak Ringan (RR)</option>
                    <option value="RB" @selected(old('kondisi', optional($detail)->kondisi) == 'RB')>Rusak Berat (RB)</option>
                </select>
            </div>
        @endif

        <div class="mb-3">
            <label for="{{ $prefix }}is_boleh_pinjam" class="form-label">Status Peminjaman<span
                    class="text-danger">*</span></label>
            <select name="{{ $prefix }}is_boleh_pinjam" id="{{ $prefix }}is_boleh_pinjam"
                class="form-select" required>
                <option value="1" @selected(old('is_boleh_pinjam', optional($detail)->is_boleh_pinjam) == '1')>Boleh Dipinjam</option>
                <option value="0" @selected(old('is_boleh_pinjam', optional($detail)->is_boleh_pinjam) == '0')>Tidak Boleh Dipinjam</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="{{ $prefix }}nilai_perolehan_awal" class="form-label">Nilai Perolehan Awal (Rp)<span
                    class="text-danger">*</span></label>
            <input type="number" name="{{ $prefix }}nilai_perolehan_awal"
                id="{{ $prefix }}nilai_perolehan_awal" class="form-control" placeholder="Contoh: 15000000"
                value="{{ old('nilai_perolehan_awal', optional($detail)->nilai_perolehan_awal) }}" required>
        </div>

        @if (empty($hide_unit))
            <div class="mb-3">
                <label for="{{ $prefix }}master_unit_id" class="form-label">Unit Penempatan<span
                        class="text-danger">*</span></label>
                <select name="{{ $prefix }}master_unit_id" id="{{ $prefix }}master_unit_id"
                    class="form-select js-select2" data-placeholder="Pilih Unit Penempatan…" required>
                    <option></option> {{-- diperlukan untuk allowClear + placeholder --}}
                    @foreach ($masterUnits as $unit)
                        <option value="{{ $unit->id }}" @selected(old('master_unit_id', optional($detail)->master_unit_id ?? $defaultUnitId) == $unit->id)>
                            {{ $unit->nama_unit }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

    </div> {{-- <--- Penutup div col-md-6 (Kolom Kanan) --}}
</div> {{-- <--- Penutup div .row --}}


{{-- Baris baru untuk catatan agar lebih luas --}}
<div class="row">
    <div class="col-12">
        <div class="mb-3">
            <label for="{{ $prefix }}catatan_pengisi" class="form-label">Catatan (Opsional)</label>
            <textarea name="{{ $prefix }}catatan_pengisi" id="{{ $prefix }}catatan_pengisi" class="form-control"
                rows="3">{{ old('catatan_pengisi', optional($detail)->catatan_pengisi) }}</textarea>
        </div>
    </div>
</div>
