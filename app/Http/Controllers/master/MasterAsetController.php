<?php

namespace App\Http\Controllers\master;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\MasterAsetLv1;
use App\Models\MasterAsetLv2;
use App\Models\MasterAsetLv3;
use App\Models\MasterAsetLv4;
use App\Models\MasterAsetLv5;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MasterAsetLv1Import;
use App\Imports\MasterAsetLv2Import;
use App\Imports\MasterAsetLv3Import;
use App\Imports\MasterAsetLv4Import;
use App\Imports\MasterAsetLv5Import;

use Illuminate\Http\Request;

class MasterAsetController extends Controller
{
    // Method untuk menampilkan halaman & data Level 1
    public function indexLv1(Request $request)
    {
        // Cek jika ini adalah request AJAX dari DataTables
        if ($request->ajax()) {
            $data = MasterAsetLv1::query()->orderBy('id', 'asc'); // Ambil data dari model

            return DataTables::of($data)
                ->addColumn('nama_lengkap', function ($row) {
                    // Ambil huruf pertama dari penjelasan untuk avatar
                    $inisial = strtoupper(substr($row->penjelasan, 0, 1));

                    // Buat struktur HTML untuk kolom "Nama"
                    return '
                    <div class="d-flex align-items-center">
                        <div class="initial-box me-3" aria-hidden="true">' . $inisial . '</div>
                        <div class="d-flex justify-content-start flex-column">
                            <span class="text-dark fw-bold fs-6">' . e($row->penjelasan) . '</span>
                            <span class="text-dark fw-semibold d-block fs-7">
                                Kode: <span class="text-secondary">'.e($row->kode).'</span>
                            </span>
                        </div>
                    </div>';
                })
                ->editColumn('status', function ($row) {
                    // Mengubah tampilan status menjadi lebih user-friendly
                    if ($row->status) {
                        return '<span class="badge bg-success-subtle text-success m-1">Aktif</span>';
                    } else {
                        return '<span class="badge bg-danger-subtle text-danger m-1">Non-Aktif</span>';
                    }
                })
                // Beritahu DataTables bahwa kolom ini berisi HTML dan tidak perlu di-escape
                ->rawColumns(['nama_lengkap', 'status'])
                ->make(true);
        }

        // Jika bukan request AJAX, tampilkan view-nya
        return view('master_aset.lv1.index');
    }

    // Method untuk menampilkan halaman & data Level 2
    public function indexLv2(Request $request)
    {
        if ($request->ajax()) {
            // Eager load relasi 'masterAsetLv1' dan urutkan berdasarkan ID
            $data = MasterAsetLv2::with('masterAsetLv1')->orderBy('id', 'asc');

            return DataTables::of($data)
                ->addColumn('nama_lengkap', function ($row) {
                    // Ambil inisial untuk avatar
                    $inisial = strtoupper(substr($row->penjelasan, 0, 1));
                    // Ambil nama dari relasi Lv1, beri nilai default jika tidak ada
                    $lv1_penjelasan = $row->masterAsetLv1->penjelasan ?? 'N/A';

                    // Buat struktur HTML kustom
                    return '
                    <div class="d-flex align-items-center">
                        <div class="initial-box me-3" aria-hidden="true">' . $inisial . '</div>
                        <div class="d-flex justify-content-start flex-column">
                            <span class="text-dark fw-bold fs-6">'.e($row->penjelasan).'</span>
                            <span class="text-dark fw-semibold d-block fs-7">
                                Kode: <span class="text-secondary">'.e($row->kode).'</span>
                                | LV1: <span class="text-secondary">'.e($lv1_penjelasan).'</span>
                            </span>
                        </div>
                    </div>';
                })
                ->editColumn('status', function ($row) {
                    if ($row->status) {
                        return '<span class="badge bg-success-subtle text-success m-1">Aktif</span>';
                    } else {
                        return '<span class="badge bg-danger-subtle text-danger m-1">Non-Aktif</span>';
                    }
                })
                // Pastikan 'nama_lengkap' dan 'status' ada di sini
                ->rawColumns(['nama_lengkap', 'status'])
                ->make(true);
        }
        return view('master_aset.lv2.index');
    }

    // Method untuk menampilkan halaman & data Level 3
    public function indexLv3(Request $request)
    {
        // Cek jika ini adalah request AJAX dari DataTables
        if ($request->ajax()) {
            // Eager load relasi 'masterAsetLv2' dan urutkan berdasarkan ID
            $data = MasterAsetLv3::with('masterAsetLv2')->orderBy('id', 'asc');

            return DataTables::of($data)
                ->addColumn('nama_lengkap', function ($row) {
                    // Ambil inisial untuk avatar
                    $inisial = strtoupper(substr($row->penjelasan, 0, 1));
                    // Ambil nama dari relasi Lv2, beri nilai default jika tidak ada
                    $lv2_penjelasan = $row->masterAsetLv2->penjelasan ?? 'N/A';

                    // Buat struktur HTML kustom
                    return '
                    <div class="d-flex align-items-center">
                        <div class="initial-box me-3" aria-hidden="true">' . $inisial . '</div>
                        <div class="d-flex justify-content-start flex-column">
                            <span class="text-dark fw-bold fs-6">' .
                        $row->penjelasan .
                        '<span class="text-dark fw-semibold d-block fs-7">
                                Kode: <span class="text-secondary">'.e($row->kode).'</span>
                                | LV2: <span class="text-secondary">'.e($lv2_penjelasan).'</span>
                            </span>
                        </div>
                    </div>';
                })
                ->editColumn('status', function ($row) {
                    if ($row->status) {
                        return '<span class="badge bg-success-subtle text-success m-1">Aktif</span>';
                    } else {
                        return '<span class="badge bg-danger-subtle text-danger m-1">Non-Aktif</span>';
                    }
                })
                // Pastikan 'nama_lengkap' dan 'status' ada di sini
                ->rawColumns(['nama_lengkap', 'status'])
                ->make(true);
        }
        // Jika bukan request AJAX, tampilkan view-nya
        return view('master_aset.lv3.index');
    }

    // Method untuk menampilkan halaman & data Level 4
    public function indexLv4(Request $request)
    {
        // Cek jika ini adalah request AJAX dari DataTables
        if ($request->ajax()) {
            // Eager load relasi 'masterAsetLv3' dan urutkan berdasarkan ID
            $data = MasterAsetLv4::with('masterAsetLv3')->orderBy('id', 'asc');

            return DataTables::of($data)
                ->addColumn('nama_lengkap', function ($row) {
                    // Ambil inisial untuk avatar
                    $inisial = strtoupper(substr($row->penjelasan, 0, 1));
                    // Ambil nama dari relasi Lv3, beri nilai default jika tidak ada
                    $lv3_penjelasan = $row->masterAsetLv3->penjelasan ?? 'N/A';

                    // Buat struktur HTML kustom
                    return '
                    <div class="d-flex align-items-center">
                        <div class="initial-box me-3" aria-hidden="true">' . $inisial . '</div>
                        <div class="d-flex justify-content-start flex-column">
                            <span class="text-dark fw-bold fs-6">' .
                        $row->penjelasan .
                        '<span class="text-dark fw-semibold d-block fs-7">
                                Kode: <span class="text-secondary">'.e($row->kode).'</span>
                                | LV3: <span class="text-secondary">'.e($lv3_penjelasan).'</span>
                            </span>
                        </div>
                    </div>';
                })
                ->editColumn('status', function ($row) {
                    if ($row->status) {
                        return '<span class="badge bg-success-subtle text-success m-1">Aktif</span>';
                    } else {
                        return '<span class="badge bg-danger-subtle text-danger m-1">Non-Aktif</span>';
                    }
                })
                // Pastikan 'nama_lengkap' dan 'status' ada di sini
                ->rawColumns(['nama_lengkap', 'status'])
                ->make(true);
        }
        // Jika bukan request AJAX, tampilkan view-nya
        return view('master_aset.lv4.index');
    }

    // Method untuk menampilkan halaman & data Level 5
    public function indexLv5(Request $request)
    {
        // Cek jika ini adalah request AJAX dari DataTables
        if ($request->ajax()) {
            // Eager load relasi 'masterAsetLv4' dan urutkan berdasarkan ID
            $data = MasterAsetLv5::with('masterAsetLv4')->orderBy('id', 'asc');

            return DataTables::of($data)
                ->addColumn('nama_lengkap', function ($row) {
                    // Ambil inisial untuk avatar
                    $inisial = strtoupper(substr($row->penjelasan, 0, 1));
                    // Ambil nama dari relasi Lv4, beri nilai default jika tidak ada
                    $lv4_penjelasan = $row->masterAsetLv4->penjelasan ?? 'N/A';

                    // Buat struktur HTML kustom
                    return '
                    <div class="d-flex align-items-center">
                        <div class="initial-box me-3" aria-hidden="true">' . $inisial . '</div>
                        <div class="d-flex justify-content-start flex-column">
                            <span class="text-dark fw-bold fs-6">' .
                        $row->penjelasan .
                        '<span class="text-dark fw-semibold d-block fs-7">
                                Kode: <span class="text-secondary">'.e($row->kode).'</span>
                                | LV4: <span class="text-secondary">'.e($lv4_penjelasan).'</span>
                            </span>
                        </div>
                    </div>';
                })
                ->editColumn('status', function ($row) {
                    if ($row->status) {
                        return '<span class="badge bg-success-subtle text-success m-1">Aktif</span>';
                    } else {
                        return '<span class="badge bg-danger-subtle text-danger m-1">Non-Aktif</span>';
                    }
                })
                // Pastikan 'nama_lengkap' dan 'status' ada di sini
                ->rawColumns(['nama_lengkap', 'status'])
                ->make(true);
        }
        // Jika bukan request AJAX, tampilkan view-nya
        return view('master_aset.lv5.index');
    }
}
