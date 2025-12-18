<?php

namespace App\Imports;

use App\Models\MasterAsetLv2;
use App\Models\MasterAsetLv3;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MasterAsetLv3Import implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) 
        {
            if (isset($row['kode']) && isset($row['kode_parent'])) {
                
                $parent = MasterAsetLv2::where('kode', $row['kode_parent'])->first();

                if ($parent) {
                    MasterAsetLv3::updateOrCreate(
                        [
                            'kode' => $row['kode'],
                        ],
                        [
                            'master_aset_lv2_id' => $parent->id,
                            'penjelasan'         => $row['penjelasan'],
                            'persentase_penyusutan' => $row['persentase_penyusutan'] ?? null,
                            'umur_ekonomis'      => $row['umur_ekonomis'] ?? null,
                        ]
                    );
                }
            }
        }
    }
}