<?php

namespace App\Models;

use App\Models\AsetDetil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class AsetHead extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'aset_head';

    protected $fillable = [
        'pengadaan_id',
        'master_aset_lv1_id',
        'master_aset_lv2_id',
        'master_aset_lv3_id',
        'master_aset_lv4_id',
        'master_aset_lv5_id',
        'nama_aset',
        'tahun_aset',
        'link_foto_awal',
        'jumlah',
        'keterangan',
        'status',
        'master_unit_id',
        'file_bast_0',
        'catatan_verifikator_pengadaan',
        'sipepeng_rka_id',
        'sumber_aset',
    ];

    public function pengadaan()
    {
        return $this->belongsTo(Pengadaan::class, 'pengadaan_id');
    }

    public function details()
    {
        return $this->hasMany(AsetDetil::class, 'aset_head_id');
    }

    public function masterUnit()
    {
        return $this->belongsTo(MasterUnit::class, 'master_unit_id');
    }

    public function masterAsetLv1()
    {
        return $this->belongsTo(MasterAsetLv1::class, 'master_aset_lv1_id');
    }

    public function masterAsetLv2()
    {
        return $this->belongsTo(MasterAsetLv2::class, 'master_aset_lv2_id');
    }

    public function masterAsetLv3()
    {
        return $this->belongsTo(MasterAsetLv3::class, 'master_aset_lv3_id');
    }

    public function masterAsetLv4()
    {
        return $this->belongsTo(MasterAsetLv4::class, 'master_aset_lv4_id');
    }

    public function masterAsetLv5()
    {
        return $this->belongsTo(MasterAsetLv5::class, 'master_aset_lv5_id');
    }

    /**
     * Relasi BARU untuk mengambil ringkasan AsetDetil
     * berdasarkan query yang Anda berikan.
     */
    public function detilSummary()
    {
        // Kita menggunakan hasMany karena AsetHead punya banyak AsetDetil,
        // lalu kita modifikasi query-nya.
        return $this->hasMany(AsetDetil::class, 'aset_head_id')
            ->select([
                'aset_head_id', // Penting untuk relasi
                'merk',
                'nilai_perolehan_awal',
                'tipe',
                DB::raw('COUNT(*) as jumlah_aset') // Query COUNT() Anda
            ])
            ->groupBy('aset_head_id', 'merk', 'nilai_perolehan_awal', 'tipe');
    }

}
