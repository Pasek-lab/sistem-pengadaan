<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\MasterIdentifikasiKebutuhan;
use App\Models\MasterCaraPengadaan;

class Pengadaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengadaan';

    protected $fillable = [
        'master_kebutuhan_id',
        'master_cara_pengadaan_id',
        'winner_vendor_id',
        'file_bast',
        'status',
    ];

    public function masterKebutuhan()
    {
        return $this->belongsTo(MasterIdentifikasiKebutuhan::class, 'master_kebutuhan_id');
    }

    public function masterCaraPengadaan()
    {
        return $this->belongsTo(MasterCaraPengadaan::class, 'master_cara_pengadaan_id');
    }

    public function asetHeads()
    {
        return $this->hasMany(AsetHead::class, 'pengadaan_id');
    }

    public function vendors()
    {
        return $this->belongsToMany(Vendor::class, 'peserta_pengadaan');
    }

    public function pemenang()
    {
        return $this->belongsTo(Vendor::class, 'winner_vendor_id');
    }

    public function jadwals()
    {
        // Urutkan berdasarkan urutan (key status di config) dan waktu mulai
        return $this->hasMany(JadwalPengadaan::class)->orderBy('urutan')->orderBy('timestamp_start');
    }
}
