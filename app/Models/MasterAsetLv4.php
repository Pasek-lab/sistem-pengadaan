<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterAsetLv4 extends Model
{
    protected $table = 'master_aset_lv4';

    protected $fillable = [
        'master_aset_lv3_id',
        'kode',
        'penjelasan',
        'status',
    ];

    public function masterAsetLv3()
    {
        return $this->belongsTo(MasterAsetLv3::class, 'master_aset_lv3_id');
    }

    public function asetLv5()
    {
        return $this->hasMany(MasterAsetLv5::class, 'master_aset_lv4_id');
    }
}
