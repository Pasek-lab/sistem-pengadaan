<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengadaan extends Model
{
    protected $table = 'pengadaan';
    protected $fillable = [
        'master_kebutuhan', 'tanggal', 'status', 'winner_vendor_id', 'keterangan'
    ];
    protected $casts = ['tanggal' => 'date'];

    public function items(): HasMany
    {
        return $this->hasMany(PengadaanItem::class);
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(JadwalPengadaan::class)->orderBy('tanggal');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'winner_vendor_id');
    }
}

// app/Models/PengadaanItem.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengadaanItem extends Model
{
    protected $table = 'pengadaan_items';
    protected $fillable = ['pengadaan_id','nama_aset','unit_id','volume','satuan','deskripsi'];

    public function pengadaan(): BelongsTo
    {
        return $this->belongsTo(Pengadaan::class);
    }
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}

// app/Models/JadwalPengadaan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPengadaan extends Model
{
    protected $table = 'jadwal_pengadaan';
    protected $fillable = ['pengadaan_id','tanggal','kegiatan','urutan'];
    protected $casts = ['tanggal' => 'date'];

    public function pengadaan(): BelongsTo
    {
        return $this->belongsTo(Pengadaan::class);
    }
}

// app/Models/Vendor.php (sederhana)
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $table = 'vendors';
    protected $fillable = ['nama'];
}

// app/Models/Unit.php (sederhana)
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'units';
    protected $fillable = ['nama'];
}
