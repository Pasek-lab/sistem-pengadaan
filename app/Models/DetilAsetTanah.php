<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AsetDetil;


class DetilAsetTanah extends Model
{
    protected $table = 'aset_detil_tanah';

    protected $fillable = [
        'aset_detil_id',
        'luas',
        'status_sertifikat',
        'nomor_sertifikat',
        'link_sertifikat',
        'no_psp',
        'penggunaan',
        'alamat',
        'provinsi',
        'kab_kota',
        'kecamatan',
        'kel_desa',
        'koordinat',
    ];

    public function asetDetil()
    {
        return $this->belongsTo(AsetDetil::class, 'aset_detil_id');
    }

    public function bangunan()
    {
        return $this->hasMany(DetilAsetBangunan::class, 'detil_aset_tanah_id');
    }
}
