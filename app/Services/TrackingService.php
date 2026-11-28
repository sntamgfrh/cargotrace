<?php

namespace App\Services;

use App\Models\Pengiriman;
use App\Models\RiwayatPengiriman;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/** Menambah tracking event: validasi transisi, audit, dan notifikasi customer/admin. */
class TrackingService
{
    public function __construct(
        private ShipmentLifecycleService $lifecycle,
        private AuditLogger $audit,
        private InAppNotifier $notifier,
    ) {
    }

    public function addEvent(Pengiriman $shipment, array $data, User $actor): RiwayatPengiriman
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $event = $this->lifecycle->addTrackingEvent($shipment, $data, $actor->id);
            $this->audit->record('tracking.created', 'shipment', $shipment->id, [
                'event_id' => $event->id,
                'status' => $event->status,
            ]);

            $statusLabel = \App\Support\Label::status($event->status);
            $this->notifier->notifyShipmentStakeholders(
                $shipment,
                'Pembaruan tracking',
                'Status pengiriman '.$shipment->nomor_resi.' diperbarui menjadi '.$statusLabel.' oleh '.$actor->name.'.',
                $actor,
                ['event_id' => $event->id, 'status' => $event->status]
            );

            return $event;
        });
    }
}
