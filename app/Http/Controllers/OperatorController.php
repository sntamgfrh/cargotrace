<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\Pengiriman;
use App\Models\PerusahaanPengiriman;
use App\Models\RutePengiriman;
use App\Models\ShipmentException;
use App\Models\User;
use App\Services\EtaService;
use App\Support\Label;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/** Halaman khusus Logistics Operator (terpisah dari Administrator). */
class OperatorController extends Controller
{
    private const SELESAI = [
        'delivered',
        'terkirim',
        'selesai',
        'diterima',
        'dibatalkan',
        'cancelled'
    ];

    /**
     * Memastikan lokasi memiliki koordinat yang valid.
     */
    private function koordinatLengkap($lokasi): bool
    {
        if (!$lokasi) {
            return false;
        }

        $latitude = $lokasi->latitude;
        $longitude = $lokasi->longitude;

        if (
            !is_numeric($latitude) ||
            !is_numeric($longitude)
        ) {
            return false;
        }

        return abs((float) $latitude) <= 90
            && abs((float) $longitude) <= 180;
    }

    /**
     * Menghitung jarak antara dua lokasi menggunakan
     * rumus Haversine.
     *
     * Hasil berupa kilometer dengan dua angka desimal.
     */
    private function hitungJarakKm($asal, $tujuan): ?float
    {
        if (
            !$this->koordinatLengkap($asal) ||
            !$this->koordinatLengkap($tujuan)
        ) {
            return null;
        }

        // Koordinat lokasi asal.
        $lat1 = deg2rad((float) $asal->latitude);
        $lon1 = deg2rad((float) $asal->longitude);

        // Koordinat lokasi tujuan.
        $lat2 = deg2rad((float) $tujuan->latitude);
        $lon2 = deg2rad((float) $tujuan->longitude);

        $deltaLat = $lat2 - $lat1;
        $deltaLon = $lon2 - $lon1;

        $a = sin($deltaLat / 2) ** 2
            + cos($lat1) * cos($lat2)
            * sin($deltaLon / 2) ** 2;

        // Menjaga nilai Haversine tetap valid.
        $a = min(1.0, max(0.0, $a));

        // Radius rata-rata bumi dalam kilometer.
        $radiusBumi = 6371.0088;

        $jarak = 2 * $radiusBumi * asin(sqrt($a));

        return round($jarak, 2);
    }

    public function dashboard()
    {
        $aktif = Pengiriman::whereNotIn(
            'status',
            self::SELESAI
        );

        $stat = [
            'total' => Pengiriman::count(),
            'aktif' => (clone $aktif)->count(),

            'transit' => Pengiriman::whereIn(
                'status',
                [
                    'in_transit',
                    'dalam_perjalanan',
                    'dikirim'
                ]
            )->count(),

            'kendala' => ShipmentException::where(
                'status',
                '!=',
                'RESOLVED'
            )->count(),
        ];

        $eta = app(EtaService::class);

        $terlambat = (clone $aktif)
            ->get()
            ->filter(
                fn ($p) =>
                    $eta->evaluate($p)['is_delayed']
            )
            ->count();

        $terbaru = Pengiriman::with([
            'customer',
            'lokasiAsal',
            'lokasiTujuan'
        ])
            ->latest()
            ->take(6)
            ->get();

        // Data peta dashboard operator: rute shipment dan riwayat posisi tersimpan.
        $mapShipments = Pengiriman::with([
            'lokasiAsal', 'lokasiTujuan', 'tahapanTransportasi.armada',
            'riwayat' => fn ($q) => $q->whereNotNull('latitude')->whereNotNull('longitude')->orderByDesc('waktu_kejadian'),
        ])->latest()->limit(100)->get();

        $mapRoutes = $mapShipments->filter(fn ($p) =>
            $this->koordinatLengkap($p->lokasiAsal) && $this->koordinatLengkap($p->lokasiTujuan)
        )->map(fn ($p) => [
            'kode' => $p->nomor_resi,
            'status' => Label::status($p->status),
            'transportasi' => $p->tahapanTransportasi->last()?->armada?->jenis_transportasi,
            'jarak' => $this->hitungJarakKm($p->lokasiAsal, $p->lokasiTujuan),
            'estimasi' => $p->estimated_arrival?->format('d M Y H:i') ?? $p->perkiraan_tiba?->format('d M Y H:i') ?? 'Belum tersedia',
            'asal' => ['nama' => $p->lokasiAsal->nama_lokasi, 'lat' => (float) $p->lokasiAsal->latitude, 'lng' => (float) $p->lokasiAsal->longitude],
            'tujuan' => ['nama' => $p->lokasiTujuan->nama_lokasi, 'lat' => (float) $p->lokasiTujuan->latitude, 'lng' => (float) $p->lokasiTujuan->longitude],
        ])->values();

        $mapPositions = $mapShipments->flatMap(function ($p) {
            $latestId = $p->riwayat->first()?->id;
            $transport = $p->tahapanTransportasi->last()?->armada?->jenis_transportasi;
            return $p->riwayat->map(fn ($event) => [
                'resi' => $p->nomor_resi,
                'status' => Label::status($event->status ?: $p->status),
                'transportasi' => $transport,
                'lokasi' => $event->lokasi,
                'lat' => (float) $event->latitude,
                'lng' => (float) $event->longitude,
                'waktu' => $event->waktu_kejadian?->format('d M Y H:i') ?? '-',
                'current' => $event->id === $latestId,
            ]);
        })->values();

        $kendala = ShipmentException::with('shipment')
            ->where('status', '!=', 'RESOLVED')
            ->latest('detected_at')
            ->take(5)
            ->get();

        $operator = auth()->user();

        $notifications = $operator->notifications()
            ->latest()
            ->take(6)
            ->get();

        $unreadNotifications = $operator
            ->unreadNotifications()
            ->count();

        // Integrasi cuaca Open-Meteo.
        $cuaca = null;

        $weatherShipment = Pengiriman::with([
            'riwayat' => fn ($q) => $q
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->latest('waktu_kejadian'),

            'lokasiAsal'
        ])
            ->latest()
            ->first();

        $weatherEvent = $weatherShipment?->riwayat?->first();

        $weatherLat = $weatherEvent?->latitude
            ?? $weatherShipment?->lokasiAsal?->latitude
            ?? -6.2088;

        $weatherLng = $weatherEvent?->longitude
            ?? $weatherShipment?->lokasiAsal?->longitude
            ?? 106.8456;

        $weatherPlace = $weatherEvent?->lokasi
            ?? $weatherShipment?->kota_asal
            ?? 'Jakarta';

        try {
            $weatherCacheKey = 'cargotrace_operator_weather_'
                . md5(
                    (string) $weatherLat
                    . '|'
                    . (string) $weatherLng
                );

            $cuaca = Cache::remember(
                $weatherCacheKey,
                now()->addMinutes(10),
                function () use ($weatherLat, $weatherLng) {

                    $weatherResponse = Http::connectTimeout(3)
                        ->timeout(5)
                        ->get(
                            'https://api.open-meteo.com/v1/forecast',
                            [
                                'latitude' => $weatherLat,
                                'longitude' => $weatherLng,
                                'current' => 'temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m',
                                'timezone' => 'auto'
                            ]
                        );

                    return $weatherResponse->successful()
                        ? $weatherResponse->json()
                        : null;
                }
            );

            if (is_array($cuaca)) {
                $cuaca['place'] = $weatherPlace;
            }

        } catch (\Throwable $e) {

            Log::info(
                'Cuaca dashboard operator tidak tersedia.',
                ['message' => $e->getMessage()]
            );

            $cuaca = null;
        }

        return view(
            'operator.dashboard',
            compact(
                'stat',
                'terlambat',
                'terbaru',
                'kendala',
                'notifications',
                'unreadNotifications',
                'cuaca',
                'mapRoutes',
                'mapPositions'
            )
        );
    }

    public function markNotificationsRead()
    {
        auth()->user()
            ->unreadNotifications
            ->each(
                fn ($notification) => $notification->markAsRead()
            );

        return back()->with(
            'success',
            'Notifikasi sudah ditandai dibaca.'
        );
    }

    public function pengirimanIndex(Request $request)
    {
        $q = Pengiriman::with([
            'customer',
            'perusahaanPengiriman',
            'tahapanTransportasi.armada',
        ]);

        if ($request->filled('search')) {
            $s = $request->search;

            $q->where(function ($w) use ($s) {

                $w->where(
                    'nomor_resi',
                    'like',
                    "%$s%"
                )
                    ->orWhere(
                        'nama_pengirim',
                        'like',
                        "%$s%"
                    )
                    ->orWhere(
                        'nama_penerima',
                        'like',
                        "%$s%"
                    )
                    ->orWhere(
                        'kota_asal',
                        'like',
                        "%$s%"
                    )
                    ->orWhere(
                        'kota_tujuan',
                        'like',
                        "%$s%"
                    )
                    ->orWhere(
                        'negara_asal',
                        'like',
                        "%$s%"
                    )
                    ->orWhere(
                        'negara_tujuan',
                        'like',
                        "%$s%"
                    );
            });
        }

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        $pengiriman = $q
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'operator.pengiriman.index',
            compact('pengiriman')
        );
    }

    public function pengirimanCreate()
    {
        return view(
            'operator.pengiriman.create',
            [
                'customers' => User::where(
                    'peran',
                    'pelanggan'
                )
                    ->orderBy('name')
                    ->get(),

                'perusahaan' => PerusahaanPengiriman::where(
                    'status',
                    'aktif'
                )
                    ->orderBy('nama_perusahaan')
                    ->get(),

                'lokasis' => Lokasi::orderBy(
                    'nama_lokasi'
                )->get(),
            ]
        );
    }

    public function pengirimanShow(Pengiriman $pengiriman)
    {
        $pengiriman->load([
            'customer',
            'perusahaanPengiriman',
            'lokasiAsal',
            'lokasiTujuan',
            'tahapanTransportasi.armada',

            'riwayat' => fn ($q) =>
                $q->orderByDesc('waktu_kejadian'),

            'exceptions' => fn ($q) =>
                $q->latest('detected_at')
        ]);

        $eta = app(EtaService::class)->evaluate(
            $pengiriman
        );

        $mapPoints = Label::titikPeta($pengiriman);

        return view(
            'operator.pengiriman.show',
            compact(
                'pengiriman',
                'eta',
                'mapPoints'
            )
        );
    }

    public function pelacakan(Request $request)
    {
        $pengiriman = null;

        if ($request->filled('resi')) {

            $pengiriman = Pengiriman::with([
                'lokasiAsal',
                'lokasiTujuan',

                'riwayat' => fn ($q) =>
                    $q->orderBy('waktu_kejadian'),

                'exceptions' => fn ($q) =>
                    $q->orderBy('detected_at')
            ])
                ->where(
                    'nomor_resi',
                    trim($request->resi)
                )
                ->first();
        }

        $eta = $pengiriman
            ? app(EtaService::class)->evaluate($pengiriman)
            : null;

        $mapPoints = $pengiriman
            ? Label::titikPeta($pengiriman)
            : [];

        return view(
            'operator.pelacakan',
            compact(
                'pengiriman',
                'eta',
                'mapPoints'
            )
        );
    }

    public function kendalaIndex(Request $request)
    {
        $q = ShipmentException::with('shipment')
            ->latest('detected_at');

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        $kendala = $q
            ->paginate(10)
            ->withQueryString();

        return view(
            'operator.kendala',
            compact('kendala')
        );
    }

    /**
     * Peta dan rute pengiriman Operator.
     *
     * Jarak dihitung otomatis menggunakan koordinat
     * lokasi asal dan tujuan.
     */
    public function peta()
    {
        // 1. Rute yang sudah tersimpan di tabel rute_pengiriman.
        $ruteTersimpan = RutePengiriman::with([
            'lokasiAsal',
            'lokasiTujuan'
        ])
            ->get()
            ->filter(
                fn ($r) =>
                    $this->koordinatLengkap($r->lokasiAsal)
                    && $this->koordinatLengkap($r->lokasiTujuan)
            )
            ->map(function ($r) {

                // Gunakan jarak database jika sudah tersedia.
                // Jika kosong atau nol, hitung dari koordinat.
                $jarakDatabase = $r->jarak_km;

                $jarak = is_numeric($jarakDatabase)
                    && (float) $jarakDatabase > 0
                        ? round((float) $jarakDatabase, 2)
                        : $this->hitungJarakKm(
                            $r->lokasiAsal,
                            $r->lokasiTujuan
                        );

                return [
                    'kode' => $r->kode_rute,

                    'jarak' => $jarak,

                    'estimasi' => $r->estimasi_waktu,

                    'asal' => [
                        'nama' => $r->lokasiAsal->nama_lokasi,
                        'lat' => (float) $r->lokasiAsal->latitude,
                        'lng' => (float) $r->lokasiAsal->longitude,
                    ],

                    'tujuan' => [
                        'nama' => $r->lokasiTujuan->nama_lokasi,
                        'lat' => (float) $r->lokasiTujuan->latitude,
                        'lng' => (float) $r->lokasiTujuan->longitude,
                    ],
                ];
            })
            ->values();

        // 2. Rute berdasarkan shipment.
        $ruteShipment = Pengiriman::with([
            'lokasiAsal',
            'lokasiTujuan',
            'tahapanTransportasi.armada',
        ])
            ->get()
            ->filter(
                fn ($p) =>
                    $this->koordinatLengkap($p->lokasiAsal)
                    && $this->koordinatLengkap($p->lokasiTujuan)
            )
            ->map(function ($p) {

                return [
                    'kode' => $p->nomor_resi,

                    // PERBAIKAN:
                    // Tidak lagi mengirim nilai null.
                    // Jarak dihitung dari koordinat.
                    'jarak' => $this->hitungJarakKm(
                        $p->lokasiAsal,
                        $p->lokasiTujuan
                    ),

                    'estimasi' =>
                        $p->estimated_arrival?->format('d M Y H:i')
                        ?? $p->perkiraan_tiba?->format('d M Y H:i')
                        ?? 'Belum tersedia',

                    'status' => Label::status($p->status),
                    // Jenis armada dikirim agar ikon kapal/pesawat/truk tampil seperti dashboard admin.
                    'transportasi' => $p->tahapanTransportasi->last()?->armada?->jenis_transportasi,

                    'asal' => [
                        'nama' => $p->lokasiAsal->nama_lokasi,
                        'lat' => (float) $p->lokasiAsal->latitude,
                        'lng' => (float) $p->lokasiAsal->longitude,
                    ],

                    'tujuan' => [
                        'nama' => $p->lokasiTujuan->nama_lokasi,
                        'lat' => (float) $p->lokasiTujuan->latitude,
                        'lng' => (float) $p->lokasiTujuan->longitude,
                    ],
                ];
            })
            ->values();

        // 3. Menggabungkan kedua sumber rute.
        // Hindari menampilkan kode rute yang sama dua kali.
        $ruteShipmentByKode = $ruteShipment->keyBy('kode');

        // Rute tersimpan tetap dipakai, tetapi moda transportasi dilengkapi
        // dari tahapan armada shipment yang memiliki kode/resi sama.
        $ruteTersimpan = $ruteTersimpan->map(function ($route) use ($ruteShipmentByKode) {
            $shipmentRoute = $ruteShipmentByKode->get($route['kode']);
            if (empty($route['transportasi']) && $shipmentRoute) {
                $route['transportasi'] = $shipmentRoute['transportasi'] ?? null;
                $route['status'] = $shipmentRoute['status'] ?? ($route['status'] ?? null);
            }
            return $route;
        });

        $kodeTersimpan = $ruteTersimpan->pluck('kode')->all();

        $rute = $ruteTersimpan
            ->concat($ruteShipment->reject(
                fn ($route) => in_array($route['kode'], $kodeTersimpan, true)
            ))
            ->values();

        // 4. Posisi tracking shipment aktif.
        $posisi = Pengiriman::with([
            'tahapanTransportasi.armada',
            'riwayat' => fn ($q) => $q
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->orderByDesc('waktu_kejadian')
        ])
            ->whereNotIn('status', self::SELESAI)
            ->get()
            ->flatMap(function ($p) {

                $latestEventId = $p->riwayat
                    ->first()?->id;
                $jenisTransportasi = $p->tahapanTransportasi->last()?->armada?->jenis_transportasi;

                return $p->riwayat->map(
                    fn ($e) => [
                        'resi' => $p->nomor_resi,

                        'status' => Label::status(
                            $e->status ?: $p->status
                        ),

                        'lokasi' => $e->lokasi,

                        'lat' => (float) $e->latitude,

                        'lng' => (float) $e->longitude,

                        'waktu' => $e->waktu_kejadian
                            ?->format('d M Y H:i'),

                        'transportasi' => $jenisTransportasi,
                        'current' => $e->id === $latestEventId,
                    ]
                );
            })
            ->values();

        return view(
            'operator.peta',
            compact(
                'rute',
                'posisi'
            )
        );
    }
}
