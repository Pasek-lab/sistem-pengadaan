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
        Schema::create('aset_detil_jalan_jaringan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aset_detil_id');
            $table->decimal('panjang', 15, 2)->nullable();
            $table->decimal('lebar', 15, 2)->nullable();
            $table->string('jenis_konstruksi', 255)->nullable();
            $table->string('kondisi', 50)->nullable();
            $table->year('tahun_bangun')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_detil_jalan_jaringan');
    }
};
