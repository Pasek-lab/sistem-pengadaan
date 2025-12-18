<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berkas_vendor_pengadaan', function (Blueprint $table) {
            $table->id();
            
            // Foreign Key Columns (Relasi akan ditambahkan di file terpisah)
            $table->unsignedBigInteger('pengadaan_id');
            $table->unsignedBigInteger('vendor_id');
            
            // Jika Anda punya tabel master jenis berkas (misal: Dokumen Teknis, Administrasi)
            // Jika tidak punya, bisa diganti string('nama_dokumen')
            $table->unsignedBigInteger('master_berkas_pengadaan_id')->nullable(); 
            
            $table->text('link_berkas'); // Path file storage
            
            $table->timestamps();
            $table->softDeletes(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas_vendor_pengadaan');
    }
};