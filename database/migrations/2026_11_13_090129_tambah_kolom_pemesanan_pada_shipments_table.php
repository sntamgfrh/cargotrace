<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            // Relasi pelanggan
            $table->foreignId('customer_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();

            // Relasi perusahaan pengiriman
            $table->foreignId('perusahaan_pengiriman_id')
                ->nullable()
                ->constrained('perusahaan_pengiriman')
                ->nullOnDelete();

            // Relasi lokasi asal dan tujuan
            $table->foreignId('lokasi_asal_id')
                ->nullable()
                ->constrained('lokasi')
                ->nullOnDelete();

            $table->foreignId('lokasi_tujuan_id')
                ->nullable()
                ->constrained('lokasi')
                ->nullOnDelete();

            // Informasi barang
            $table->string('jenis_barang')->nullable();
            $table->decimal('volume', 10, 2)->nullable();

            // Estimasi keberangkatan
            $table->timestamp('estimasi_keberangkatan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['perusahaan_pengiriman_id']);
            $table->dropForeign(['lokasi_asal_id']);
            $table->dropForeign(['lokasi_tujuan_id']);

            $table->dropColumn([
                'customer_id',
                'perusahaan_pengiriman_id',
                'lokasi_asal_id',
                'lokasi_tujuan_id',
                'jenis_barang',
                'volume',
                'estimasi_keberangkatan',
            ]);
        });
    }
};
