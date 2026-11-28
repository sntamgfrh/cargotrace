<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel perusahaan pengiriman.
     */
    public function up(): void
    {
        Schema::create('perusahaan_pengiriman', function (Blueprint $table) {
            $table->id();

            // Informasi perusahaan
            $table->string('nama_perusahaan');
            $table->string('kode_perusahaan')->unique();
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();

            // Alamat perusahaan
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('negara')->default('Indonesia');

            // Website perusahaan
            $table->string('website')->nullable();

            // Status perusahaan
            $table->string('status')->default('aktif');

            // Waktu data dibuat dan diperbarui
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel perusahaan pengiriman.
     */
    public function down(): void
    {
        Schema::dropIfExists('perusahaan_pengiriman');
    }
};
