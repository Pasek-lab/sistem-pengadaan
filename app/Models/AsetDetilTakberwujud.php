<?php

namespace App\Models;

use App\Models\AsetDetil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsetDetilTakberwujud extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'aset_detil_takberwujud';

    protected $fillable = [
        'aset_detil_id',
        'jenis',
        'nomor_registrasi',
        'pemegang_hak',
        'masa_berlaku',
        'deskripsi',
    ];

    public function asetDetil()
    {
        return $this->belongsTo(AsetDetil::class);
    }
}
