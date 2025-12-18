<?php

namespace App\Http\Controllers\PortalVendor;

use App\Http\Controllers\Controller;
use App\Models\Pengadaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\BerkasVendorPengadaan;
use App\Models\MasterBerkasPengadaan;

class VendorParticipationController extends Controller
{
    /**
     * Menampilkan halaman detail pengadaan & form upload untuk Vendor.
     */
    public function show($id)
    {
        $user = Auth::user();
        $vendor = $user->vendor;

        if (!$vendor) {
            abort(403, 'Akses ditolak. Anda bukan Vendor.');
        }

        // 1. Ambil Data Pengadaan & Cek Hak Akses
        // Pastikan Vendor ini terdaftar di tabel pivot 'peserta_pengadaan'
        $pengadaan = Pengadaan::with(['masterCaraPengadaan', 'masterKebutuhan', 'asetHeads'])
            ->whereHas('vendors', function ($q) use ($vendor) {
                $q->where('vendor.id', $vendor->id);
            })
            ->findOrFail($id);

        // Ambil Berkas yang sudah diupload (Load relasi masterBerkas untuk nama jenisnya)
        $berkasUploaded = BerkasVendorPengadaan::with('masterBerkas')
            ->where('pengadaan_id', $id)
            ->where('vendor_id', $vendor->id)
            ->get();

        // AMBIL DATA MASTER BERKAS UNTUK DROPDOWN
        $masterBerkas = MasterBerkasPengadaan::all();

        return view('portal-vendor.pengadaan.show', compact('pengadaan', 'berkasUploaded', 'masterBerkas'));
    }

    /**
     * Proses Upload Dokumen Penawaran
     */
    public function upload(Request $request, $id)
    {
        $request->validate([
            'file_penawaran' => 'required|mimes:pdf,zip,rar,doc,docx,xls,xlsx|max:10240', // Max 10MB
            'keterangan' => 'nullable|string|max:255', // Opsional: Nama dokumen (misal: "Dokumen Teknis")
        ]);

        $user = Auth::user();
        $vendor = $user->vendor;

        DB::beginTransaction();
        try {
            $file = $request->file('file_penawaran');

            // Penamaan file agar rapi: PENGADAANID_VENDORID_JENISID_TIMESTAMP.ext
            $filename = 'DOC_' . $id . '_' . $vendor->id . '_' . $request->master_berkas_pengadaan_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('penawaran_vendor', $filename, 'public');

            // --- LOGIKA CEK & REPLACE ---

            // Cari apakah vendor ini sudah upload untuk jenis dokumen ini di pengadaan ini?
            $existingBerkas = BerkasVendorPengadaan::where('pengadaan_id', $id)
                ->where('vendor_id', $vendor->id)
                ->where('master_berkas_pengadaan_id', $request->master_berkas_pengadaan_id)
                ->first();

            if ($existingBerkas) {
                // KONDISI 1: FILE LAMA DITEMUKAN -> REPLACE

                // Hapus file fisik lama
                if (Storage::disk('public')->exists($existingBerkas->link_berkas)) {
                    Storage::disk('public')->delete($existingBerkas->link_berkas);
                }

                // Update record database dengan file baru
                $existingBerkas->update([
                    'link_berkas' => $path,
                    // updated_at otomatis berubah
                ]);

                $message = 'Dokumen berhasil diperbarui (diganti).';
            } else {
                // KONDISI 2: BELUM ADA -> CREATE BARU
                BerkasVendorPengadaan::create([
                    'pengadaan_id' => $id,
                    'vendor_id' => $vendor->id,
                    'link_berkas' => $path,
                    'master_berkas_pengadaan_id' => $request->master_berkas_pengadaan_id,
                ]);

                $message = 'Dokumen berhasil diunggah.';
            }

            DB::commit();
            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal upload penawaran: ' . $e->getMessage());
            // Hapus file yang baru terupload jika DB gagal insert/update agar tidak jadi sampah
            if (isset($path) && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            return back()->with('error', 'Gagal mengunggah dokumen. Silakan coba lagi.');
        }
    }

    /**
     * Hapus Berkas Penawaran
     */
    public function destroyFile(Request $request, $id, $berkasId)
{
    $user   = Auth::user();
    $vendor = $user->vendor;

    // Cari berkas milik vendor ini
    $berkas = BerkasVendorPengadaan::where('id', $berkasId)
        ->where('vendor_id', $vendor->id)
        ->first();

    if (!$berkas) {
        // Kalau request AJAX → balas JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => false,
                'message' => 'Berkas tidak ditemukan atau akses ditolak.',
            ], 404);
        }

        // Kalau request biasa → tetap redirect
        return back()->with('error', 'Berkas tidak ditemukan atau akses ditolak.');
    }

    try {
        // Hapus file fisik
        if ($berkas->link_berkas && Storage::disk('public')->exists($berkas->link_berkas)) {
            Storage::disk('public')->delete($berkas->link_berkas);
        }

        // Soft delete
        $berkas->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => true,
                'message' => 'Berkas berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Berkas berhasil dihapus.');
    } catch (\Exception $e) {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => false,
                'message' => 'Terjadi kesalahan saat menghapus berkas.',
            ], 500);
        }

        return back()->with('error', 'Terjadi kesalahan saat menghapus berkas.');
    }
}
}
