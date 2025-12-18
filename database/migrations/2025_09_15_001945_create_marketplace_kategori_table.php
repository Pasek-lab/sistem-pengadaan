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
        Schema::create('marketplace_kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique(); // Untuk URL yang ramah
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('master_aset_lv1_id')->nullable();
            $table->unsignedBigInteger('master_aset_lv2_id')->nullable();
            $table->unsignedBigInteger('master_aset_lv3_id')->nullable();
            $table->unsignedBigInteger('master_aset_lv4_id')->nullable();
            $table->unsignedBigInteger('master_aset_lv5_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_kategori');
    }
};
