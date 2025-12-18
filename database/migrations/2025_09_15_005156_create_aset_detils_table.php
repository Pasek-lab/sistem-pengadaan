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
        Schema::create('aset_detil', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aset_head_id');
            $table->unsignedBigInteger('master_aset_lv1_id');
            $table->unsignedBigInteger('master_aset_lv2_id');
            $table->unsignedBigInteger('master_aset_lv3_id');
            $table->unsignedBigInteger('master_aset_lv4_id');
            $table->unsignedBigInteger('master_aset_lv5_id');
            $table->string('kode_aset', 20);
            $table->integer('nup')->nullable();
            $table->string('merk', 255)->nullable();
            $table->enum('kondisi', ['B', 'RR', 'RB'])->comment('B: Baik, RR: Rusak Ringan, RB: Rusak Berat');
            $table->text('link_foto_terkini')->nullable();
            $table->string('nilai_perolehan_awal', 255)->nullable();
            $table->unsignedBigInteger('master_unit_id');
            $table->tinyInteger('is_boleh_pinjam')->default(1);
            $table->string('tipe', 255)->nullable();
            $table->string('serial_number', 255)->nullable();
            $table->text('catatan_pengisi')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_detil');
    }
};
