<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CarrierResource;
use App\Http\Resources\LocationResource;
use App\Models\AuditLog;
use App\Models\Lokasi;
use App\Models\PerusahaanPengiriman;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Gate;

class ApiReferenceController extends Controller
{
    public function carriers(Request $request)
    {
        return CarrierResource::collection(PerusahaanPengiriman::query()->withCount('pengiriman')->orderBy('nama_perusahaan')->paginate(20));
    }

    public function storeCarrier(Request $request, AuditLogger $audit)
    {
        Gate::authorize('manage', PerusahaanPengiriman::class);
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'kode_perusahaan' => ['required', 'string', 'max:255', 'unique:perusahaan_pengiriman,kode_perusahaan'],
            'email' => ['nullable', 'email'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
            'kota' => ['nullable', 'string', 'max:255'],
            'negara' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url'],
        ]);
        $carrier = PerusahaanPengiriman::create($data);
        $audit->record('carrier.created', 'carrier', $carrier->id, ['name' => $carrier->nama_perusahaan]);
        return response()->json(['data' => CarrierResource::make($carrier)], 201);
    }

    public function locations(Request $request)
    {
        return LocationResource::collection(Lokasi::query()->orderBy('nama_lokasi')->paginate(20));
    }

    public function storeLocation(Request $request, AuditLogger $audit)
    {
        Gate::authorize('manage', Lokasi::class);
        $data = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:255'],
            'jenis_lokasi' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:255'],
            'negara' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'keterangan' => ['nullable', 'string'],
        ]);
        $location = Lokasi::create($data);
        $audit->record('location.created', 'location', $location->id, ['name' => $location->nama_lokasi]);
        return response()->json(['data' => LocationResource::make($location)], 201);
    }

    public function notifications(Request $request)
    {
        return response()->json([
            'data' => $request->user()->notifications()->latest()->paginate(20),
        ]);
    }

    public function auditLogs(Request $request)
    {
        Gate::authorize('viewAny', AuditLog::class);
        return response()->json([
            'data' => AuditLog::with('user:id,name')->latest()->paginate(30),
        ]);
    }

    public function geocode(Request $request)
    {
        $data = $request->validate(['q' => ['required', 'string', 'min:2', 'max:255']]);

        try {
            $response = Http::acceptJson()
                ->connectTimeout(3)
                ->timeout(6)
                ->get('https://photon.komoot.io/api/', [
                    'q' => $data['q'],
                    'limit' => 5,
                ]);

            if (!$response->successful()) {
                return response()->json(['message' => 'Layanan geocoding sedang tidak tersedia.'], 503);
            }

            return response()->json(['data' => $response->json('features', [])]);
        } catch (\Throwable $exception) {
            report($exception);
            return response()->json(['message' => 'Layanan geocoding tidak dapat dihubungi.'], 503);
        }
    }
}
