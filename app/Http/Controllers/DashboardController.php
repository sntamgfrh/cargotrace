<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\PerusahaanPengiriman;
use App\Services\EtaService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** Mark all notifications belonging to the authenticated administrator as read. */
    public function markNotificationsRead(Request $request)
    {
        $request->user()->unreadNotifications()->update([
            'read_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    public function index(Request $request, EtaService $etaService)
    {
        $user = $request->user();
        // This controller route is protected by auth + role:administrator middleware.
        $statusSelesai = ['selesai', 'terkirim', 'diterima', 'delivered'];
        $statusAktif = ['dalam_perjalanan', 'dikirim', 'in_transit', 'picked_up'];
        $statusMenunggu = ['menunggu', 'pending', 'booked', 'created'];

        // 1. Total shipment.
        $totalPengiriman = Pengiriman::count();

        // 2. Ringkasan status shipment.
        $menunggu = Pengiriman::whereIn('status', $statusMenunggu)->count();
        $dalamPerjalanan = Pengiriman::whereIn('status', $statusAktif)->count();
        $selesai = Pengiriman::whereIn('status', $statusSelesai)->count();

        // 3. Shipment terlambat: ETA telah lewat dan belum delivered/dibatalkan.
        $terlambat = Pengiriman::where(function ($query) {
                $query->where(function ($eta) {
                    $eta->whereNotNull('perkiraan_tiba')
                        ->whereNotNull('estimated_arrival')
                        ->whereColumn('estimated_arrival', '>', 'perkiraan_tiba');
                })->orWhere(function ($overdue) {
                    $overdue->whereNotNull('perkiraan_tiba')
                        ->whereNull('estimated_arrival')
                        ->where('perkiraan_tiba', '<', now());
                });
            })
            ->whereNotIn('status', array_merge($statusSelesai, ['dibatalkan', 'cancelled']))
            ->count();

        $delayRate = $totalPengiriman > 0
            ? round(($terlambat / $totalPengiriman) * 100, 1)
            : 0;

        // Evaluasi flag threshold dengan rule service yang sama dengan REST API.
        $thresholdExceededCount = Pengiriman::query()->get()->filter(
            fn ($shipment) => $etaService->evaluate($shipment)['threshold_exceeded']
        )->count();

        // 4. Carrier/perusahaan pengiriman.
        $totalArmada = PerusahaanPengiriman::count();
        $namaTabelCarrier = (new PerusahaanPengiriman())->getTable();

        $dataPerusahaan = DB::table($namaTabelCarrier)
            ->leftJoin('shipments', 'shipments.perusahaan_pengiriman_id', '=', $namaTabelCarrier . '.id')
            ->select(
                $namaTabelCarrier . '.id',
                $namaTabelCarrier . '.nama_perusahaan'
            )
            ->selectRaw('COUNT(shipments.id) as total')
            ->groupBy($namaTabelCarrier . '.id', $namaTabelCarrier . '.nama_perusahaan')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        // 5. Tingkat pengiriman tepat waktu.
        $pengirimanSelesai = Pengiriman::whereIn('status', $statusSelesai);
        $totalSelesai = (clone $pengirimanSelesai)->count();

        $tepatWaktu = (clone $pengirimanSelesai)
            ->whereNotNull('perkiraan_tiba')
            ->whereNotNull('waktu_diterima')
            ->whereColumn('waktu_diterima', '<=', 'perkiraan_tiba')
            ->count();

        $persentaseTepatWaktu = $totalSelesai > 0
            ? round(($tepatWaktu / $totalSelesai) * 100, 1)
            : 0;

        // 6. Data grafik status.
        $dataGrafik = [
            'menunggu' => $menunggu,
            'dalam_perjalanan' => $dalamPerjalanan,
            'selesai' => $selesai,
            'terlambat' => $terlambat,
        ];

        // 7. Aktivitas shipment pada 12 bulan tahun berjalan.
        // MySQL memakai MONTH(); SQLite (lingkungan pengujian) memakai strftime().
        $ekspresiBulan = DB::connection()->getDriverName() === 'sqlite'
            ? "CAST(strftime('%m', created_at) AS INTEGER)"
            : 'MONTH(created_at)';
        $aktivitasDatabase = Pengiriman::selectRaw("$ekspresiBulan as bulan, COUNT(*) as total")
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw($ekspresiBulan))
            ->pluck('total', 'bulan');

        $dataAktivitas = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $dataAktivitas[] = [
                'bulan' => str_pad((string) $bulan, 2, '0', STR_PAD_LEFT),
                'total' => (int) ($aktivitasDatabase[$bulan] ?? 0),
            ];
        }

        // 8. Exception. Tetap aman bila tabel belum dibuat.
        $totalException = 0;
        $exceptionTerbuka = 0;

        if (Schema::hasTable('shipment_exceptions')) {
            $totalException = DB::table('shipment_exceptions')->count();

            if (Schema::hasColumn('shipment_exceptions', 'status')) {
                $exceptionTerbuka = DB::table('shipment_exceptions')
                    ->whereIn(DB::raw('LOWER(status)'), ['open', 'investigating'])
                    ->count();
            }
        }

        $exceptionRate = $totalPengiriman > 0
            ? round(($totalException / $totalPengiriman) * 100, 1)
            : 0;

        // Daftar kendala terbaru untuk panel Dashboard administrator.
        $dashboardExceptions = collect();
        if (Schema::hasTable('shipment_exceptions')) {
            $dashboardExceptions = DB::table('shipment_exceptions')
                ->leftJoin('shipments', 'shipments.id', '=', 'shipment_exceptions.shipment_id')
                ->select('shipment_exceptions.jenis','shipment_exceptions.severity','shipment_exceptions.status','shipment_exceptions.deskripsi','shipment_exceptions.detected_at','shipments.nomor_resi')
                ->orderByRaw("CASE WHEN LOWER(shipment_exceptions.status) IN ('open','investigating') THEN 0 ELSE 1 END")
                ->orderByDesc('shipment_exceptions.detected_at')->limit(8)->get();
        }

        // 9. Lima shipment terbaru.
        $pengirimanTerbaru = Pengiriman::latest()->take(5)->get();

        // 10. Data peta global berasal dari koordinat lokasi dan tracking event di database.
        // Ini bukan GPS real-time; titik terakhir adalah tracking event terbaru yang tersimpan.
        $mapShipments = Pengiriman::with([
            'tahapanTransportasi.armada',
            'lokasiAsal',
            'lokasiTujuan',
            'riwayat' => fn ($query) => $query
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->orderByDesc('waktu_kejadian'),
        ])->latest()->limit(100)->get();

        $mapRoutes = $mapShipments->filter(fn ($shipment) =>
            $shipment->lokasiAsal?->latitude !== null &&
            $shipment->lokasiAsal?->longitude !== null &&
            $shipment->lokasiTujuan?->latitude !== null &&
            $shipment->lokasiTujuan?->longitude !== null
        )->map(fn ($shipment) => [
            'kode' => $shipment->nomor_resi,
            'status' => \App\Support\Label::status($shipment->status),
            'transportasi' => $shipment->tahapanTransportasi->last()?->armada?->jenis_transportasi,
            'jarak' => null,
            'estimasi' => $shipment->estimated_arrival?->format('d M Y H:i')
                ?? $shipment->perkiraan_tiba?->format('d M Y H:i')
                ?? 'Belum tersedia',
            'asal' => [
                'nama' => $shipment->lokasiAsal->nama_lokasi,
                'lat' => (float) $shipment->lokasiAsal->latitude,
                'lng' => (float) $shipment->lokasiAsal->longitude,
            ],
            'tujuan' => [
                'nama' => $shipment->lokasiTujuan->nama_lokasi,
                'lat' => (float) $shipment->lokasiTujuan->latitude,
                'lng' => (float) $shipment->lokasiTujuan->longitude,
            ],
        ])->values();

        $mapPositions = $mapShipments->flatMap(function ($shipment) {
            $latestEventId = $shipment->riwayat->first()?->id;

            return $shipment->riwayat->map(fn ($event) => [
                'resi' => $shipment->nomor_resi,
                'status' => \App\Support\Label::status($event->status ?: $shipment->status),
                'transportasi' => $shipment->tahapanTransportasi->last()?->armada?->jenis_transportasi,
                'lokasi' => $event->lokasi,
                'lat' => (float) $event->latitude,
                'lng' => (float) $event->longitude,
                'waktu' => $event->waktu_kejadian?->format('d M Y H:i') ?? '-',
                'current' => $event->id === $latestEventId,
            ]);
        })->values();

        // 11. Notifikasi in-app Laravel (database notifications), bila tabel tersedia.

        // Tidak membuat/mengubah tabel atau data notifikasi secara otomatis.
        $notifications = collect();
        $unreadNotifications = 0;

        if (
            Schema::hasTable('notifications') &&
            Schema::hasColumn('notifications', 'notifiable_id') &&
            Schema::hasColumn('notifications', 'notifiable_type') &&
            Schema::hasColumn('notifications', 'data')
        ) {
            $queryNotifikasi = DB::table('notifications')
                ->where('notifiable_id', $user->getKey())
                ->where('notifiable_type', get_class($user));

            if (Schema::hasColumn('notifications', 'read_at')) {
                $unreadNotifications = (clone $queryNotifikasi)->whereNull('read_at')->count();
            }

            $barisNotifikasi = (clone $queryNotifikasi)
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            $notifications = $barisNotifikasi->map(function ($item) {
                $data = json_decode($item->data, true) ?: [];

                return [
                    'id' => $item->id,
                    'title' => $data['title'] ?? $data['judul'] ?? 'Pembaruan CargoTrace',
                    'message' => $data['message'] ?? $data['pesan'] ?? $data['body'] ?? 'Ada pembaruan pada aktivitas pengiriman.',
                    'url' => $data['url'] ?? null,
                    'read' => !empty($item->read_at),
                    'time' => !empty($item->created_at)
                        ? \Illuminate\Support\Carbon::parse($item->created_at)->diffForHumans()
                        : 'Waktu tidak tersedia',
                ];
            });
        }

        return view('dashboard', compact(
            'totalPengiriman',
            'menunggu',
            'dalamPerjalanan',
            'selesai',
            'terlambat',
            'thresholdExceededCount',
            'totalArmada',
            'tepatWaktu',
            'totalSelesai',
            'persentaseTepatWaktu',
            'delayRate',
            'exceptionRate',
            'dataGrafik',
            'dataAktivitas',
            'dataPerusahaan',
            'totalException',
            'exceptionTerbuka',
            'dashboardExceptions',
            'pengirimanTerbaru',
            'notifications',
            'unreadNotifications',
            'mapRoutes',
            'mapPositions'
        ));
    }
}
