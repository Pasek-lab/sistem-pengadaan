<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyusutan extends Model
{
    protected $table = 'penyusutan';

    protected $fillable = [
        'aset_detil_id',
        'tgl_penilaian',
        'nilai_penyusutan',
        'nilai_akhir_aset',
    ];

    public function aset_detil()
    {
        return $this->belongsTo(AsetDetil::class, 'aset_detil_id');
    }
}
