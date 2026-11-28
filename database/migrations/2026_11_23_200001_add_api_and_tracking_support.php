<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'api_token_hash')) {
                $table->string('api_token_hash', 64)->nullable()->unique();
            }
        });

        Schema::table('shipments', function (Blueprint $table) {
            if (!Schema::hasColumn('shipments', 'estimated_arrival')) {
                $table->timestamp('estimated_arrival')->nullable();
            }
            if (!Schema::hasColumn('shipments', 'delay_threshold_hours')) {
                $table->unsignedSmallInteger('delay_threshold_hours')->default(12);
            }
        });

        Schema::table('riwayat_pengiriman', function (Blueprint $table) {
            if (!Schema::hasColumn('riwayat_pengiriman', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable();
            }
            if (!Schema::hasColumn('riwayat_pengiriman', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable();
            }
            if (!Schema::hasColumn('riwayat_pengiriman', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('riwayat_pengiriman', 'jenis_event')) {
                $table->string('jenis_event')->default('status_update');
            }
        });

        if (!Schema::hasTable('shipment_exceptions')) {
            Schema::create('shipment_exceptions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
                $table->string('jenis');
                $table->string('severity')->default('LOW');
                $table->string('status')->default('OPEN');
                $table->text('deskripsi');
                $table->timestamp('detected_at')->useCurrent();
                $table->timestamp('resolved_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->index(['status', 'severity']);
            });
        }

        if (!Schema::hasTable('shipment_items')) {
            Schema::create('shipment_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
                $table->string('nama_barang');
                $table->text('deskripsi')->nullable();
                $table->unsignedInteger('kuantitas')->default(1);
                $table->decimal('berat', 10, 2)->nullable();
                $table->decimal('volume', 10, 2)->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('aksi');
                $table->string('entity_type');
                $table->unsignedBigInteger('entity_id')->nullable();
                $table->json('detail')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
                $table->index(['entity_type', 'entity_id']);
            });
        }

        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('shipment_items');
        Schema::dropIfExists('shipment_exceptions');

        Schema::table('shipments', function (Blueprint $table) {
            foreach (['estimated_arrival', 'delay_threshold_hours'] as $column) {
                if (Schema::hasColumn('shipments', $column)) $table->dropColumn($column);
            }
        });

        Schema::table('riwayat_pengiriman', function (Blueprint $table) {
            if (Schema::hasColumn('riwayat_pengiriman', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            foreach (['latitude', 'longitude', 'jenis_event'] as $column) {
                if (Schema::hasColumn('riwayat_pengiriman', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'api_token_hash')) {
                $table->dropUnique(['api_token_hash']);
                $table->dropColumn('api_token_hash');
            }
        });
    }
};
