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
        Schema::create('aset_ruangan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('master_unit_id');
            $table->unsignedBigInteger('gedung_aset_id');
            $table->unsignedBigInteger('aset_kategori_ruangan_id');
            $table->string('kode', 50);
            $table->string('nama', 255);
            $table->integer('lantai');
            $table->integer('kapasitas');
            $table->double('luas');
            $table->text('keterangan');
            $table->string('file_ruang', 255);
            $table->tinyInteger('status_pinjam')->default(0);
            $table->unsignedBigInteger('penanggungjawab_ruang_id')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_ruangan');
    }
};
