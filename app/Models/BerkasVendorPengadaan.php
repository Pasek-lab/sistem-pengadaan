<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Penting untuk deleted_at

class BerkasVendorPengadaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'berkas_vendor_pengadaan';

    protected $fillable = [
        'pengadaan_id',
        'vendor_id',
        'master_berkas_pengadaan_id',
        'link_berkas',
    ];

    // Relasi ke Pengadaan
    public function pengadaan()
    {
        return $this->belongsTo(Pengadaan::class, 'pengadaan_id');
    }

    // Relasi ke Vendor
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function masterBerkas()
    {
        return $this->belongsTo(MasterBerkasPengadaan::class, 'master_berkas_pengadaan_id');
    }
}
