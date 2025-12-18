<?php

// app/Models/JadwalPengadaan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPengadaan extends Model
{
    protected $table = 'jadwal_pengadaan';

    // UBAH: Ganti 'tanggal' dengan kolom baru
    protected $fillable = [
        'pengadaan_id',
        'timestamp_start', // Kolom baru
        'timestamp_end', // Kolom baru
        'kegiatan',
        'urutan',
    ];

    // UBAH: Cast kolom baru sebagai 'datetime' (membuatnya menjadi objek Carbon)
    protected $casts = [
        'timestamp_start' => 'datetime',
        'timestamp_end' => 'datetime',
    ];

    public function pengadaan()
    {
        return $this->belongsTo(Pengadaan::class);
    }
}
