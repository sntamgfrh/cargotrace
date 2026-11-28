<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

/** Controller tipis: validasi request, lalu delegasikan ke TrackingService / ExceptionService. */
class ShipmentOperationsController extends Controller
{
    public function update(Request $request, Pengiriman $pengiriman, ShipmentService $shipments)
    {
        Gate::authorize('update', $pengiriman);
        $data = $request->validate([
            'estimasi_keberangkatan' => ['nullable', 'date'],
            'perkiraan_tiba' => ['nullable', 'date', 'after_or_equal:estimasi_keberangkatan'],
            'estimated_arrival' => ['nullable', 'date'],
            'delay_threshold_hours' => ['required', 'integer', 'min:1', 'max:240'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);
        $shipments->update($pengiriman, $data, $request->user());

        return back()->with('success', 'Data pengiriman berhasil diperbarui.');
    }

    public function storeTracking(Request $request, Pengiriman $pengiriman, TrackingService $tracking)
    {
        Gate::authorize('addTracking', $pengiriman);
        $data = $request->validate([
            'status' => ['required', Rule::in(['created', 'booked', 'picked_up', 'in_transit', 'delivered'])],
            'lokasi' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'waktu_kejadian' => ['required', 'date'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $tracking->addEvent($pengiriman, $data, $request->user());

        return back()->with('success', 'Tracking event berhasil ditambahkan.');
    }

    public function storeException(Request $request, Pengiriman $pengiriman, ExceptionService $exceptions)
    {
        Gate::authorize('manageExceptions', $pengiriman);
        $data = $request->validate([
            'jenis' => ['required', Rule::in(ExceptionService::TYPES)],
            'severity' => ['required', Rule::in(ExceptionService::SEVERITIES)],
            'deskripsi' => ['required', 'string'],
        ]);
        $exceptions->create($pengiriman, $data, $request->user());

        return back()->with('success', 'Exception berhasil dicatat.');
    }

    public function updateException(Request $request, ShipmentException $exception, ExceptionService $exceptions)
    {
        Gate::authorize('update', $exception);
        $data = $request->validate([
            'status' => ['required', Rule::in(ExceptionService::STATUSES)],
        ]);
        $exceptions->update($exception, $data, $request->user());

        return back()->with('success', 'Status exception berhasil diperbarui.');
    }
}
