<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('armada', function (Blueprint $table) {
            $table->id();

            $table->foreignId('perusahaan_pengiriman_id')
                ->nullable()
                ->constrained('perusahaan_pengiriman')
                ->nullOnDelete();

            $table->string('kode_armada')->unique();
            $table->string('nama_armada');
            $table->enum('jenis_transportasi', [
                'truk',
                'kapal_laut',
                'pesawat',
            ]);

            $table->string('nomor_identitas')->nullable();
            $table->decimal('kapasitas', 12, 2)->nullable();
            $table->string('satuan_kapasitas')->nullable();
            $table->string('status')->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('armada');
    }
};