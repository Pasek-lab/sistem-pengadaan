<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterAsetLv2 extends Model
{
    protected $table = 'master_aset_lv2';
    
    protected $fillable = [
        'master_aset_lv1_id',
        'kode',
        'penjelasan',
        'status',
    ];

    public function masterAsetLv1()
    {
        return $this->belongsTo(MasterAsetLv1::class, 'master_aset_lv1_id');
    }

    public function asetLv3()
    {
        return $this->hasMany(MasterAsetLv3::class, 'master_aset_lv2_id');
    }
}
