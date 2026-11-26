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
    Schema::create('pembayarans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('daftar_service_id')
              ->constrained('daftar_services')
              ->cascadeOnDelete()
              ->unique();

        $table->decimal('jumlah_biaya', 12, 2);

        $table->enum('jenis_pembayaran', [
            'Cash/Tunai',
            'Non Tunai'
        ]);

        $table->date('tanggal_pembayaran');

        $table->string('keterangan')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
