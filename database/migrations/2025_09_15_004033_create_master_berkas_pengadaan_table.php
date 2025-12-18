<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_berkas_pengadaan', function (Blueprint $table) {
            $table->id();
            $table->string('uraian'); // Contoh: "Dokumen Administrasi", "Dokumen Teknis"
            $table->timestamps();
            $table->softDeletes(); // Untuk fitur soft delete
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_berkas_pengadaan');
    }
};