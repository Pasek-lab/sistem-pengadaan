<?php

namespace App\Http\Controllers;

use App\Models\AsetHead;
use App\Models\Pengadaan; // ⬅️ tambahkan ini
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user         = Auth::user();
        $activeUnitId = session('active_unit_id');

        // ============================
        // 1. QUERY ASET HEAD (operator, verifikator, admin)
        // ============================
        $asetQuery = AsetHead::query();

        // Filter per unit kalau role = operator dan bukan unit pusat
        if ($user->hasRole('operator') && $activeUnitId != config('pengadaan.unit.pusat')) {
            $asetQuery->where('master_unit_id', $activeUnitId);
        }

        // Summary box (dipakai di dashboard operator & verifikator/admin)
        $data['diajukan']     = (clone $asetQuery)->where('status', 1)->count();
        $data['diverifikasi'] = (clone $asetQuery)->where('status', 2)->count();
        $data['disetujui']    = (clone $asetQuery)->where('status', 4)->count();
        $data['revisi']       = (clone $asetQuery)->where('status', 5)->count();

        // List aset kebutuhan & revisi
        $data['listKebutuhan'] = (clone $asetQuery)
            ->with('masterUnit')
            ->where('status', 1)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        $data['listRevisi'] = (clone $asetQuery)
            ->with('masterUnit')
            ->where('status', 2)
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        // ============================================
        // 2. DATA UNTUK ROLE VENDOR (tenderAktif & tenderSelesai)
        // ============================================

        // default kosong supaya di Blade tidak error untuk role lain
        $data['tenderAktif']   = collect();
        $data['tenderSelesai'] = collect();

        if ($user->hasRole('vendor')) {
            $vendor = $user->vendor; // Ambil data vendor dari user login

            // Pastikan vendor datanya ada
            if ($vendor) {
                // 🔁 Logika Query
                $query = Pengadaan::with([
                    'masterKebutuhan',
                    'asetHeads.detilSummary', // Cara penulisan shorthand yang valid
                    'pemenang',
                    'jadwals' => fn($q) => $q->orderBy('urutan'),
                ])
                    // Filter 1: Status berjalan
                    ->whereIn('status', ['3', '4', '5', '6'])
                    // Filter 2: HANYA pengadaan dimana vendor ini menjadi peserta
                    ->whereHas('vendors', function ($q) use ($vendor) {
                        $q->where('vendor.id', $vendor->id);
                    })
                    ->latest('id');

                // Tender yang MASIH AKTIF (User ini peserta, tapi belum ada pemenang)
                $data['tenderAktif'] = (clone $query)
                    ->whereNull('winner_vendor_id')
                    ->take(10)
                    ->get();

                // Tender yang SUDAH SELESAI (User ini peserta, dan pemenang sudah ditentukan)
                // Note: Pemenangnya bisa diri sendiri atau vendor lain
                $data['tenderSelesai'] = (clone $query)
                    ->whereNotNull('winner_vendor_id')
                    ->take(10)
                    ->get();
            }
        }

        return view('dashboard', $data);
    }
}
