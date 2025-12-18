<?php

namespace App\Imports;

use App\Models\MasterAsetLv3;
use App\Models\MasterAsetLv4; // Pastikan model ini sudah ada
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MasterAsetLv4Import implements ToCollection, WithHeadingRow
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
                
                // 1. Cari Aset Level 3 berdasarkan 'kode_parent'
                $parent = MasterAsetLv3::where('kode', $row['kode_parent'])->first();

                // 2. Jika parent-nya (Aset Lv3) ditemukan, lanjutkan
                if ($parent) {
                    // 3. Logika Upsert: Tambah atau Perbarui Aset Level 4
                    MasterAsetLv4::updateOrCreate(
                        [
                            'kode' => $row['kode'], // Kunci unik untuk mencari data Lv4
                        ],
                        [
                            'master_aset_lv3_id' => $parent->id, // Gunakan ID dari parent Lv3
                            'penjelasan'         => $row['penjelasan'],
                            // Status akan diisi default oleh database
                        ]
                    );
                }
            }
        }
    }
}