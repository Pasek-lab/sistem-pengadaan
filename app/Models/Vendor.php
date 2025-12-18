<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vendor';

    protected $fillable = [
        'nama',
        'alamat',
        'no_telepon',   // Baru
        'email',        // Baru
        'pic',
        'jenis_jasa',   // Baru
        'mou',          // Baru
        'jabatan_pic',
        'user_id',
    ];

    public function pengadaans()
    {
        return $this->belongsToMany(Pengadaan::class, 'peserta_pengadaan');
    }

    /**
     * Relasi ke semua history blacklist vendor
     */
    public function blacklists()
    {
        return $this->hasMany(Blacklist::class, 'vendor_id');
    }

    /**
     * Cek apakah vendor sedang aktif di-blacklist
     */
    public function isActivelyBlacklisted()
    {
        // Asumsi: 0 = Ditayangkan, 1 = Ditangguhkan (keduanya = aktif blacklist)
        //         2 = Berakhir
        return $this->blacklists()->whereIn('status', [0, 1])->exists();
    }

    // Relasi ke User (kebalikan)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Produk
    public function marketplaceProduks()
    {
        return $this->hasMany(MarketplaceProduk::class, 'vendor_id');
    }
}
