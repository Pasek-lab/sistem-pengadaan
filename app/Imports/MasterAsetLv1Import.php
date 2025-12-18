<?php

namespace App\Imports;

use App\Models\MasterAsetLv1;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // 1. Gunakan trait ini

class MasterAsetLv1Import implements ToCollection, WithHeadingRow // 2. Implementasikan trait-nya
{
    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        // 3. Loop setiap baris dari collection
        foreach ($rows as $row) 
        {
            // Cek jika baris tidak kosong berdasarkan 'kode'
            if (isset($row['kode']) && !empty($row['kode'])) {
                
                // 4. Logika Inti: Tambah atau Perbarui
                MasterAsetLv1::updateOrCreate(
                    [
                        'kode' => $row['kode'] // Kunci unik untuk mencari data
                    ],
                    [
                        'penjelasan' => $row['penjelasan'], // Data yang akan di-update atau di-create
                        'status'     => true, // Tetap berikan status default
                    ]
                );
            }
        }
    }
}