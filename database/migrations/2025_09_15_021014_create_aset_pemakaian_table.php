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
        Schema::create('aset_pemakaian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aset_detil_id');
            $table->unsignedBigInteger('aset_ruangan_id');
            $table->unsignedBigInteger('master_sdm_id');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_pemakaian');
    }
};
