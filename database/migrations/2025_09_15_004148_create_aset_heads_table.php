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
        Schema::create('aset_head', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pengadaan_id')->nullable();
            $table->unsignedBigInteger('master_aset_lv1_id');
            $table->unsignedBigInteger('master_aset_lv2_id');
            $table->unsignedBigInteger('master_aset_lv3_id');
            $table->unsignedBigInteger('master_aset_lv4_id');
            $table->unsignedBigInteger('master_aset_lv5_id');
            $table->string('nama_aset', 255);
            $table->string('tahun_aset', 4);
            $table->text('link_foto_awal')->nullable();
            $table->integer('jumlah');
            $table->text('keterangan');
            $table->tinyInteger('status');
            $table->unsignedBigInteger('master_unit_id');
            $table->text('file_bast_0')->nullable();
            $table->text('catatan_verifikator_pengadaan', 255)->nullable();
            $table->unsignedBigInteger('sipepeng_rka_id')->nullable();
            $table->string('sumber_aset', 20)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_head');
    }
};
