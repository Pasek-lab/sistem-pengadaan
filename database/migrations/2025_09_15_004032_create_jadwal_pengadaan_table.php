<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jadwal_pengadaan', function (Blueprint $table) {
            $table->id();

            // Kolom ID relasi ke tabel 'pengadaan' (FK akan ditambahkan di file lain)
            $table->unsignedBigInteger('pengadaan_id');

            // KOLOM BARU PENGGANTI 'tanggal'
            // Menggunakan tipe data timestamp untuk menyimpan tanggal dan waktu yang spesifik
            $table->timestamp('timestamp_start')->comment('Waktu mulai kegiatan (Tanggal dan Jam)');
            $table->timestamp('timestamp_end')->nullable()->comment('Waktu berakhir kegiatan (Tanggal dan Jam)');

            $table->string('kegiatan', 255);
            $table->integer('urutan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_pengadaan');
    }
};
