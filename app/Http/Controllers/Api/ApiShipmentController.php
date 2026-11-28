<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ShipmentResource;
use App\Http\Resources\ShipmentExceptionResource;
use App\Http\Resources\ShipmentItemResource;
use App\Http\Resources\TrackingEventResource;
use App\Models\Pengiriman;
use App\Models\ShipmentException;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ApiShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengiriman::with(['customer:id,name,email', 'lokasiAsal', 'lokasiTujuan', 'riwayat'])
            ->when($request->user()->peran === 'pelanggan', fn ($q) => $q->where('customer_id', $request->user()->id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->string('search');
                $q->where(fn ($w) => $w->where('nomor_resi', 'like', "%{$term}%")
                    ->orWhere('nama_penerima', 'like', "%{$term}%"));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('carrier'), fn ($q) => $q->where('perusahaan_pengiriman_id', $request->carrier))
            ->when($request->filled('origin'), fn ($q) => $q->where('kota_asal', 'like', '%'.$request->origin.'%'))
            ->when($request->filled('destination'), fn ($q) => $q->where('kota_tujuan', 'like', '%'.$request->destination.'%'))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->when($request->boolean('delayed'), function ($q) {
                $q->where(function ($delay) {
                    $delay->where(function ($eta) {
                        $eta->whereNotNull('estimated_arrival')->whereNotNull('perkiraan_tiba')
                            ->whereColumn('estimated_arrival', '>', 'perkiraan_tiba');
                    })->orWhere(function ($overdue) {
                        $overdue->whereNull('estimated_arrival')->whereNotNull('perkiraan_tiba')
                            ->where('perkiraan_tiba', '<', now());
                    });
                })->whereNotIn('status', ['delivered', 'terkirim', 'selesai']);
            });

        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');
        if (!in_array($sort, ['created_at', 'perkiraan_tiba', 'nomor_resi', 'status'], true)) $sort = 'created_at';
        if (!in_array($direction, ['asc', 'desc'], true)) $direction = 'desc';

        return ShipmentResource::collection($query->orderBy($sort, $direction)->paginate(min((int) $request->input('per_page', 10), 100)));
    }

    public function store(Request $request, ShipmentService $shipments)
    {
        Gate::authorize('create', Pengiriman::class);

        $data = $request->validate([
            'nomor_resi' => ['required', 'string', 'max:255', 'unique:shipments,nomor_resi'],
            'nama_pengirim' => ['required', 'string', 'max:255'],
            'telepon_pengirim' => ['required', 'string', 'max:30'],
            'alamat_pengirim' => ['required', 'string'],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'telepon_penerima' => ['required', 'string', 'max:30'],
            'alamat_penerima' => ['required', 'string'],
            'kota_asal' => ['required', 'string', 'max:255'],
            'negara_asal' => ['required', 'string', 'max:255'],
            'kota_tujuan' => ['required', 'string', 'max:255'],
            'negara_tujuan' => ['required', 'string', 'max:255'],
            'deskripsi_paket' => ['required', 'string'],
            'berat' => ['required', 'numeric', 'min:0.01'],
            'jenis_layanan' => ['required', 'string', 'max:100'],
            'biaya_pengiriman' => ['required', 'numeric', 'min:0'],
            'customer_id' => ['required', 'exists:users,id'],
            'perusahaan_pengiriman_id' => ['nullable', 'exists:perusahaan_pengiriman,id'],
            'lokasi_asal_id' => ['nullable', 'exists:lokasi,id'],
            'lokasi_tujuan_id' => ['nullable', 'exists:lokasi,id'],
            'jenis_barang' => ['nullable', 'string', 'max:255'],
            'volume' => ['nullable', 'numeric', 'min:0'],
            'estimasi_keberangkatan' => ['nullable', 'date'],
            'perkiraan_tiba' => ['nullable', 'date', 'after_or_equal:estimasi_keberangkatan'],
            'estimated_arrival' => ['nullable', 'date'],
            'delay_threshold_hours' => ['nullable', 'integer', 'min:1', 'max:240'],
        ]);

        $shipment = $shipments->create($data, $request->user(), 'Shipment dibuat melalui REST API.');

        return response()->json(['data' => ShipmentResource::make($shipment)], 201);
    }

    public function show(Request $request, Pengiriman $shipment, EtaService $etaService)
    {
        Gate::authorize('view', $shipment);
        $shipment->load(['customer', 'perusahaanPengiriman', 'lokasiAsal', 'lokasiTujuan', 'riwayat', 'tahapanTransportasi.armada', 'exceptions', 'items']);
        return response()->json([
            'data' => ShipmentResource::make($shipment),
            'delay_evaluation' => $etaService->evaluate($shipment),
        ]);
    }

    public function update(Request $request, Pengiriman $shipment, ShipmentService $shipments)
    {
        Gate::authorize('update', $shipment);
        $data = $request->validate([
            'perkiraan_tiba' => ['sometimes', 'nullable', 'date'],
            'estimated_arrival' => ['sometimes', 'nullable', 'date'],
            'delay_threshold_hours' => ['sometimes', 'integer', 'min:1', 'max:240'],
            'estimasi_keberangkatan' => ['sometimes', 'nullable', 'date'],
            'catatan' => ['sometimes', 'nullable', 'string'],
            'perusahaan_pengiriman_id' => ['sometimes', 'nullable', 'exists:perusahaan_pengiriman,id'],
            'lokasi_asal_id' => ['sometimes', 'nullable', 'exists:lokasi,id'],
            'lokasi_tujuan_id' => ['sometimes', 'nullable', 'exists:lokasi,id'],
        ]);
        $updated = $shipments->update($shipment, $data, $request->user());
        return response()->json(['data' => ShipmentResource::make($updated)]);
    }

    public function destroy(Request $request, Pengiriman $shipment, ShipmentService $shipments)
    {
        Gate::authorize('delete', $shipment);
        $shipments->archive($shipment, $request->user());

        return response()->json(['message' => 'Shipment berhasil diarsipkan.']);
    }

    public function tracking(Request $request, Pengiriman $shipment)
    {
        Gate::authorize('view', $shipment);
        return TrackingEventResource::collection($shipment->riwayat()->orderBy('waktu_kejadian')->get());
    }

    public function addTracking(Request $request, Pengiriman $shipment, TrackingService $tracking)
    {
        Gate::authorize('addTracking', $shipment);
        $data = $request->validate([
            'status' => ['required', Rule::in(['created', 'booked', 'picked_up', 'in_transit', 'delivered'])],
            'lokasi' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'waktu_kejadian' => ['required', 'date'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);
        $event = $tracking->addEvent($shipment, $data, $request->user());
        return response()->json(['data' => TrackingEventResource::make($event)], 201);
    }

    public function items(Request $request, Pengiriman $shipment)
    {
        Gate::authorize('view', $shipment);
        return ShipmentItemResource::collection($shipment->items()->paginate(20));
    }

    public function addItem(Request $request, Pengiriman $shipment, ShipmentService $shipments)
    {
        Gate::authorize('addItem', $shipment);
        $data = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'kuantitas' => ['required', 'integer', 'min:1'],
            'berat' => ['nullable', 'numeric', 'min:0'],
            'volume' => ['nullable', 'numeric', 'min:0'],
        ]);
        return response()->json(['data' => ShipmentItemResource::make($shipments->addItem($shipment, $data, $request->user()))], 201);
    }

    public function exceptions(Request $request, Pengiriman $shipment)
    {
        Gate::authorize('view', $shipment);
        return ShipmentExceptionResource::collection($shipment->exceptions()->latest('detected_at')->get());
    }

    public function addException(Request $request, Pengiriman $shipment, ExceptionService $exceptions)
    {
        Gate::authorize('manageExceptions', $shipment);
        $data = $request->validate([
            'jenis' => ['required', Rule::in(ExceptionService::TYPES)],
            'severity' => ['required', Rule::in(ExceptionService::SEVERITIES)],
            'deskripsi' => ['required', 'string'],
            'detected_at' => ['nullable', 'date'],
        ]);
        $exception = $exceptions->create($shipment, $data, $request->user());
        return response()->json(['data' => ShipmentExceptionResource::make($exception)], 201);
    }

    public function updateException(Request $request, ShipmentException $exception, ExceptionService $exceptions)
    {
        Gate::authorize('update', $exception);
        $data = $request->validate([
            'status' => ['required', Rule::in(ExceptionService::STATUSES)],
            'deskripsi' => ['sometimes', 'string'],
        ]);
        return response()->json(['data' => ShipmentExceptionResource::make($exceptions->update($exception, $data, $request->user()))]);
    }

}
