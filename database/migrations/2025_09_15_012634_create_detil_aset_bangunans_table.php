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
        Schema::create('aset_detil_gedung', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aset_detil_id');
            $table->unsignedBigInteger('aset_detil_tanah_id')->nullable();
            $table->string('nama_bangunan', 255)->nullable();
            $table->string('type', 255)->nullable();
            $table->string('no_sk_psp', 255)->nullable();
            $table->decimal('luas_bangunan', 15, 2)->nullable();
            $table->integer('jumlah_lantai')->nullable();
            $table->string('konstruksi', 100)->nullable();
            $table->date('tgl_perolehan')->nullable();
            $table->year('tahun_bangun')->nullable();
            $table->integer('umur_ekonomis')->nullable();
            $table->string('fungsi', 255)->nullable();
            $table->string('koordinat', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aset_detil_gedung');
    }
};
