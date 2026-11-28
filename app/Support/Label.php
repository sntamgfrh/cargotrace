<?php

namespace App\Support;

/** Label antarmuka berbahasa Indonesia untuk status & kendala. */
class Label
{
    private const LEGACY = [
        'menunggu' => 'created', 'pending' => 'created', 'dipesan' => 'booked', 'diproses' => 'booked',
        'dijemput' => 'picked_up', 'dalam_perjalanan' => 'in_transit', 'dalam perjalanan' => 'in_transit',
        'dikirim' => 'in_transit', 'terkirim' => 'delivered', 'diterima' => 'delivered',
        'selesai' => 'delivered', 'completed' => 'delivered',
    ];

    public static function normalisasi(?string $status): string
    {
        $s = strtolower((string) $status);
        return self::LEGACY[$s] ?? ($s ?: 'created');
    }

    public static function status(?string $status): string
    {
        return [
            'created' => 'Dibuat', 'booked' => 'Dipesan', 'picked_up' => 'Diambil',
            'in_transit' => 'Dalam Perjalanan', 'delivered' => 'Terkirim',
            'dibatalkan' => 'Dibatalkan', 'cancelled' => 'Dibatalkan',
        ][self::normalisasi($status)] ?? ucfirst(str_replace('_', ' ', (string) $status));
    }

    public static function statusClass(?string $status): string
    {
        return match (self::normalisasi($status)) {
            'delivered' => 'ok',
            'in_transit', 'picked_up' => '',
            'dibatalkan', 'cancelled' => 'bad',
            default => 'warn',
        };
    }

    public static function jenisKendala(?string $j): string
    {
        return [
            'CUSTOMS_HOLD' => 'Tertahan di Bea Cukai', 'WEATHER_DELAY' => 'Keterlambatan Cuaca',
            'PORT_CONGESTION' => 'Kepadatan Pelabuhan', 'DAMAGED' => 'Barang Rusak',
            'MISROUTED' => 'Salah Rute', 'DOCUMENTATION_ISSUE' => 'Masalah Dokumen',
        ][$j] ?? (string) $j;
    }

    public static function tingkat(?string $s): string
    {
        return ['LOW' => 'Rendah', 'MEDIUM' => 'Sedang', 'HIGH' => 'Tinggi'][$s] ?? (string) $s;
    }

    public static function tingkatClass(?string $s): string
    {
        return ['LOW' => '', 'MEDIUM' => 'warn', 'HIGH' => 'bad'][$s] ?? '';
    }

    public static function statusKendala(?string $s): string
    {
        return ['OPEN' => 'Terbuka', 'INVESTIGATING' => 'Sedang Ditangani', 'RESOLVED' => 'Selesai'][$s] ?? (string) $s;
    }

    public static function statusKendalaClass(?string $s): string
    {
        return ['OPEN' => 'bad', 'INVESTIGATING' => 'warn', 'RESOLVED' => 'ok'][$s] ?? '';
    }

    /** Titik peta (asal, titik pelacakan, tujuan) untuk satu pengiriman. */
    public static function titikPeta($p): array
    {
        $pts = [];
        if ($p->lokasiAsal?->latitude !== null && $p->lokasiAsal?->longitude !== null) {
            $pts[] = ['label' => 'Asal: '.$p->lokasiAsal->nama_lokasi, 'lat' => (float) $p->lokasiAsal->latitude, 'lng' => (float) $p->lokasiAsal->longitude, 'tipe' => 'asal'];
        }
        foreach ($p->riwayat->sortBy('waktu_kejadian') as $e) {
            if ($e->latitude !== null && $e->longitude !== null) {
                $pts[] = ['label' => self::status($e->status).' - '.$e->lokasi.' ('.$e->waktu_kejadian?->format('d M Y H:i').')', 'lat' => (float) $e->latitude, 'lng' => (float) $e->longitude, 'tipe' => 'event'];
            }
        }
        if ($p->lokasiTujuan?->latitude !== null && $p->lokasiTujuan?->longitude !== null) {
            $pts[] = ['label' => 'Tujuan: '.$p->lokasiTujuan->nama_lokasi, 'lat' => (float) $p->lokasiTujuan->latitude, 'lng' => (float) $p->lokasiTujuan->longitude, 'tipe' => 'tujuan'];
        }
        return $pts;
    }
}
