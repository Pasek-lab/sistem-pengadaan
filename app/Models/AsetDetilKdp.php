<?php

namespace App\Models;

use App\Models\AsetDetil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsetDetilKdp extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'aset_detil_kdp';

    protected $fillable = [
        'aset_detil_id',
        'nama_proyek',
        'tahun_anggaran',
        'nilai_kontrak',
        'progres',
        'kontraktor',
        'rencana_selesai',
    ];

    public function asetDetil()
    {
        return $this->belongsTo(AsetDetil::class);
    }
}
