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
        Schema::create('aset_detil_kdp', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aset_detil_id');   
            $table->string('nama_proyek', 255)->nullable();
            $table->year('tahun_anggaran')->nullable();
            $table->decimal('nilai_kontrak', 15, 2)->nullable();
            $table->decimal('progres', 15, 2)->nullable();
            $table->string('kontraktor', 255)->nullable();
            $table->date('rencana_selesai')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_detil_kdp');
    }
};
