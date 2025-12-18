<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pengadaan;

class MasterCaraPengadaan extends Model
{
    protected $table = 'master_cara_pengadaan';

    protected $fillable = [
        'penjelasan',
    ];

    public function pengadaans()
    {
        return $this->hasMany(Pengadaan::class, 'master_cara_pengadaan_id');
    }
}
