<?php

namespace App\Models;

use App\Models\AsetDetil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsetDetilJalanJaringan extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'aset_detil_jalan_jaringan';

    protected $fillable = [
        'aset_detil_id',
        'panjang',
        'lebar',
        'jenis_konstruksi',
        'kondisi',
        'tahun_bangun',
    ];

    public function asetDetil()
    {
        return $this->belongsTo(AsetDetil::class);
    }
}
