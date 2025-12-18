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
        Schema::create('aset_detil_peralatan_mesin', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aset_detil_id');
            $table->string('tipe', 255)->nullable();   
            $table->string('tahun_buat', 255)->nullable();   
            $table->string('nomor_seri', 255)->nullable();   
            $table->string('pabrikan', 255)->nullable();   
            $table->string('kapasitas', 255)->nullable();   
            $table->string('no_rangka', 255)->nullable();   
            $table->string('no_mesin', 255)->nullable();   
            $table->string('no_polisi', 255)->nullable();   
            $table->string('kapasitas_mesin', 255)->nullable();   
            $table->string('warna', 255)->nullable();   
            $table->string('no_bpkb', 255)->nullable();   
            $table->string('no_stnk', 255)->nullable();   
            $table->string('processor', 255)->nullable();   
            $table->string('ram', 255)->nullable();   
            $table->string('storage', 255)->nullable();   
            $table->string('os', 255)->nullable();   
            $table->string('spesifikasi_teknis', 255)->nullable();   
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_detil_peralatan_mesin');
    }
};
