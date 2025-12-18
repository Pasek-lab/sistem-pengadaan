<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterAsetLv5 extends Model
{
    protected $table = 'master_aset_lv5';

    protected $fillable = [
        'master_aset_lv4_id',
        'kode',
        'penjelasan',
        'status',
        'nilai_kapitalisasi',
    ];

    public function masterAsetLv4()
    {
        return $this->belongsTo(MasterAsetLv4::class, 'master_aset_lv4_id');
    }
}
