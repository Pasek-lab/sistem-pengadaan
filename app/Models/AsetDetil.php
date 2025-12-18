<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsetDetil extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'aset_detil';

    protected $fillable = [
        'aset_head_id',
        'master_aset_lv1_id',
        'master_aset_lv2_id',
        'master_aset_lv3_id',
        'master_aset_lv4_id',
        'master_aset_lv5_id',
        'kode_aset',
        'nup',
        'merk',
        'kondisi',
        'link_foto_terkini',
        'nilai_perolehan_awal',
        'master_unit_id',
        'is_boleh_pinjam',
        'tipe',
        'serial_number',
        'catatan_pengisi',
    ];

    public function asetHead()
    {
        return $this->belongsTo(AsetHead::class, 'aset_head_id');
    }

    public function masterUnit()
    {
        return $this->belongsTo(MasterUnit::class, 'master_unit_id');
    }

    public function mutasi()
    {
        return $this->hasMany(Mutasi::class, 'aset_detil_id');
    }

    public function pemeliharaan()
    {
        return $this->hasMany(Pemeliharaan::class, 'aset_detil_id');
    }

    public function penyusutan()
    {
        return $this->hasMany(Penyusutan::class, 'aset_detil_id');
    }

    public function detailGedung()
    {
        return $this->hasOne(DetilAsetBangunan::class, 'aset_detil_id');
    }

    public function detailTanah()
    {
        return $this->hasOne(DetilAsetTanah::class, 'aset_detil_id');
    }

    public function getKondisiFormattedAttribute(): string
    {
        return match ($this->kondisi) {
            'B' => 'Baik',
            'RR' => 'Rusak Ringan',
            'RB' => 'Rusak Berat',
            default => 'Tidak Diketahui',
        };
    }

    /**
     * Relasi ke detil peralatan & mesin.
     */
    public function detailPeralatanMesin()
    {
        return $this->hasOne(AsetDetilPeralatanMesin::class);
    }

    /**
     * Relasi ke detil jalan & jaringan.
     */
    public function detailJalanJaringan()
    {
        return $this->hasOne(AsetDetilJalanJaringan::class);
    }

    /**
     * Relasi ke detil aset tetap lainnya.
     */
    public function detailAsetTetapLainnya()
    {
        return $this->hasOne(AsetDetilAsetTetapLainnya::class);
    }

    /**
     * Relasi ke detil KDP (Konstruksi Dalam Pengerjaan).
     */
    public function detailKdp()
    {
        return $this->hasOne(AsetDetilKdp::class);
    }

    /**
     * Relasi ke detil aset takberwujud.
     */
    public function detailTakberwujud()
    {
        return $this->hasOne(AsetDetilTakberwujud::class);
    }
}
