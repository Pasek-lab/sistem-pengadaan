<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $fillable = [
        'kategori_ruang_id',
        'unit_kerja_id',
        'aset_detil_id',
        'kode',
        'nama',
        'lantai',
        'kapasitas',
        'luas',
        'keterangan',
        'file_ruang',
        'status_pinjam',
        'sdm_id',
        'status',
        'created_by',
    ];
}
