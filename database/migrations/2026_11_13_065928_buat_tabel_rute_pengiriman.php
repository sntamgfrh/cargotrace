<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rute_pengiriman', function (Blueprint $table) {
            $table->id();

            $table->string('kode_rute')->unique();

            $table->foreignId('lokasi_asal_id')
                ->constrained('lokasi')
                ->restrictOnDelete();

            $table->foreignId('lokasi_tujuan_id')
                ->constrained('lokasi')
                ->restrictOnDelete();

            $table->decimal('jarak_km', 10, 2);
            $table->string('estimasi_waktu');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rute_pengiriman');
    }
};
