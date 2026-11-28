<?php

namespace App\Services;

use App\Models\Pengiriman;
use App\Models\RiwayatPengiriman;
use Illuminate\Validation\ValidationException;

class ShipmentLifecycleService
{
    private const TRANSITIONS = [
        'created' => ['booked'],
        'booked' => ['picked_up'],
        'picked_up' => ['in_transit'],
        'in_transit' => ['delivered'],
        'delivered' => [],
    ];

    public function addTrackingEvent(Pengiriman $shipment, array $data, int $userId): RiwayatPengiriman
    {
        $current = strtolower($shipment->status ?: 'created');
        $next = strtolower($data['status']);

        // Legacy values are normalized so existing shipment records remain usable.
        $legacy = [
            'menunggu' => 'created',
            'pending' => 'created',
            'dipesan' => 'booked',
            'dijemput' => 'picked_up',
            'dalam_perjalanan' => 'in_transit',
            'dalam perjalanan' => 'in_transit',
            'diproses' => 'booked',
            'completed' => 'delivered',
            'dikirim' => 'in_transit',
            'terkirim' => 'delivered',
            'diterima' => 'delivered',
            'selesai' => 'delivered',
        ];
        $current = $legacy[$current] ?? $current;
        $next = $legacy[$next] ?? $next;

        if (!array_key_exists($next, self::TRANSITIONS)) {
            throw ValidationException::withMessages(['status' => 'Status pengiriman tidak dikenal.']);
        }

        if ($current === $next) {
            throw ValidationException::withMessages([
                'status' => "Event status {$next} duplikat: status shipment saat ini tidak berubah.",
            ]);
        }

        if (!in_array($next, self::TRANSITIONS[$current] ?? [], true)) {
            throw ValidationException::withMessages([
                'status' => "Transisi status dari {$current} ke {$next} tidak diizinkan.",
            ]);
        }

        // Event bersifat historis: waktu kejadian tidak boleh lebih awal dari event terakhir.
        // Only status events take part in the chronological check; exception events do not.
        $latest = $shipment->riwayat()->where('jenis_event', 'status_update')->max('waktu_kejadian');
        if ($latest && \Illuminate\Support\Carbon::parse($data['waktu_kejadian'])->lt(\Illuminate\Support\Carbon::parse($latest))) {
            throw ValidationException::withMessages([
                'waktu_kejadian' => 'Waktu kejadian tidak boleh lebih awal dari event tracking terakhir ('.\Illuminate\Support\Carbon::parse($latest)->format('d M Y H:i').').',
            ]);
        }

        $event = $shipment->riwayat()->create([
            'status' => $next,
            'lokasi' => $data['lokasi'],
            'keterangan' => $data['keterangan'] ?? null,
            'waktu_kejadian' => $data['waktu_kejadian'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'jenis_event' => 'status_update',
            'user_id' => $userId,
        ]);

        $shipment->status = $next;
        if ($next === 'in_transit' && !$shipment->waktu_dikirim) {
            $shipment->waktu_dikirim = $data['waktu_kejadian'];
        }
        if ($next === 'delivered') {
            $shipment->waktu_diterima = $data['waktu_kejadian'];
        }
        $shipment->save();

        return $event;
    }
}
