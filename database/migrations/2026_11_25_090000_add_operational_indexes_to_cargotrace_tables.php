<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add indexes for the most common dashboard, customer and timeline queries.
     * The migration is additive and checks for existing indexes before creating them.
     */
    public function up(): void
    {
        if (Schema::hasTable('shipments')) {
            if (!Schema::hasIndex('shipments', 'shipments_status_created_at_index')) {
                Schema::table('shipments', function (Blueprint $table) {
                    $table->index(['status', 'created_at'], 'shipments_status_created_at_index');
                });
            }

            if (!Schema::hasIndex('shipments', 'shipments_customer_status_index')) {
                Schema::table('shipments', function (Blueprint $table) {
                    $table->index(['customer_id', 'status'], 'shipments_customer_status_index');
                });
            }
        }

        if (Schema::hasTable('riwayat_pengiriman') &&
            !Schema::hasIndex('riwayat_pengiriman', 'tracking_shipment_happened_at_index')) {
            Schema::table('riwayat_pengiriman', function (Blueprint $table) {
                $table->index(['pengiriman_id', 'waktu_kejadian'], 'tracking_shipment_happened_at_index');
            });
        }

        if (Schema::hasTable('shipment_exceptions') &&
            !Schema::hasIndex('shipment_exceptions', 'exceptions_shipment_detected_at_index')) {
            Schema::table('shipment_exceptions', function (Blueprint $table) {
                $table->index(['shipment_id', 'detected_at'], 'exceptions_shipment_detected_at_index');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('shipment_exceptions') &&
            Schema::hasIndex('shipment_exceptions', 'exceptions_shipment_detected_at_index')) {
            Schema::table('shipment_exceptions', function (Blueprint $table) {
                $table->dropIndex('exceptions_shipment_detected_at_index');
            });
        }

        if (Schema::hasTable('riwayat_pengiriman') &&
            Schema::hasIndex('riwayat_pengiriman', 'tracking_shipment_happened_at_index')) {
            Schema::table('riwayat_pengiriman', function (Blueprint $table) {
                $table->dropIndex('tracking_shipment_happened_at_index');
            });
        }

        if (Schema::hasTable('shipments')) {
            foreach ([
                'shipments_customer_status_index',
                'shipments_status_created_at_index',
            ] as $index) {
                if (Schema::hasIndex('shipments', $index)) {
                    Schema::table('shipments', function (Blueprint $table) use ($index) {
                        $table->dropIndex($index);
                    });
                }
            }
        }
    }
};
