<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterUnit extends Model
{
    protected $table = 'master_unit';

    protected $fillable = [
        'source_key',
        'unit_kerja_group_key',
        'uk_kode',
        'nama_unit',
        'group_nama',
        'uk_pid',
        'is_active',
    ];

    public function sdm()
    {
        return $this->hasMany(MasterSdm::class, 'master_unit_id');
    }

    public function asetDetails()
    {
        return $this->hasMany(AsetDetil::class, 'master_unit_id');
    }
}
