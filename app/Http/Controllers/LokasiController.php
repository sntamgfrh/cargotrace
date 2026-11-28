<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasis = Lokasi::latest()->paginate(10);

        return view('lokasi.index', compact('lokasis'));
    }

    public function create()
    {
        return view('lokasi.create');
    }

    public function store(Request $request, AuditLogger $audit)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'jenis_lokasi' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'negara' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'keterangan' => 'nullable|string',
        ]);

        $lokasi = Lokasi::create($validated);
        $audit->record('location.created', 'location', $lokasi->id, ['nama_lokasi' => $lokasi->nama_lokasi]);

        return redirect()
            ->route('gudang.index')
            ->with('success', 'Data gudang berhasil ditambahkan.');
    }

    public function edit(Lokasi $lokasi)
    {
        return view('lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi, AuditLogger $audit)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'jenis_lokasi' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'negara' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'keterangan' => 'nullable|string',
        ]);

        $lokasi->update($validated);
        $audit->record('location.updated', 'location', $lokasi->id, ['nama_lokasi' => $lokasi->nama_lokasi]);

        return redirect()
            ->route('gudang.index')
            ->with('success', 'Data gudang berhasil diperbarui.');
    }

    public function destroy(Lokasi $lokasi, AuditLogger $audit)
    {
        $audit->record('location.deleted', 'location', $lokasi->id, ['nama_lokasi' => $lokasi->nama_lokasi]);
        $lokasi->delete();

        return redirect()
            ->route('gudang.index')
            ->with('success', 'Data gudang berhasil dihapus.');
    }
}
