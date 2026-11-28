<?php

namespace App\Services;

use App\Models\Pengiriman;

class EtaService
{
    public function evaluate(Pengiriman $shipment): array
    {
        $expected = $shipment->perkiraan_tiba;
        $eta = $shipment->estimated_arrival;
        $hours = 0.0;
        $delayed = false;
        $delayReason = 'Tidak ada keterlambatan yang terdeteksi dari nilai ETA saat ini.';

        if ($expected && $eta && $eta->greaterThan($expected)) {
            $hours = round($expected->diffInMinutes($eta) / 60, 2);
            $delayed = true;
            $delayReason = sprintf(
                'ETA terbaru (%s) melewati target tiba (%s) sebesar %s jam.',
                $eta->format('Y-m-d H:i'),
                $expected->format('Y-m-d H:i'),
                number_format($hours, 2, '.', '')
            );
        } elseif ($expected && !$eta && now()->greaterThan($expected) &&
            !in_array(strtolower((string) $shipment->status), ['delivered', 'terkirim', 'selesai'], true)) {
            $hours = round($expected->diffInMinutes(now()) / 60, 2);
            $delayed = true;
            $delayReason = sprintf(
                'ETA terbaru belum tersedia; target tiba (%s) telah terlewati selama %s jam.',
                $expected->format('Y-m-d H:i'),
                number_format($hours, 2, '.', '')
            );
        }

        $lowMax = (float) config('cargotrace.severity_thresholds.low_max_hours', 6);
        $mediumMax = max($lowMax, (float) config('cargotrace.severity_thresholds.medium_max_hours', 24));
        $severity = $hours <= $lowMax ? 'LOW' : ($hours <= $mediumMax ? 'MEDIUM' : 'HIGH');
        $threshold = (int) ($shipment->delay_threshold_hours ?: config('cargotrace.delay_threshold_hours', 12));

        return [
            'is_delayed' => $delayed,
            'expected_arrival' => $expected?->toISOString(),
            'estimated_arrival' => $eta?->toISOString(),
            'delay_hours' => $hours,
            'delay_reason' => $delayReason,
            'severity' => $delayed ? $severity : null,
            'severity_thresholds' => [
                'low_max_hours' => $lowMax,
                'medium_max_hours' => $mediumMax,
            ],
            'delay_threshold_hours' => $threshold,
            'threshold_exceeded' => $delayed && $hours >= $threshold,
        ];
    }
}
