<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use Illuminate\Http\Request;

class AdminFakturController extends Controller
{
    /**
     * Menampilkan daftar faktur pengiriman.
     */
    public function index(Request $request)
    {
        $query = Pengiriman::with([
            'customer',
            'perusahaanPengiriman',
            'lokasiAsal',
            'lokasiTujuan',
        ]);

        // Pencarian faktur
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_resi', 'like', "%{$cari}%")
                    ->orWhere('nama_pengirim', 'like', "%{$cari}%")
                    ->orWhere('nama_penerima', 'like', "%{$cari}%")
                    ->orWhere('kota_asal', 'like', "%{$cari}%")
                    ->orWhere('kota_tujuan', 'like', "%{$cari}%");
            });
        }

        // Filter tanggal pemesanan
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->tanggal_selesai
            );
        }

        $faktur = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik faktur
        $totalFaktur = Pengiriman::count();

        $totalBiaya = Pengiriman::sum('biaya_pengiriman');

        $fakturBulanIni = Pengiriman::whereMonth(
            'created_at',
            now()->month
        )->whereYear(
            'created_at',
            now()->year
        )->count();

        return view('admin.faktur.index', compact(
            'faktur',
            'totalFaktur',
            'totalBiaya',
            'fakturBulanIni'
        ));
    }

    /**
     * Menampilkan detail faktur.
     */
    public function show(Pengiriman $pengiriman)
    {
        $pengiriman->load([
            'customer',
            'perusahaanPengiriman',
            'lokasiAsal',
            'lokasiTujuan',
        ]);

        return view('admin.faktur.show', compact('pengiriman'));
    }
}
