<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('master_sdm', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('master_unit_id');
            $table->string('nomor_induk', 20);
            $table->string('nip_nir', 22);
            $table->string('nik', 16);
            $table->string('nama', 255);
            $table->string('email', 100)->nullable();
            $table->string('jk', 10);
            $table->string('hp', 15);
            $table->string('photo', 255);
            $table->integer('status_sdm');
            $table->string('status_sdm_nama', 150);
            $table->integer('status_aktif');
            $table->string('status_aktif_nama', 150);
            $table->enum('jenis',['dosen', 'pegawai'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_sdm');
    }
};
