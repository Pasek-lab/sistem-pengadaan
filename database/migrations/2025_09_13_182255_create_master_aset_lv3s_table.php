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
        Schema::create('master_aset_lv3', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('master_aset_lv2_id');
            $table->string('kode', 15);
            $table->string('penjelasan', 255);
            $table->tinyInteger('status')->default(true);
            $table->integer('persentase_penyusutan')->nullable();
            $table->integer('umur_ekonomis')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_aset_lv3');
    }
};
