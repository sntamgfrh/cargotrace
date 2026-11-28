<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\RutePengiriman;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RutePengirimanController extends Controller
{
    public function index()
    {
        // Data untuk tabel daftar rute
        $rutes = RutePengiriman::with([
            'lokasiAsal',
            'lokasiTujuan'
        ])
            ->latest()
            ->paginate(10);

        // Seluruh data rute untuk ditampilkan pada peta
        $rutePeta = RutePengiriman::with([
            'lokasiAsal',
            'lokasiTujuan'
        ])->get();

        return view('rute_pengiriman.index', compact(
            'rutes',
            'rutePeta'
        ));
    }

    public function create()
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('rute_pengiriman.create', compact('lokasis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rute' => 'required|string|max:255|unique:rute_pengiriman,kode_rute',

            'lokasi_asal_id' => 'required|exists:lokasi,id',

            'lokasi_tujuan_id' => [
                'required',
                'different:lokasi_asal_id',
                'exists:lokasi,id',
            ],

            'jarak_km' => 'required|numeric|min:0',

            'estimasi_waktu' => 'required|string|max:255',

            'keterangan' => 'nullable|string',
        ]);

        RutePengiriman::create($validated);

        return redirect()
            ->route('rute-pengiriman.index')
            ->with('success', 'Rute pengiriman berhasil ditambahkan.');
    }

    public function edit(RutePengiriman $rute_pengiriman)
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('rute_pengiriman.edit', compact(
            'rute_pengiriman',
            'lokasis'
        ));
    }

    public function update(Request $request, RutePengiriman $rute_pengiriman)
    {
        $validated = $request->validate([
            'kode_rute' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rute_pengiriman', 'kode_rute')
                    ->ignore($rute_pengiriman->id),
            ],

            'lokasi_asal_id' => 'required|exists:lokasi,id',

            'lokasi_tujuan_id' => [
                'required',
                'different:lokasi_asal_id',
                'exists:lokasi,id',
            ],

            'jarak_km' => 'required|numeric|min:0',

            'estimasi_waktu' => 'required|string|max:255',

            'keterangan' => 'nullable|string',
        ]);

        $rute_pengiriman->update($validated);

        return redirect()
            ->route('rute-pengiriman.index')
            ->with('success', 'Rute pengiriman berhasil diperbarui.');
    }

    public function destroy(RutePengiriman $rute_pengiriman)
    {
        $rute_pengiriman->delete();

        return redirect()
            ->route('rute-pengiriman.index')
            ->with('success', 'Rute pengiriman berhasil dihapus.');
    }
}
