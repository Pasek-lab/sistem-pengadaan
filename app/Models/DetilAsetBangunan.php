<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AsetDetil;

class DetilAsetBangunan extends Model
{
     protected $table = 'aset_detil_gedung';

    protected $fillable = [
        'aset_detil_id',
        'detil_aset_tanah_id',
        'nama_bangunan',
        'type',
        'no_sk_psp',
        'luas_bangunan',
        'jumlah_lantai',
        'konstruksi',
        'tgl_perolehan',
        'tahun_bangun',
        'umur_ekonomis',
        'fungsi',
        'koordinat',
    ];

    public function asetDetil()
    {
        return $this->belongsTo(AsetDetil::class, 'aset_detil_id');
    }

    public function tanah()
    {
        return $this->belongsTo(DetilAsetTanah::class, 'detil_aset_tanah_id');
    }
}
