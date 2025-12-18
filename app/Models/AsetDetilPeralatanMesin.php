<?php

namespace App\Models;

use App\Models\AsetDetil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsetDetilPeralatanMesin extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'aset_detil_peralatan_mesin';

    protected $fillable = [
        'aset_detil_id',
        'tipe',
        'tahun_buat',
        'nomor_seri',
        'pabrikan',
        'kapasitas',
        'no_rangka',
        'no_mesin',
        'no_polisi',
        'kapasitas_mesin',
        'warna',
        'no_bpkb',
        'no_stnk',
        'processor',
        'ram',
        'storage',
        'os',
        'spesifikasi_teknis',
    ];

    public function asetDetil()
    {
        return $this->belongsTo(AsetDetil::class);
    }
}
