<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterBerkasPengadaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'master_berkas_pengadaan';
    protected $fillable = ['uraian'];

    /**
     * Relasi ke Berkas Vendor Pengadaan
     * (Satu jenis dokumen master bisa dipakai oleh banyak berkas vendor)
     */
    public function berkasVendors()
    {
        return $this->hasMany(BerkasVendorPengadaan::class, 'master_berkas_pengadaan_id');
    }
}
