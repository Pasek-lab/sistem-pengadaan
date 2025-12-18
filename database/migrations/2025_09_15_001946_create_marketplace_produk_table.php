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
        Schema::create('marketplace_produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('merk')->nullable();
            $table->string('tipe')->nullable();
            $table->integer('stok')->default(0);        // Agar tidak over-order
            $table->string('satuan')->default('Unit');  // Agar jelas (Pcs/Box/Set)
            $table->string('slug')->unique();
            $table->longText('deskripsi')->nullable();
            $table->decimal('harga', 15, 2)->default(0);
            $table->string('gambar')->nullable();

            // --- HANYA DEFINISI KOLOM ---
            // Kita hanya siapkan "wadah" untuk ID-nya

            $table->unsignedBigInteger('marketplace_kategori_id')->nullable();
            $table->unsignedBigInteger('vendor_id'); // Asumsi 1 produk PASTI punya 1 vendor

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_produk');
    }
};
