<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\MasterSdm;

use Illuminate\Http\Request;

class MasterSdmController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            // Query dasar dengan relasi ke unit
            $query = MasterSdm::with('unit')->select('master_sdm.*');

            // Logika Filter (hanya pencarian umum seperti di gambar)
            if ($request->filled('fCari')) {
                $query->where(function ($q) use ($request) {
                    $q->where('nama', 'like', '%' . $request->fCari . '%')
                        ->orWhere('nomor_induk', 'like', '%' . $request->fCari . '%')
                        ->orWhere('nip_nir', 'like', '%' . $request->fCari . '%');
                });
            }

            return DataTables::of($query)
                ->addColumn('photo', function ($sdm) {
                    $photoPath = $sdm->photo;

                    // Cek apakah data di database sudah berupa URL yang valid
                    if (filter_var($photoPath, FILTER_VALIDATE_URL)) {
                        // Jika sudah URL, langsung gunakan
                        $photoUrl = $photoPath;
                    } else {
                        // Jika bukan URL, anggap ini path relatif dan gunakan helper asset()
                        // Ganti 'path/to/default.jpg' dengan foto default Anda
                        $photoUrl = $photoPath ? asset('storage/' . $photoPath) : asset('path/to/default.jpg');
                    }

                    return '<img src="' . $photoUrl . '" alt="' . e($sdm->nama) . '" class="img-thumbnail" width="50">';
                })
                ->addColumn('master_unit_nama', function ($sdm) {
                    return $sdm->unit->nama_unit ?? 'N/A'; // Ambil nama unit dari relasi
                })
                ->rawColumns(['photo']) // Penting agar tag <img> bisa dirender
                ->make(true);
        }

        // Return view untuk pemuatan halaman awal
        return view('master_sdm.index');
    }

    public function sync()
    {
        // Panggil helper/service untuk tarik data terbaru
        // SyncDataSdmHelper::syncAll();

        return redirect()->route('master.sdm.index')->with('success', 'Sync SDM berhasil dijalankan');
    }
}
