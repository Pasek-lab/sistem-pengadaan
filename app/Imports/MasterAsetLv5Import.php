<?php

namespace App\Imports;

use App\Models\MasterAsetLv4;
use App\Models\MasterAsetLv5; // Pastikan model ini sudah ada
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MasterAsetLv5Import implements ToCollection, WithHeadingRow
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
                
                // 1. Cari Aset Level 4 berdasarkan 'kode_parent'
                $parent = MasterAsetLv4::where('kode', $row['kode_parent'])->first();

                // 2. Jika parent-nya (Aset Lv4) ditemukan, lanjutkan
                if ($parent) {
                    // 3. Logika Upsert: Tambah atau Perbarui Aset Level 5
                    MasterAsetLv5::updateOrCreate(
                        [
                            'kode' => $row['kode'], // Kunci unik untuk mencari data Lv5
                        ],
                        [
                            'master_aset_lv4_id' => $parent->id, // Gunakan ID dari parent Lv4
                            'penjelasan'         => $row['penjelasan'],
                            // Atur nilai_kapitalisasi menjadi NULL jika tidak ada di Excel
                            'nilai_kapitalisasi' => $row['nilai_kapitalisasi'] ?? null,
                            // Status akan diisi default 'true' oleh database
                        ]
                    );
                }
            }
        }
    }
}