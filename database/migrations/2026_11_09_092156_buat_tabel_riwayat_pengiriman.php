<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel riwayat pengiriman.
     */
    public function up(): void
    {
        Schema::create('riwayat_pengiriman', function (Blueprint $table) {
            $table->id();

            // Menghubungkan riwayat dengan data pengiriman
            $table->foreignId('pengiriman_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            // Informasi riwayat
            $table->string('status');
            $table->string('lokasi');
            $table->text('keterangan')->nullable();

            // Waktu kejadian
            $table->timestamp('waktu_kejadian');

            // Waktu data dibuat dan diperbarui
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel riwayat pengiriman.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_pengiriman');
    }
};
