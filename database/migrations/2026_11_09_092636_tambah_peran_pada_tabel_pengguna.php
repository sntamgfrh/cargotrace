<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan peran pada tabel pengguna.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('peran')->default('pelanggan');
            $table->string('telepon')->nullable();
            $table->text('alamat')->nullable();
        });
    }

    /**
     * Menghapus kolom tambahan dari tabel pengguna.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'peran',
                'telepon',
                'alamat',
            ]);
        });
    }
};
