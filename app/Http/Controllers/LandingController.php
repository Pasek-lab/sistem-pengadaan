<?php

// app/Http/Controllers/LandingController.php

namespace App\Http\Controllers;

use App\Models\Pengadaan;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil data pengadaan berstatus disetujui (3) atau selesai (punya winner_vendor_id)
        $query = Pengadaan::with([
            'masterKebutuhan',

            'asetHeads' => function ($q) {
                // Meminta agar relasi 'detilSummary' dari AsetHead ikut dimuat
                $q->with('detilSummary');
            },

            'pemenang',
            // Tambahkan relasi jadwals
            'jadwals' => fn($q) => $q->orderBy('timestamp_start', 'asc')->orderBy('urutan', 'asc'),
        ])
            ->whereIn('status', ['3', '4', '5', '6']) // Tampilkan yang aktif/selesai
            ->latest('id');

        // Pisahkan menjadi 2 kategori
        // Pengecekan winner_vendor_id cukup baik untuk memisahkan
        $tenderAktif = (clone $query)->whereNull('winner_vendor_id')->take(10)->get();
        $tenderSelesai = (clone $query)->whereNotNull('winner_vendor_id')->take(10)->get();

        return view('landing', compact('tenderAktif', 'tenderSelesai'));
    }
}
