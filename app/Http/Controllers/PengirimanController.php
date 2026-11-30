<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\User;
use App\Models\Lokasi;
use App\Services\ShipmentService;
use App\Models\PerusahaanPengiriman;
use Illuminate\Http\Request;
use App\Models\ShipmentException;
use App\Services\EtaService;

class PengirimanController extends Controller
{
    // Menampilkan seluruh data dalam halaman Manajemen Pengiriman
    public function index(Request $request)
    {
        $query = Pengiriman::with([
            'customer',
            'perusahaanPengiriman',
            'lokasiAsal',
            'lokasiTujuan',
            'riwayat' => function ($q) {
                $q->orderByDesc('waktu_kejadian');
            },
            'tahapanTransportasi.armada',
        ]);

        // Pencarian pengiriman
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_resi', 'like', "%{$search}%")
                    ->orWhere('nama_pengirim', 'like', "%{$search}%")
                    ->orWhere('nama_penerima', 'like', "%{$search}%")
                    ->orWhere('kota_asal', 'like', "%{$search}%")
                    ->orWhere('kota_tujuan', 'like', "%{$search}%")
                    ->orWhere('negara_asal', 'like', "%{$search}%")
                    ->orWhere('negara_tujuan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        // Filter dari kartu statistik dashboard
        $filter = $request->input('filter');

        if ($filter === 'in_transit') {
            $query->whereIn('status', [
                'dalam_perjalanan', 'dikirim', 'in_transit', 'picked_up'
            ]);
        }

        if ($filter === 'delivered') {
            $query->whereIn('status', [
                'selesai', 'terkirim', 'diterima', 'delivered'
            ]);
        }

        if ($filter === 'pending') {
            $query->whereIn('status', [
                'menunggu', 'pending', 'booked', 'created'
            ]);
        }

        if ($filter === 'delayed') {
            $query->where(function ($delay) {
                $delay->where(function ($eta) {
                    $eta->whereNotNull('estimated_arrival')
                        ->whereNotNull('perkiraan_tiba')
                        ->whereColumn('estimated_arrival', '>', 'perkiraan_tiba');
                })->orWhere(function ($overdue) {
                    $overdue->whereNull('estimated_arrival')
                        ->whereNotNull('perkiraan_tiba')
                        ->where('perkiraan_tiba', '<', now());
                });
            })->whereNotIn('status', [
                'delivered', 'terkirim', 'selesai', 'diterima',
                'dibatalkan', 'cancelled'
            ]);
        }

        if ($filter === 'on_time') {
            $query->whereIn('status', [
                'selesai', 'terkirim', 'diterima', 'delivered'
            ])
            ->whereNotNull('perkiraan_tiba')
            ->whereNotNull('waktu_diterima')
            ->whereColumn('waktu_diterima', '<=', 'perkiraan_tiba');
        }

        if ($filter === 'open_exceptions') {
            if (\Illuminate\Support\Facades\Schema::hasTable('shipment_exceptions')) {
                $query->whereIn('id', function ($subquery) {
                    $subquery->select('shipment_id')
                        ->from('shipment_exceptions')
                        ->whereIn('status', [
                            'OPEN', 'INVESTIGATING', 'open', 'investigating'
                        ]);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($filter === 'threshold_exceeded') {
            $etaService = app(EtaService::class);

            $shipmentIds = Pengiriman::query()
                ->get()
                ->filter(function ($shipment) use ($etaService) {
                    return $etaService->evaluate($shipment)['threshold_exceeded'];
                })
                ->pluck('id');

            $query->whereIn('id', $shipmentIds);
        }

        if ($request->filled('carrier')) {
            $query->where('perusahaan_pengiriman_id', $request->carrier);
        }

        if ($request->filled('origin')) {
            $query->where(fn ($q) =>
                $q->where('kota_asal', 'like', '%' . $request->origin . '%')
                    ->orWhere('negara_asal', 'like', '%' . $request->origin . '%')
            );
        }

        if ($request->filled('destination')) {
            $query->where(fn ($q) =>
                $q->where('kota_tujuan', 'like', '%' . $request->destination . '%')
                    ->orWhere('negara_tujuan', 'like', '%' . $request->destination . '%')
            );
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->boolean('delayed')) {
            $query->where(function ($delay) {
                $delay->where(function ($eta) {
                    $eta->whereNotNull('estimated_arrival')
                        ->whereNotNull('perkiraan_tiba')
                        ->whereColumn('estimated_arrival', '>', 'perkiraan_tiba');
                })->orWhere(function ($overdue) {
                    $overdue->whereNull('estimated_arrival')
                        ->whereNotNull('perkiraan_tiba')
                        ->where('perkiraan_tiba', '<', now());
                });
            })
            ->whereNotIn('status', [
                'delivered',
                'terkirim',
                'selesai',
                'dibatalkan'
            ]);
        }

        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');

        if (!in_array($sort, [
            'created_at',
            'perkiraan_tiba',
            'nomor_resi',
            'status'
        ], true)) {
            $sort = 'created_at';
        }

        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $pengiriman = $query
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        $perusahaan = PerusahaanPengiriman::orderBy('nama_perusahaan')->get();

        return view('pengiriman.index', compact('pengiriman', 'perusahaan'));
    }

    // Form tambah pengiriman
    public function create()
    {
        $customers = User::where('peran', 'pelanggan')
            ->orderBy('name')
            ->get();

        $perusahaan = PerusahaanPengiriman::where('status', 'aktif')
            ->orderBy('nama_perusahaan')
            ->get();

        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('pengiriman.create', compact(
            'customers',
            'perusahaan',
            'lokasis'
        ));
    }

    // Menyimpan pengiriman baru
    public function store(Request $request, ShipmentService $shipments)
    {
        $data = $request->validate([
            'nomor_resi' => 'required|unique:shipments,nomor_resi',
            'customer_id' => 'required|exists:users,id',
            'perusahaan_pengiriman_id' => 'nullable|exists:perusahaan_pengiriman,id',
            'lokasi_asal_id' => 'nullable|exists:lokasi,id',
            'lokasi_tujuan_id' => 'nullable|exists:lokasi,id',

            'jenis_barang' => 'nullable|string|max:255',
            'volume' => 'nullable|numeric|min:0',
            'perkiraan_tiba' => 'nullable|date',
            'estimated_arrival' => 'nullable|date',
            'delay_threshold_hours' => 'nullable|integer|min:1|max:240',

            'nama_pengirim' => 'required|string|max:255',
            'telepon_pengirim' => 'required|string|max:20',
            'alamat_pengirim' => 'required|string',

            'nama_penerima' => 'required|string|max:255',
            'telepon_penerima' => 'required|string|max:20',
            'alamat_penerima' => 'required|string',

            'kota_asal' => 'required|string|max:255',
            'negara_asal' => 'required|string|max:255',
            'kota_tujuan' => 'required|string|max:255',
            'negara_tujuan' => 'required|string|max:255',

            // Data koordinat dari hasil pencarian Geoapify
            'geo_tujuan_latitude' => 'nullable|numeric|between:-90,90',
            'geo_tujuan_longitude' => 'nullable|numeric|between:-180,180',
            'geo_tujuan_nama' => 'nullable|string|max:255',
            'geo_tujuan_alamat' => 'nullable|string|max:2000',

            'deskripsi_paket' => 'required|string',
            'berat' => 'required|numeric|min:0.01',
            'jenis_layanan' => 'required|string|max:100',
            'biaya_pengiriman' => 'required|numeric|min:0',
        ]);

        /*
         * Jika pengguna memilih lokasi dari hasil Geoapify,
         * simpan lokasi beserta koordinatnya ke tabel lokasi.
         */
        if (
            $request->filled('geo_tujuan_latitude')
            && $request->filled('geo_tujuan_longitude')
        ) {
            $lokasiTujuan = Lokasi::create([
                'nama_lokasi' => $data['geo_tujuan_nama']
                    ?: $data['kota_tujuan'],

                'jenis_lokasi' => 'Tujuan Pengiriman',

                'kota' => $data['kota_tujuan'],
                'negara' => $data['negara_tujuan'],

                'alamat' => $data['geo_tujuan_alamat']
                    ?: $data['alamat_penerima'],

                'latitude' => $data['geo_tujuan_latitude'],
                'longitude' => $data['geo_tujuan_longitude'],
            ]);

            // Hubungkan lokasi baru dengan data pengiriman
            $data['lokasi_tujuan_id'] = $lokasiTujuan->id;
        }

        // Jangan ikut menyimpan field koordinat sementara ke tabel shipments
        unset(
            $data['geo_tujuan_latitude'],
            $data['geo_tujuan_longitude'],
            $data['geo_tujuan_nama'],
            $data['geo_tujuan_alamat']
        );

        $rute = $request->user()->peran === 'operator_logistik'
            ? 'operator.pengiriman.show'
            : 'pengiriman.show';

        // URL notifikasi untuk operator ditentukan setelah shipment punya ID.
        $shipment = $shipments->create(
            $data,
            $request->user(),
            'Shipment dibuat dan tercatat di CargoTrace.',
            fn ($s) => route($rute, $s)
        );

        return redirect()
            ->route($rute, $shipment)
            ->with('success', 'Pengiriman berhasil ditambahkan.');
    }

    // Detail pengiriman
    public function show(Pengiriman $pengiriman)
    {
        $pengiriman->load([
            'customer',
            'perusahaanPengiriman',
            'lokasiAsal',
            'lokasiTujuan',
            'riwayat' => function ($query) {
                $query->orderByDesc('waktu_kejadian');
            },
            'tahapanTransportasi.armada',
            'exceptions' => function ($q) {
                $q->latest('detected_at');
            },
        ]);

        $mapPoints = collect();

        if (
            $pengiriman->lokasiAsal?->latitude !== null
            && $pengiriman->lokasiAsal?->longitude !== null
        ) {
            $mapPoints->push([
                'label' => 'Asal: ' . $pengiriman->lokasiAsal->nama_lokasi,
                'lat' => (float) $pengiriman->lokasiAsal->latitude,
                'lng' => (float) $pengiriman->lokasiAsal->longitude,
            ]);
        }

        foreach ($pengiriman->riwayat->sortBy('waktu_kejadian') as $event) {
            if ($event->latitude !== null && $event->longitude !== null) {
                $mapPoints->push([
                    'label' => $event->status . ' - ' . $event->lokasi,
                    'lat' => (float) $event->latitude,
                    'lng' => (float) $event->longitude,
                ]);
            }
        }

        if (
            $pengiriman->lokasiTujuan?->latitude !== null
            && $pengiriman->lokasiTujuan?->longitude !== null
        ) {
            $mapPoints->push([
                'label' => 'Tujuan: ' . $pengiriman->lokasiTujuan->nama_lokasi,
                'lat' => (float) $pengiriman->lokasiTujuan->latitude,
                'lng' => (float) $pengiriman->lokasiTujuan->longitude,
            ]);
        }

        return view('pengiriman.show', compact(
            'pengiriman',
            'mapPoints'
        ));
    }

    // Menghapus pengiriman secara sementara (Soft Delete)
    public function destroy(Pengiriman $pengiriman)
    {
        $nomorResi = $pengiriman->nomor_resi;

        $pengiriman->delete();

        return redirect()
            ->route('pengiriman.index')
            ->with('success', "Pengiriman {$nomorResi} berhasil dihapus.");
    }
}
