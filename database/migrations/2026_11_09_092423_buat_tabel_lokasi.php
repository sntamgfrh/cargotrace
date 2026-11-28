<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel lokasi.
     */
    public function up(): void
    {
        Schema::create('lokasi', function (Blueprint $table) {
            $table->id();

            // Informasi lokasi
            $table->string('nama_lokasi');
            $table->string('jenis_lokasi');
            $table->string('kota');
            $table->string('negara');
            $table->text('alamat')->nullable();

            // Koordinat untuk peta
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Informasi tambahan
            $table->text('keterangan')->nullable();

            // Waktu data dibuat dan diperbarui
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel lokasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokasi');
    }
};
