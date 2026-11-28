<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pengiriman.
     */
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            // Informasi pengiriman
            $table->string('nomor_resi')->unique();

            // Data pengirim
            $table->string('nama_pengirim');
            $table->string('telepon_pengirim');
            $table->text('alamat_pengirim');

            // Data penerima
            $table->string('nama_penerima');
            $table->string('telepon_penerima');
            $table->text('alamat_penerima');

            // Lokasi pengiriman
            $table->string('kota_asal');
            $table->string('negara_asal');
            $table->string('kota_tujuan');
            $table->string('negara_tujuan');

            // Informasi paket
            $table->text('deskripsi_paket');
            $table->decimal('berat', 10, 2);
            $table->string('jenis_layanan');
            $table->decimal('biaya_pengiriman', 12, 2);

            // Status dan waktu pengiriman
            $table->string('status')->default('menunggu');
            $table->timestamp('perkiraan_tiba')->nullable();
            $table->timestamp('waktu_dikirim')->nullable();
            $table->timestamp('waktu_diterima')->nullable();

            // Catatan tambahan
            $table->text('catatan')->nullable();

            // Waktu data dibuat dan diperbarui
            $table->timestamps();

            // Menghapus data secara sementara
            $table->softDeletes();
        });
    }

    /**
     * Menghapus tabel pengiriman.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
