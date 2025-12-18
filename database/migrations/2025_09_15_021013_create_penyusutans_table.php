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
        Schema::create('penyusutan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aset_detil_id');
            $table->date('tgl_penilaian');
            $table->string('nilai_penyusutan', 255);
            $table->string('nilai_akhir_aset', 255);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyusutan');
    }
};
