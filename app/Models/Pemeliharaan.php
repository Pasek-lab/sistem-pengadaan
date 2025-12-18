<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeliharaan extends Model
{
    protected $table = 'pemeliharaan';

    protected $fillable = [
        'aset_detil_id',
        'tgl_pemeliharaan',
        'biaya',
    ];

    public function aset_detil()
    {
        return $this->belongsTo(AsetDetil::class, 'aset_detil_id');
    }
}
