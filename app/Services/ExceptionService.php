<?php

namespace App\Services;

use App\Models\Pengiriman;
use App\Models\RiwayatPengiriman;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Validation\ValidationException;

/** Enforces the exception lifecycle OPEN -> INVESTIGATING -> RESOLVED. */
class ExceptionService
{
    public const TYPES = ['CUSTOMS_HOLD', 'WEATHER_DELAY', 'PORT_CONGESTION', 'DAMAGED', 'MISROUTED', 'DOCUMENTATION_ISSUE'];
    public const SEVERITIES = ['LOW', 'MEDIUM', 'HIGH'];
    public const STATUSES = ['OPEN', 'INVESTIGATING', 'RESOLVED'];

    private const TRANSITIONS = [
        'OPEN' => ['INVESTIGATING'],
        'INVESTIGATING' => ['RESOLVED'],
        'RESOLVED' => [],
    ];

    public function __construct(
        private AuditLogger $audit,
        private InAppNotifier $notifier,
    ) {
    }

    public function create(Pengiriman $shipment, array $data, User $actor): ShipmentException
    {
        $data['created_by'] = $actor->id;
        $data['status'] = 'OPEN';
        $data['detected_at'] = $data['detected_at'] ?? now();
        $exception = $shipment->exceptions()->create($data);
        $this->recordTimelineEvent($shipment, $exception, $actor, 'Exception terdeteksi: '.$exception->jenis.' — '.$exception->deskripsi);

        $this->audit->record('exception.created', 'shipment_exception', $exception->id, [
            'shipment_id' => $shipment->id,
            'type' => $exception->jenis,
            'status' => $exception->status,
        ]);

        $this->notifier->notifyShipmentStakeholders(
            $shipment,
            'Exception baru terdeteksi',
            'Shipment '.$shipment->nomor_resi.' memiliki kendala '.$exception->jenis.' dengan severity '.$exception->severity.'.',
            $actor,
            ['exception_id' => $exception->id, 'type' => $exception->jenis, 'severity' => $exception->severity]
        );

        return $exception;
    }

    public function update(ShipmentException $exception, array $data, User $actor): ShipmentException
    {
        if (array_key_exists('status', $data)) {
            $current = strtoupper((string) $exception->status);
            $next = strtoupper((string) $data['status']);

            if (!in_array($next, self::TRANSITIONS[$current] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => "Transisi exception dari {$current} ke {$next} tidak diizinkan.",
                ]);
            }

            $data['status'] = $next;
            if ($next === 'RESOLVED') {
                $data['resolved_at'] = now();
                $data['resolved_by'] = $actor->id;
            }
        }

        $exception->update($data);
        $updated = $exception->fresh()->load('shipment');

        $this->audit->record('exception.updated', 'shipment_exception', $exception->id, [
            'status' => $updated->status,
            'by' => $actor->id,
        ]);

        $shipment = $updated->shipment;
        if ($shipment && array_key_exists('status', $data)) {
            $this->recordTimelineEvent(
                $shipment,
                $updated,
                $actor,
                $updated->status === 'RESOLVED' ? 'Exception diselesaikan.' : 'Exception sedang ditangani.'
            );
        }
        if ($shipment) {
            $this->notifier->notifyShipmentStakeholders(
                $shipment,
                'Status exception diperbarui',
                'Kendala pada shipment '.$shipment->nomor_resi.' berubah menjadi '.$updated->status.'.',
                $actor,
                ['exception_id' => $updated->id, 'status' => $updated->status]
            );
        }

        return $updated;
    }

    /**
     * Append an event of type "exception" to the shipment timeline (history is never overwritten).
     * Status events keep jenis_event = "status_update", so the two kinds can be told apart.
     */
    private function recordTimelineEvent(Pengiriman $shipment, ShipmentException $exception, User $actor, string $note): void
    {
        $lastStatusEvent = $shipment->riwayat()
            ->where('jenis_event', 'status_update')
            ->orderByDesc('waktu_kejadian')
            ->orderByDesc('id')
            ->first();

        $location = $lastStatusEvent?->lokasi
            ?: trim(($shipment->kota_asal ?? '').', '.($shipment->negara_asal ?? ''), ', ')
            ?: 'Lokasi belum dicatat';

        $shipment->riwayat()->create([
            'status' => $exception->status,
            'lokasi' => $location,
            'keterangan' => $note,
            'waktu_kejadian' => $exception->status === 'OPEN' ? ($exception->detected_at ?? now()) : now(),
            'jenis_event' => RiwayatPengiriman::TYPE_EXCEPTION,
            'user_id' => $actor->id,
        ]);
    }
}
