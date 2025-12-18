<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarketplaceKategori extends Model
{
    use HasFactory;
    protected $table = 'marketplace_kategori';
    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'master_aset_lv1_id',
        'master_aset_lv2_id',
        'master_aset_lv3_id',
        'master_aset_lv4_id',
        'master_aset_lv5_id'
    ];

    // Satu kategori punya banyak produk
    public function produks(): HasMany
    {
        return $this->hasMany(MarketplaceProduk::class, 'marketplace_kategori_id');
    }

    public function masterAsetLv1(): BelongsTo
    {
        return $this->belongsTo(MasterAsetLv1::class, 'master_aset_lv1_id');
    }

    public function masterAsetLv2(): BelongsTo
    {
        return $this->belongsTo(MasterAsetLv2::class, 'master_aset_lv2_id');
    }

    public function masterAsetLv3(): BelongsTo
    {
        return $this->belongsTo(MasterAsetLv3::class, 'master_aset_lv3_id');
    }

    public function masterAsetLv4(): BelongsTo
    {
        return $this->belongsTo(MasterAsetLv4::class, 'master_aset_lv4_id');
    }

    public function masterAsetLv5(): BelongsTo
    {
        return $this->belongsTo(MasterAsetLv5::class, 'master_aset_lv5_id');
    }
}
