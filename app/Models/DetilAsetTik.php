<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AsetDetil;

class DetilAsetTik extends Model
{
    protected $table = 'detil_aset_tik';

    protected $fillable = [
        'aset_detil_id',
        'jenis_processor',
        'kecepatan_processor',
        'jumlah_ram',
        'storage',
        'monitor',
        'spesifikasi_lainnya',
    ];

    public function asetDetil()
    {
        return $this->belongsTo(AsetDetil::class, 'aset_detil_id');
    }
}
