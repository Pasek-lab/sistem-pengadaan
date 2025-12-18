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
        Schema::create('peserta_pengadaan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pengadaan_id');
            $table->unsignedBigInteger('vendor_id'); // Merujuk ke tabel vendors
            $table->timestamps();
            $table->softDeletes(); // Menggunakan softDeletes untuk DELETED_AT
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta_pengadaan');
    }
};
