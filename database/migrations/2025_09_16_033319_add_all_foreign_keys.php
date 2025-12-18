<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * ================================
         * MASTER DATA
         * ================================
         */

        // master_aset hierarchy
        Schema::table('master_aset_lv2', function (Blueprint $table) {
            $table->foreign('master_aset_lv1_id')->references('id')->on('master_aset_lv1')->onDelete('cascade');
        });

        Schema::table('master_aset_lv3', function (Blueprint $table) {
            $table->foreign('master_aset_lv2_id')->references('id')->on('master_aset_lv2')->onDelete('cascade');
        });

        Schema::table('master_aset_lv4', function (Blueprint $table) {
            $table->foreign('master_aset_lv3_id')->references('id')->on('master_aset_lv3')->onDelete('cascade');
        });

        Schema::table('master_aset_lv5', function (Blueprint $table) {
            $table->foreign('master_aset_lv4_id')->references('id')->on('master_aset_lv4')->onDelete('cascade');
        });

        // master_sdm
        Schema::table('master_sdm', function (Blueprint $table) {
            $table->foreign('master_unit_id')->references('id')->on('master_unit');
        });

        // role_unit_assignment
        Schema::table('role_unit_assignment', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('master_unit_id')->references('id')->on('master_unit')->onDelete('cascade');
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
        });

        /**
         * ================================
         * PENGADAAN
         * ================================
         */
        Schema::table('vendor', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('pengadaan', function (Blueprint $table) {
            $table->foreign('master_kebutuhan_id')->references('id')->on('master_identifikasi_kebutuhan');
            $table->foreign('master_cara_pengadaan_id')->references('id')->on('master_cara_pengadaan');
            $table->foreign('winner_vendor_id')->references('id')->on('vendor')->nullOnDelete();
        });

        Schema::table('blacklists', function (Blueprint $table) {
            $table->foreign('vendor_id')->references('id')->on('vendor')->onDelete('cascade');
        });

        Schema::table('peserta_pengadaan', function (Blueprint $table) {
            $table->foreign('pengadaan_id')->references('id')->on('pengadaan')->onDelete('cascade');
            $table->foreign('vendor_id')->references('id')->on('vendor')->onDelete('cascade');
        });

        Schema::table('jadwal_pengadaan', function (Blueprint $table) {
            $table->foreign('pengadaan_id')->references('id')->on('pengadaan')->onDelete('cascade');
        });

        /**
         * ================================
         * BERKAS VENDOR PENGADAAN
         * ================================
         */
        Schema::table('berkas_vendor_pengadaan', function (Blueprint $table) {
            // Relasi ke Tabel Pengadaan
            $table->foreign('pengadaan_id')
                ->references('id')->on('pengadaan')
                ->onDelete('cascade'); // Jika pengadaan dihapus, berkas penawaran ikut terhapus

            // Relasi ke Tabel Vendor
            $table->foreign('vendor_id')
                ->references('id')->on('vendor')
                ->onDelete('cascade'); // Jika vendor dihapus, berkasnya ikut terhapus

            // --- TAMBAHAN RELASI BARU DISINI ---
            // Pastikan kolom 'master_berkas_pengadaan_id' sudah ada di tabelnya ya kak
            $table->foreign('master_berkas_pengadaan_id')
                ->references('id')->on('master_berkas_pengadaan')
                ->nullOnDelete(); // Atau 'cascade' tergantung kebutuhan
        });

        /**
         * ================================
         * ASET HEAD & DETIL
         * ================================
         */
        Schema::table('aset_head', function (Blueprint $table) {
            $table->foreign('pengadaan_id')->references('id')->on('pengadaan')->nullOnDelete(); // Saya ganti ke nullOnDelete agar lebih aman
            $table->foreign('master_aset_lv1_id')->references('id')->on('master_aset_lv1');
            $table->foreign('master_aset_lv2_id')->references('id')->on('master_aset_lv2');
            $table->foreign('master_aset_lv3_id')->references('id')->on('master_aset_lv3');
            $table->foreign('master_aset_lv4_id')->references('id')->on('master_aset_lv4');
            $table->foreign('master_aset_lv5_id')->references('id')->on('master_aset_lv5');
            $table->foreign('master_unit_id')->references('id')->on('master_unit');
        });

        Schema::table('aset_detil', function (Blueprint $table) {
            $table->foreign('aset_head_id')->references('id')->on('aset_head')->onDelete('cascade');
            $table->foreign('master_aset_lv1_id')->references('id')->on('master_aset_lv1');
            $table->foreign('master_aset_lv2_id')->references('id')->on('master_aset_lv2');
            $table->foreign('master_aset_lv3_id')->references('id')->on('master_aset_lv3');
            $table->foreign('master_aset_lv4_id')->references('id')->on('master_aset_lv4');
            $table->foreign('master_aset_lv5_id')->references('id')->on('master_aset_lv5');
            $table->foreign('master_unit_id')->references('id')->on('master_unit');
        });

        // detil_aset_tanah
        Schema::table('aset_detil_tanah', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
        });

        // detil_aset_gedung
        Schema::table('aset_detil_gedung', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
            $table->foreign('aset_detil_tanah_id')->references('id')->on('aset_detil_tanah')->nullOnDelete();
        });

        // --- RELASI BARU UNTUK ASET DETIL LAINNYA ---
        Schema::table('aset_detil_peralatan_mesin', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
        });

        Schema::table('aset_detil_jalan_jaringan', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
        });

        Schema::table('aset_detil_aset_tetap_lainnya', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
        });

        Schema::table('aset_detil_kdp', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
        });

        Schema::table('aset_detil_takberwujud', function (Blueprint $table) {
            // Memperbaiki typo 'detiil' dari SQL dump
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
        });


        /**
         * ================================
         * RUANGAN
         * ================================
         */
        Schema::table('aset_ruangan', function (Blueprint $table) {
            // Ini adalah block relasi BARU/DIUBAH untuk aset_ruangan
            $table->foreign('master_unit_id')->references('id')->on('master_unit');
            $table->foreign('gedung_aset_id')->references('id')->on('aset_detil')->onDelete('cascade'); // Merujuk ke aset_detil (gedung)
            $table->foreign('aset_kategori_ruangan_id')->references('id')->on('aset_kategori_ruang'); // Merujuk ke tabel aset_kategori_ruang
            // Memperbaiki typo 'penganggungjawab' dari SQL dump
            $table->foreign('penanggungjawab_ruang_id')->references('id')->on('master_sdm')->nullOnDelete();
        });


        /**
         * ================================
         * TRANSAKSI (MUTASI, PEMAKAIAN, DLL)
         * ================================
         */
        Schema::table('mutasi', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
            $table->foreign('master_sdm_id')->references('id')->on('master_sdm')->nullOnDelete();
            $table->foreign('ruangan_id')->references('id')->on('aset_ruangan')->nullOnDelete();
        });

        Schema::table('pemeliharaan', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
        });

        Schema::table('penyusutan', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
        });

        // --- RELASI BARU ---
        Schema::table('aset_pemakaian', function (Blueprint $table) {
            $table->foreign('aset_detil_id')->references('id')->on('aset_detil')->onDelete('cascade');
            $table->foreign('aset_ruangan_id')->references('id')->on('aset_ruangan')->onDelete('cascade');
            $table->foreign('master_sdm_id')->references('id')->on('master_sdm')->onDelete('cascade');
        });

        /**
         * ================================
         * MARKETPLACE KATEGORI RELASI
         * ================================
         */
        Schema::table('marketplace_kategori', function (Blueprint $table) {
            $table->foreign('master_aset_lv1_id')->references('id')->on('master_aset_lv1')->nullOnDelete();
            $table->foreign('master_aset_lv2_id')->references('id')->on('master_aset_lv2')->nullOnDelete();
            $table->foreign('master_aset_lv3_id')->references('id')->on('master_aset_lv3')->nullOnDelete();
            $table->foreign('master_aset_lv4_id')->references('id')->on('master_aset_lv4')->nullOnDelete();
            $table->foreign('master_aset_lv5_id')->references('id')->on('master_aset_lv5')->nullOnDelete();
        });

        Schema::table('marketplace_produk', function (Blueprint $table) {

            // 1. Relasi ke Kategori
            $table->foreign('marketplace_kategori_id')
                ->references('id')->on('marketplace_kategori')
                ->nullOnDelete(); // Jika kategori dihapus, produk ini jadi 'null'

            // 2. Relasi ke Vendor
            $table->foreign('vendor_id')
                ->references('id')->on('vendor') // Tabel vendor Anda
                ->cascadeOnDelete(); // Jika vendor dihapus, semua produknya ikut terhapus
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Daftar tabel dan kolom foreign key untuk di-drop
        $tables = [
            'master_aset_lv2' => ['master_aset_lv1_id'],
            'master_aset_lv3' => ['master_aset_lv2_id'],
            'master_aset_lv4' => ['master_aset_lv3_id'],
            'master_aset_lv5' => ['master_aset_lv4_id'],
            'master_sdm'      => ['master_unit_id'],
            'role_unit_assignment' => ['user_id', 'master_unit_id', 'role_id'],
            'vendor'          => ['user_id'],
            'pengadaan'       => ['master_kebutuhan_id', 'master_cara_pengadaan_id', 'winner_vendor_id'],
            'blacklists'      => ['vendor_id'],
            'peserta_pengadaan' => ['pengadaan_id', 'vendor_id'],
            'jadwal_pengadaan' => ['pengadaan_id'],
            'berkas_vendor_pengadaan' => ['pengadaan_id', 'vendor_id', 'master_berkas_pengadaan_id'],
            'aset_head'       => ['pengadaan_id', 'master_aset_lv1_id', 'master_aset_lv2_id', 'master_aset_lv3_id', 'master_aset_lv4_id', 'master_aset_lv5_id', 'master_unit_id'],
            'aset_detil'      => ['aset_head_id', 'master_aset_lv1_id', 'master_aset_lv2_id', 'master_aset_lv3_id', 'master_aset_lv4_id', 'master_aset_lv5_id', 'master_unit_id'],
            'aset_detil_tanah' => ['aset_detil_id'],
            'aset_detil_gedung' => ['aset_detil_id', 'aset_detil_tanah_id'],

            // --- BARU ---
            'aset_detil_peralatan_mesin' => ['aset_detil_id'],
            'aset_detil_jalan_jaringan' => ['aset_detil_id'],
            'aset_detil_aset_tetap_lainnya' => ['aset_detil_id'],
            'aset_detil_kdp' => ['aset_detil_id'],
            'aset_detil_takberwujud' => ['aset_detil_id'],
            'aset_pemakaian' => ['aset_detil_id', 'aset_ruangan_id', 'master_sdm_id'],

            // --- DIUBAH ---
            'aset_ruangan'    => ['master_unit_id', 'gedung_aset_id', 'aset_kategori_ruangan_id', 'penanggungjawab_ruang_id'],

            'mutasi'          => ['aset_detil_id', 'master_sdm_id', 'ruangan_id'],
            'pemeliharaan'    => ['aset_detil_id'],
            'penyusutan'      => ['aset_detil_id'],
            'marketplace_kategori' => ['master_aset_lv1_id', 'master_aset_lv2_id', 'master_aset_lv3_id', 'master_aset_lv4_id', 'master_aset_lv5_id'],
            'marketplace_produk' => ['marketplace_kategori_id', 'vendor_id'],
        ];

        // Matikan pengecekan foreign key sementara
        Schema::disableForeignKeyConstraints();

        foreach ($tables as $table => $columns) {
            // Cek jika tabel ada sebelum mencoba drop foreign key
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) use ($columns) {
                    foreach ($columns as $col) {
                        // Cek jika kolom ada sebelum drop
                        if (Schema::hasColumn($table, $col)) {
                            // Nama foreign key di Laravel biasanya: nama_tabel_nama_kolom_foreign
                            // $table->dropForeign("{$table}_{$col}_foreign");
                            // Cara lebih aman:
                            $table->dropForeign([$col]);
                        }
                    }
                });
            }
        }

        // Nyalakan kembali
        Schema::enableForeignKeyConstraints();
    }
};
