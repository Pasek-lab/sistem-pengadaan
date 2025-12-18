<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterAsetLv1 extends Model
{
    protected $table = 'master_aset_lv1';

    protected $fillable = [
        'kode',
        'penjelasan',
        'status',
    ];

    public function asetLv2()
    {
        return $this->hasMany(MasterAsetLv2::class, 'master_aset_lv1_id');
    }
}
