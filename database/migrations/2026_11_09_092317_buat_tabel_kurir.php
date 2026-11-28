<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel kurir.
     */
    public function up(): void
    {
        Schema::create('kurir', function (Blueprint $table) {
            $table->id();

            // Identitas kurir
            $table->string('nama_kurir');
            $table->string('email')->unique();
            $table->string('telepon');
            $table->string('nomor_identitas')->nullable();

            // Informasi kendaraan
            $table->string('jenis_kendaraan')->nullable();
            $table->string('nomor_kendaraan')->nullable();

            // Status kurir
            $table->string('status')->default('aktif');

            // Alamat kurir
            $table->text('alamat')->nullable();

            // Waktu data dibuat dan diperbarui
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel kurir.
     */
    public function down(): void
    {
        Schema::dropIfExists('kurir');
    }
};
