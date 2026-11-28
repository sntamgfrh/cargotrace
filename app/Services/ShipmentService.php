<?php

namespace App\Services;

use App\Models\Pengiriman;
use App\Models\User;
use App\Notifications\ShipmentActivityNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

/** Aturan bisnis pembuatan shipment: status awal, threshold default, event pertama, audit, notifikasi. */
class ShipmentService
{
    public function __construct(
        private AuditLogger $audit,
        private InAppNotifier $notifier,
    ) {
    }

    /** Perbarui data operasional (ETA, ambang delay, catatan, carrier) dan catat audit. */
    public function update(Pengiriman $shipment, array $data, User $actor): Pengiriman
    {
        $shipment->update($data);
        $this->audit->record('shipment.updated', 'shipment', $shipment->id, ['fields' => array_keys($data), 'by' => $actor->id]);
        $this->notifier->notifyShipmentStakeholders(
            $shipment,
            'Pengiriman diperbarui',
            'Data shipment '.$shipment->nomor_resi.' telah diperbarui oleh '.$actor->name.'.',
            $actor,
            ['fields' => array_keys($data)]
        );

        return $shipment->fresh();
    }

    /** Archive a shipment and retain an audit record. */
    public function archive(Pengiriman $shipment, User $actor): void
    {
        $shipmentId = $shipment->id;
        $shipmentNumber = $shipment->nomor_resi;
        $shipment->delete();
        $this->audit->record('shipment.archived', 'shipment', $shipmentId, [
            'nomor_resi' => $shipmentNumber,
            'by' => $actor->id,
        ]);
        // Pengiriman sudah dihapus secara soft-delete; broadcast memakai ID dan tautan daftar.
        $this->notifier->sendToRole('administrator', 'Pengiriman diarsipkan',
            'Shipment '.$shipmentNumber.' telah diarsipkan oleh '.$actor->name.'.',
            route('pengiriman.index'), ['shipment_id' => $shipmentId, 'nomor_resi' => $shipmentNumber], $actor);
        $this->notifier->sendToRole('operator_logistik', 'Pengiriman diarsipkan',
            'Shipment '.$shipmentNumber.' telah diarsipkan oleh '.$actor->name.'.',
            route('operator.pengiriman.index'), ['shipment_id' => $shipmentId, 'nomor_resi' => $shipmentNumber], $actor);
    }

    /** Add an item to a shipment and retain an audit record. */
    public function addItem(Pengiriman $shipment, array $data, User $actor): \App\Models\ShipmentItem
    {
        $item = $shipment->items()->create($data);
        $this->audit->record('shipment_item.created', 'shipment', $shipment->id, [
            'item_id' => $item->id,
            'name' => $item->nama_barang,
            'by' => $actor->id,
        ]);
        $this->notifier->notifyShipmentStakeholders(
            $shipment,
            'Barang pengiriman ditambahkan',
            'Barang '.$item->nama_barang.' ditambahkan ke shipment '.$shipment->nomor_resi.'.',
            $actor,
            ['item_id' => $item->id]
        );

        return $item;
    }

    /**
     * @param string      $note      Keterangan event pertama (mis. dibuat via web / REST API).
     * @param callable|null $notifyUrl fn(Pengiriman): string. Bila diisi, seluruh operator menerima notifikasi in-app ke URL tsb.
     */
    public function create(array $data, User $actor, string $note, ?callable $notifyUrl = null): Pengiriman
    {
        $data['status'] = 'created';
        $data['delay_threshold_hours'] = $data['delay_threshold_hours'] ?? config('cargotrace.delay_threshold_hours', 12);

        $shipment = DB::transaction(function () use ($data, $actor, $note) {
            $shipment = Pengiriman::create($data);
            $shipment->riwayat()->create([
                'status' => 'created',
                'lokasi' => trim(($shipment->kota_asal ?? '').', '.($shipment->negara_asal ?? ''), ', '),
                'keterangan' => $note,
                'waktu_kejadian' => now(),
                'user_id' => $actor->id,
                'jenis_event' => 'status_update',
            ]);
            $this->audit->record('shipment.created', 'shipment', $shipment->id, ['nomor_resi' => $shipment->nomor_resi]);

            return $shipment;
        });

        $shipmentUrl = $notifyUrl !== null
            ? $notifyUrl($shipment)
            : route('pengiriman.show', $shipment);

        // Link untuk penerima Admin selalu mengarah ke halaman Admin,
        // bukan URL halaman Operator yang mungkin dipakai oleh aktor.
        $adminShipmentUrl = route('pengiriman.show', $shipment);

        $this->notifier->notifyShipmentStakeholders(
            $shipment,
            'Pengiriman baru dibuat',
            'Shipment '.$shipment->nomor_resi.' dibuat oleh '.$actor->name.' dan siap dipantau.',
            $actor
        );

        return $shipment;
    }
}
