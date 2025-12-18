<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use App\Models\MasterUnit;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MasterUnitController extends Controller
{
    /**
     * Menampilkan halaman index data Master Unit.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = MasterUnit::query();

            // Filter pencarian global (nama_unit atau uk_kode)
            if ($request->filled('fCari')) {
                $query->where(function ($q) use ($request) {
                    $q->where('nama_unit', 'like', '%' . $request->fCari . '%')
                        ->orWhere('uk_kode', 'like', '%' . $request->fCari . '%');
                });
            }

            // Filter Group Nama
            if ($request->filled('group')) {
                $query->where('group_nama', $request->group);
            }

            // Filter Status (is_active)
            if ($request->filled('status')) {
                $query->where('is_active', $request->status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('status_aktif', function ($unit) {
                    return $unit->is_active
                        ? '<span class="badge bg-success">Aktif</span>'
                        : '<span class="badge bg-danger">Tidak Aktif</span>';
                })
                ->rawColumns(['status_aktif'])
                ->make(true);
        }

        // Ambil daftar Group Nama unik untuk filter dropdown
        $groups = MasterUnit::select('group_nama')->distinct()->pluck('group_nama');

        // Tampilkan view utama
        return view('master_units.index', compact('groups'));
    }

    /**
     * Fungsi sinkronisasi data (placeholder).
     */
    public function sync()
    {
        // Tambahkan logika sinkronisasi dari sumber eksternal di sini
        return redirect()->route('master.units.index')->with('success', 'Sinkronisasi Master Unit berhasil dijalankan.');
    }
}
