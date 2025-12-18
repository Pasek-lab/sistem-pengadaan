<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('master_unit', function (Blueprint $table) {
            $table->id();
            $table->integer('source_key')->unique();
            $table->integer('unit_kerja_group_key')->nullable();
            $table->string('uk_kode', 10)->nullable();
            $table->string('nama_unit', 255)->nullable();
            $table->string('group_nama', 255)->nullable();
            $table->integer('uk_pid')->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_unit');
    }
};
