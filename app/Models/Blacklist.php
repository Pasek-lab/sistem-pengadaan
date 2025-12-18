<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blacklist extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'blacklists';

    protected $fillable = [
        'vendor_id',
        'tgl_berlaku',
        'tgl_status',
        'durasi_bulan',
        'status', // 0=Ditayangkan, 1=Ditangguhkan, 2=Berakhir
        'keterangan',
    ];

    /**
     * Relasi ke Vendor
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}