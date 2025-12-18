<?php

namespace App\Models;

use App\Models\AsetDetil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsetDetilAsetTetapLainnya extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'aset_detil_aset_tetap_lainnya';

    protected $fillable = [
        'aset_detil_id',
        'jenis',
        'identifikasi_khusus',
        'pencipta',
        'tahun_terbit',
        'deskripsi',
    ];

    public function asetDetil()
    {
        return $this->belongsTo(AsetDetil::class);
    }
}
