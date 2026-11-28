<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\AuditLog;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Validasi filter tanggal.
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        // 2. Query utama shipment.
        $query = Pengiriman::query();

        // Gunakan nama tabel shipments secara eksplisit.
        // Ini mencegah konflik created_at ketika JOIN dilakukan.
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'shipments.created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'shipments.created_at',
                '<=',
                $request->tanggal_selesai
            );
        }

        // 3. Total seluruh shipment.
        $totalPengiriman = (clone $query)->count();

        // 4. Jumlah shipment berdasarkan status.
        $statusPengiriman = (clone $query)
            ->selectRaw(
                'shipments.status, COUNT(*) as jumlah'
            )
            ->groupBy('shipments.status')
            ->orderBy('shipments.status')
            ->get();

        // 5. Total pengiriman yang sudah diterima.
        $totalTerkirim = (clone $query)
            ->whereNotNull('shipments.waktu_diterima')
            ->count();

        // 6. Total pengiriman yang terlambat.
        $totalTerlambat = (clone $query)
            ->whereNull('shipments.waktu_diterima')
            ->where(function ($delay) {

                // ETA aktual melebihi estimasi awal.
                $delay->where(function ($eta) {
                    $eta->whereNotNull(
                        'shipments.estimated_arrival'
                    )
                        ->whereNotNull(
                            'shipments.perkiraan_tiba'
                        )
                        ->whereColumn(
                            'shipments.estimated_arrival',
                            '>',
                            'shipments.perkiraan_tiba'
                        );
                })

                // Estimasi pengiriman sudah terlewati.
                ->orWhere(function ($overdue) {
                    $overdue->whereNull(
                        'shipments.estimated_arrival'
                    )
                        ->whereNotNull(
                            'shipments.perkiraan_tiba'
                        )
                        ->where(
                            'shipments.perkiraan_tiba',
                            '<',
                            now()
                        );
                });
            })
            ->count();

        // 7. Persentase keterlambatan.
        $persentaseTerlambat = $totalPengiriman > 0
            ? round(
                ($totalTerlambat / $totalPengiriman) * 100,
                1
            )
            : 0;

        // 8. Total biaya pengiriman.
        $totalBiaya = (clone $query)
            ->sum('shipments.biaya_pengiriman');

        // 9. Laporan pengiriman berdasarkan perusahaan/carrier.
        // Kolom created_at sudah menggunakan shipments.created_at
        // melalui query utama.

        $pengirimanPerusahaan = (clone $query)
            ->leftJoin(
                'perusahaan_pengiriman',
                'shipments.perusahaan_pengiriman_id',
                '=',
                'perusahaan_pengiriman.id'
            )
            ->selectRaw("
                COALESCE(
                    perusahaan_pengiriman.nama_perusahaan,
                    'Belum ditentukan'
                ) AS nama_perusahaan,
                COUNT(shipments.id) AS jumlah
            ")
            ->groupBy(
                'perusahaan_pengiriman.nama_perusahaan'
            )
            ->orderByDesc('jumlah')
            ->get();

        // 10. Grafik pengiriman bulanan.
        // Mendukung MySQL dan SQLite.

        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            $ekspresiBulan = "strftime(
                '%Y-%m',
                shipments.created_at
            )";
        } else {
            $ekspresiBulan = "DATE_FORMAT(
                shipments.created_at,
                '%Y-%m'
            )";
        }

        $pengirimanBulanan = (clone $query)
            ->selectRaw(
                $ekspresiBulan . ' AS bulan, COUNT(*) AS jumlah'
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // 11. Total exception.
        $totalException = ShipmentException::count();

        // 12. Exception yang masih terbuka.
        $exceptionTerbuka = ShipmentException::whereIn(
            'status',
            ['OPEN', 'INVESTIGATING']
        )->count();

        // 13. Audit log.
        $auditLogs = AuditLog::with('user:id,name')
            ->latest()
            ->paginate(10);

        // 14. Kirim seluruh data ke halaman laporan Admin.
        return view(
            'admin.laporan.index',
            compact(
                'totalException',
                'exceptionTerbuka',
                'auditLogs',
                'totalPengiriman',
                'statusPengiriman',
                'totalTerkirim',
                'totalTerlambat',
                'persentaseTerlambat',
                'totalBiaya',
                'pengirimanPerusahaan',
                'pengirimanBulanan'
            )
        );
    }
}
