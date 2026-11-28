<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\PerusahaanPengiriman;
use Illuminate\Http\Request;

class AdminPemesananController extends Controller
{
    /**
     * Menampilkan seluruh data pemesanan untuk Administrator.
     */
    public function index(Request $request)
    {
        $query = Pengiriman::with([
            'customer',
            'perusahaanPengiriman',
            'lokasiAsal',
            'lokasiTujuan',
        ]);

        // Pencarian data pemesanan.
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_resi', 'like', "%{$cari}%")
                    ->orWhere('nama_pengirim', 'like', "%{$cari}%")
                    ->orWhere('nama_penerima', 'like', "%{$cari}%")
                    ->orWhere('kota_asal', 'like', "%{$cari}%")
                    ->orWhere('kota_tujuan', 'like', "%{$cari}%")
                    ->orWhereHas('customer', function ($customer) use ($cari) {
                        $customer->where('name', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('perusahaanPengiriman', function ($perusahaan) use ($cari) {
                        $perusahaan->where('nama_perusahaan', 'like', "%{$cari}%");
                    });
            });
        }

        // Filter berdasarkan status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan perusahaan pengiriman.
        if ($request->filled('perusahaan')) {
            $query->where(
                'perusahaan_pengiriman_id',
                $request->perusahaan
            );
        }

        // Filter berdasarkan tanggal pemesanan.
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }

        $pengiriman = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh data pemesanan.
        $totalPemesanan = Pengiriman::count();

        $menunggu = Pengiriman::whereIn('status', [
            'menunggu',
            'pending',
            'created',
            'booked',
        ])->count();

        $dalamPerjalanan = Pengiriman::whereIn('status', [
            'dalam perjalanan',
            'dikirim',
            'in_transit',
            'picked_up',
        ])->count();

        $selesai = Pengiriman::whereIn('status', [
            'selesai',
            'terkirim',
            'diterima',
            'delivered',
        ])->count();

        $perusahaan = PerusahaanPengiriman::orderBy(
            'nama_perusahaan'
        )->get();

        return view('admin.pemesanan.index', compact(
            'pengiriman',
            'totalPemesanan',
            'menunggu',
            'dalamPerjalanan',
            'selesai',
            'perusahaan'
        ));
    }

    /**
     * Menampilkan detail satu pemesanan.
     */
    public function show(Pengiriman $pengiriman)
    {
        return redirect()->route('pengiriman.show', $pengiriman);
    }
}
