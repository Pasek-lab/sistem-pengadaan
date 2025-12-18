<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterSdm extends Model
{
    protected $table = 'master_sdm';

    protected $fillable = [
        'master_unit_id',
        'nomor_induk',
        'nip_nir',
        'nik',
        'nama',
        'email',
        'jk',
        'hp',
        'photo',
        'status_sdm',
        'status_sdm_nama',
        'status_aktif',
        'status_aktif_nama',
        'jenis',
    ];

    public function unit()
    {
        return $this->belongsTo(MasterUnit::class, 'master_unit_id');
    }
}
