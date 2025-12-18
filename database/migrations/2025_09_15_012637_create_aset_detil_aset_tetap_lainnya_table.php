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
        Schema::create('aset_detil_aset_tetap_lainnya', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aset_detil_id');
            $table->string('jenis', 255)->nullable();
            $table->string('identifikasi_khusus', 255)->nullable();
            $table->string('pencipta', 255)->nullable();
            $table->year('tahun_terbit')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_detil_aset_tetap_lainnya');
    }
};
