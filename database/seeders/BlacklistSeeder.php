<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blacklist;
use Carbon\Carbon;

class BlacklistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Asumsi Vendor ID 1 ada
        // Vendor 1 = Aktif Blacklist (Ditayangkan)
        Blacklist::create([
            'vendor_id' => 1,
            'tgl_berlaku' => Carbon::now(),
            'tgl_status' => Carbon::now(),
            'durasi_bulan' => 6,
            'status' => 0, // 0 = Ditayangkan
            'keterangan' => 'Blacklist karena wanprestasi.',
        ]);

        // Asumsi Vendor ID 2 ada
        // Vendor 2 = Pernah Blacklist (Sudah Berakhir)
        Blacklist::create([
            'vendor_id' => 2,
            'tgl_berlaku' => Carbon::now()->subYear(1), // Berlaku 1 tahun lalu
            'tgl_status' => Carbon::now()->subMonths(6), // Status berakhir 6 bln lalu
            'durasi_bulan' => 6,
            'status' => 2, // 2 = Berakhir
            'keterangan' => 'Blacklist sudah selesai.',
        ]);

        // Vendor 3 tidak di-create di sini = Tidak pernah blacklist
    }
}