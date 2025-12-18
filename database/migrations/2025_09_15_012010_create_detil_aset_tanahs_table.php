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
        Schema::create('aset_detil_tanah', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aset_detil_id');
            $table->decimal('luas', 15, 2)->nullable();
            $table->string('status_sertifikat', 100)->nullable();
            $table->string('nomor_sertifikat', 100)->nullable();
            $table->text('link_sertifikat')->nullable();
            $table->string('no_psp', 255)->nullable();
            $table->string('penggunaan', 255)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->string('provinsi', 255)->nullable();
            $table->string('kab_kota', 255)->nullable();
            $table->string('kecamatan', 255)->nullable();
            $table->string('kel_desa', 255)->nullable();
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
        Schema::dropIfExists('aset_detil_tanah');
    }
};
