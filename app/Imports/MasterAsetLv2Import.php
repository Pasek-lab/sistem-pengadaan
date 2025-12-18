<?php

namespace App\Imports;

use App\Models\MasterAsetLv1;
use App\Models\MasterAsetLv2;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MasterAsetLv2Import implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) 
        {
            // Pastikan baris memiliki 'kode' dan 'kode_parent'
            if (isset($row['kode']) && isset($row['kode_parent'])) {
                
                // 1. Cari Aset Level 1 berdasarkan 'kode_parent' dari Excel
                $parent = MasterAsetLv1::where('kode', $row['kode_parent'])->first();

                // 2. Jika parent-nya ditemukan, lanjutkan proses
                if ($parent) {
                    // 3. Logika Upsert: Tambah atau Perbarui Aset Level 2
                    MasterAsetLv2::updateOrCreate(
                        [
                            'kode' => $row['kode'], // Kunci unik untuk mencari data Lv2
                        ],
                        [
                            'master_aset_lv1_id' => $parent->id, // Gunakan ID dari parent yang ditemukan
                            'penjelasan'         => $row['penjelasan'],
                            'status'             => true,
                        ]
                    );
                }
                // Jika parent tidak ditemukan, baris ini bisa diabaikan atau diberi log error
            }
        }
    }
}