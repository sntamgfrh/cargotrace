<?php

namespace App\Services;

use App\Models\Pengiriman;
use App\Models\User;
use App\Notifications\ShipmentActivityNotification;

/**
 * Pusat notifikasi in-app CargoTrace.
 * Satu aktivitas shipment dikirim ke Admin, Operator, dan Customer pemiliknya.
 */
class InAppNotifier
{
    public function send(
        User $user,
        string $title,
        string $message,
        ?string $url = null,
        array $meta = []
    ): void {
        $user->notify(new ShipmentActivityNotification($title, $message, $url, $meta));
    }

    public function sendToRole(
        string $role,
        string $title,
        string $message,
        ?string $url = null,
        array $meta = [],
        ?User $except = null
    ): void {
        User::query()
            ->where('peran', $role)
            ->when($except, fn ($query) => $query->where('id', '<>', $except->getKey()))
            ->each(fn (User $recipient) => $this->send($recipient, $title, $message, $url, $meta));
    }

    /**
     * Broadcast aktivitas ke seluruh pihak yang terkait dengan shipment.
     * Aktor tidak menerima notifikasi atas tindakannya sendiri.
     */
    public function notifyShipmentStakeholders(
        Pengiriman $shipment,
        string $title,
        string $message,
        ?User $actor = null,
        array $meta = []
    ): void {
        $shipmentId = $shipment->getKey();
        $meta = array_merge($meta, [
            'shipment_id' => $shipmentId,
            'nomor_resi' => $shipment->nomor_resi,
        ]);

        $this->sendToRole(
            'administrator',
            $title,
            $message,
            route('pengiriman.show', $shipmentId),
            $meta,
            $actor
        );

        $this->sendToRole(
            'operator_logistik',
            $title,
            $message,
            route('operator.pengiriman.show', $shipmentId),
            $meta,
            $actor
        );

        $customer = $shipment->customer;
        if ($customer && (!$actor || $customer->isNot($actor))) {
            $this->send(
                $customer,
                $title,
                $message,
                route('customer.pengiriman.show', $shipmentId),
                $meta
            );
        }
    }

    /** Backward-compatible helper used by existing controllers/tests. */
    public function sendToAdmins(
        string $title,
        string $message,
        ?string $url = null,
        array $meta = [],
        ?User $actor = null
    ): void {
        $this->sendToRole('administrator', $title, $message, $url, $meta, $actor);
    }
}
