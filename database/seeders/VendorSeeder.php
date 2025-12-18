<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Matikan pengecekan foreign key sementara agar truncate berhasil
        Schema::disableForeignKeyConstraints();

        // Hapus data lama
        Vendor::truncate();

        // Nyalakan kembali pengecekan foreign key
        Schema::enableForeignKeyConstraints();

        // Data dummy yang sudah diperbarui dengan kolom baru
        $vendors = [
            [
                'nama' => 'PT. Sinar Jaya Abadi',
                'alamat' => 'Jl. Gatot Subroto No. 12, Jakarta',
                'no_telepon' => '021-5551234',            // Baru
                'email' => 'admin@sinarjaya.com',         // Baru
                'pic' => 'Budi Santoso',
                'jabatan_pic' => 'Manajer Marketing',
                'jenis_jasa' => 'Penyediaan Alat Tulis Kantor (ATK)', // Baru
                'mou' => 'MOU/SJA/2024/001',              // Baru
                'user_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'CV. Mitra Komputindo',
                'alamat' => 'Jl. Hayam Wuruk No. 88, Denpasar',
                'no_telepon' => '0361-987654',
                'email' => 'sales@mitrakomputindo.co.id',
                'pic' => 'Dewi Lestari',
                'jabatan_pic' => 'Kepala Cabang',
                'jenis_jasa' => 'Pengadaan dan Perawatan Komputer/Laptop',
                'mou' => 'MOU/MK/2024/002',
                'user_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'UD. Bangun Perkasa',
                'alamat' => 'Jl. Pahlawan No. 45, Surabaya',
                'no_telepon' => '031-777888',
                'email' => 'info@bangunperkasa.id',
                'pic' => 'Agus Wijaya',
                'jabatan_pic' => 'Pemilik',
                'jenis_jasa' => 'Penyediaan Bahan Bangunan dan Renovasi',
                'mou' => 'MOU/BP/2024/003',
                'user_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'PT. Cipta Solusi Teknologi',
                'alamat' => 'Jl. Sudirman Kav. 5, Bandung',
                'no_telepon' => '022-654321',
                'email' => 'support@ciptatech.com',
                'pic' => 'Rina Hartono',
                'jabatan_pic' => 'Account Executive',
                'jenis_jasa' => 'Jasa Pengembangan Software dan Website',
                'mou' => 'MOU/CST/2024/004',
                'user_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'CV. Graha Furnitur',
                'alamat' => 'Jl. Imam Bonjol No. 101, Medan',
                'no_telepon' => '061-456789',
                'email' => 'marketing@grahafurnitur.net',
                'pic' => 'Sari Indah',
                'jabatan_pic' => 'Staf Penjualan',
                'jenis_jasa' => 'Pengadaan Meubelair dan Interior Kantor',
                'mou' => 'MOU/GF/2024/005',
                'user_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Masukkan data ke dalam tabel 'vendor'
        DB::table('vendor')->insert($vendors);
    }
}
