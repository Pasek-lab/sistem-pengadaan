<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    protected $table = 'mutasi';

    protected $fillable = [
        'aset_detil_id',
        'master_sdm_id',
        'ruangan_id',
        'tgl_transaksi',
    ];

    public function aset_detil()
    {
        return $this->belongsTo(AsetDetil::class, 'aset_detil_id');
    }

    public function master_sdm()
    {
        return $this->belongsTo(MasterSdm::class, 'master_sdm_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

}
