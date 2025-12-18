<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PesertaPengadaan extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel di database.
     */
    protected $table = 'peserta_pengadaan';

    /**
     * Kolom yang boleh diisi secara massal.
     */
    protected $fillable = [
        'pengadaan_id',
        'vendor_id',
    ];

    /**
     * Relasi ke model Pengadaan.
     * Setiap entri peserta Punya satu Pengadaan.
     */
    public function pengadaan()
    {
        return $this->belongsTo(Pengadaan::class, 'pengadaan_id');
    }

    /**
     * Relasi ke model Vendor.
     * Setiap entri peserta Punya satu Vendor.
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}
