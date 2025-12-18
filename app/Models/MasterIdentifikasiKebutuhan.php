<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pengadaan;

class MasterIdentifikasiKebutuhan extends Model
{
    protected $table = 'master_identifikasi_kebutuhan';

    protected $fillable = [
        'penjelasan',
    ];

    public function pengadaan()
    {
        return $this->hasMany(Pengadaan::class, 'master_kebutuhan_id');
    }
}
