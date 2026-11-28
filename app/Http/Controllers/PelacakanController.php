<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use Illuminate\Http\Request;

class PelacakanController extends Controller
{
    public function index(Request $request)
    {
        $shipment = null;

        if ($request->filled('resi')) {
            $shipment = Pengiriman::with([
                'lokasiAsal',
                'lokasiTujuan',
                'riwayat' => fn ($query) => $query->orderBy('waktu_kejadian'),
                'exceptions' => fn ($query) => $query->orderBy('detected_at'),
            ])->where('nomor_resi', trim((string) $request->input('resi')))->first();
        }

        return view('pelacakan.index', compact('shipment'));
    }
}
