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
    Schema::create('kendaraans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('pelanggan_id')
              ->constrained('pelanggans')
              ->cascadeOnDelete();

        $table->string('no_plat')->unique();

        $table->enum('jenis_kendaraan', [
            'Matic',
            'Manual Transmisi'
        ]);

        $table->string('no_stnk')->nullable();
        $table->year('tahun_pembuatan')->nullable();
        $table->string('nama_pemilik');
        $table->string('warna_kendaraan')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kendaraans');
    }
};
