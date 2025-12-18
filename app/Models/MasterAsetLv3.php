<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterAsetLv3 extends Model
{
    protected $table = 'master_aset_lv3';

    protected $fillable = [
        'master_aset_lv2_id',
        'kode',
        'penjelasan',
        'status',
        'persentase_penyusutan',
        'umur_ekonomis',
    ];

    public function masterAsetLv2()
    {
        return $this->belongsTo(MasterAsetLv2::class, 'master_aset_lv2_id');
    }

    public function asetLv4()
    {
        return $this->hasMany(MasterAsetLv4::class, 'master_aset_lv3_id');
    }
}
