<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahapan_transportasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengiriman_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            $table->foreignId('armada_id')
                ->constrained('armada')
                ->restrictOnDelete();

            $table->unsignedInteger('urutan');
            $table->string('lokasi_asal');
            $table->string('lokasi_tujuan');
            $table->dateTime('waktu_berangkat')->nullable();
            $table->dateTime('waktu_tiba')->nullable();
            $table->string('status')->default('menunggu');

            $table->timestamps();

            $table->unique(['pengiriman_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahapan_transportasi');
    }
};