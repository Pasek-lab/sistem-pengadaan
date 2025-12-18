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
        Schema::create('master_aset_lv5', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('master_aset_lv4_id');
            $table->string('kode', 15);
            $table->string('penjelasan', 255);
            $table->tinyInteger('status')->default(true);
            $table->string('nilai_kapitalisasi', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_aset_lv5');
    }
};
