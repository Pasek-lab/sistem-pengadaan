<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketplaceProduk extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'marketplace_produk';
    protected $fillable = [
        'nama',
        'merk',
        'tipe',
        'stok',
        'satuan',
        'slug',
        'deskripsi',
        'harga',
        'gambar',
        'marketplace_kategori_id',
        'vendor_id'
    ];

    // Satu produk milik satu kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(MarketplaceKategori::class, 'marketplace_kategori_id');
    }

    // Satu produk milik satu vendor
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    // Accessor untuk menampilkan nama lengkap otomatis
    // Cara panggil di blade: {{ $item->nama_lengkap }}
    public function getNamaLengkapAttribute()
    {
        // Cek apakah merk sudah ada di dalam string nama? (Untuk jaga-jaga data lama)
        // Jika nama = "Laptop", merk = "Acer", tipe = "V5" -> Hasil: "Laptop Acer V5"

        $full = $this->nama;

        if ($this->merk) {
            $full .= ' ' . $this->merk;
        }

        if ($this->tipe) {
            $full .= ' ' . $this->tipe;
        }

        return $full;
    }
}
