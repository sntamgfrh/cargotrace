<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Pengiriman;
use App\Models\PerusahaanPengiriman;
use App\Models\TahapanTransportasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class ArmadaController extends Controller
{
    // Menampilkan daftar armada
    public function index(Request $request)
    {
        $query = Armada::with('perusahaanPengiriman');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_armada', 'like', "%{$search}%")
                    ->orWhere('nama_armada', 'like', "%{$search}%")
                    ->orWhere('nomor_identitas', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis_transportasi')) {
            $query->where('jenis_transportasi', $request->jenis_transportasi);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $armada = $query->latest()->paginate(10)->withQueryString();

        $totalArmada = Armada::count();
        $totalAktif = Armada::where('status', 'aktif')->count();
        $totalPerusahaan = PerusahaanPengiriman::count();

        // Data pengiriman untuk pilihan penugasan
        $daftarPengiriman = Pengiriman::latest()->get();

        // Data armada yang sedang memiliki penugasan aktif
        $armadaDigunakan = TahapanTransportasi::whereNotIn('status', [
            'selesai',
            'completed',
            'terkirim',
            'diterima',
            'dibatalkan',
            'cancelled',
        ])->distinct()->count('armada_id');

        return view('armada.index', compact(
            'armada',
            'totalArmada',
            'totalAktif',
            'totalPerusahaan',
            'daftarPengiriman',
            'armadaDigunakan'
        ));
    }

    // Form tambah armada
    public function create()
    {
        $perusahaan = PerusahaanPengiriman::where('status', 'aktif')
            ->orderBy('nama_perusahaan')
            ->get();

        return view('armada.create', compact('perusahaan'));
    }

    // Simpan armada
    public function store(Request $request)
    {
        $data = $request->validate([
            'perusahaan_pengiriman_id' => 'nullable|exists:perusahaan_pengiriman,id',
            'kode_armada' => 'required|string|max:255|unique:armada,kode_armada',
            'nama_armada' => 'required|string|max:255',
            'jenis_transportasi' => [
                'required',
                Rule::in(['truk', 'kapal_laut', 'pesawat']),
            ],
            'nomor_identitas' => 'nullable|string|max:255',
            'kapasitas' => 'nullable|numeric|min:0',
            'satuan_kapasitas' => 'nullable|string|max:50',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Armada::create($data);

        return redirect()
            ->route('armada.index')
            ->with('success', 'Armada berhasil ditambahkan.');
    }

    // Form edit armada
    public function edit(Armada $armada)
    {
        $perusahaan = PerusahaanPengiriman::orderBy('nama_perusahaan')
            ->get();

        return view('armada.edit', compact('armada', 'perusahaan'));
    }

    // Perbarui armada
    public function update(Request $request, Armada $armada)
    {
        $data = $request->validate([
            'perusahaan_pengiriman_id' => 'nullable|exists:perusahaan_pengiriman,id',
            'kode_armada' => [
                'required',
                'string',
                'max:255',
                Rule::unique('armada', 'kode_armada')->ignore($armada->id),
            ],
            'nama_armada' => 'required|string|max:255',
            'jenis_transportasi' => [
                'required',
                Rule::in(['truk', 'kapal_laut', 'pesawat']),
            ],
            'nomor_identitas' => 'nullable|string|max:255',
            'kapasitas' => 'nullable|numeric|min:0',
            'satuan_kapasitas' => 'nullable|string|max:50',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $armada->update($data);

        return redirect()
            ->route('armada.index')
            ->with('success', 'Data armada berhasil diperbarui.');
    }

    // Menugaskan armada ke pengiriman
    public function storePenugasan(Request $request)
    {
        $data = $request->validate([
            'pengiriman_id' => 'required|exists:shipments,id',
            'armada_id' => 'required|exists:armada,id',
        ]);

        DB::transaction(function () use ($data) {
            $pengiriman = Pengiriman::whereKey($data['pengiriman_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $armada = Armada::whereKey($data['armada_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($armada->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'armada_id' => 'Armada tidak aktif dan tidak dapat ditugaskan.',
                ]);
            }

            // Cegah satu armada menerima dua tugas aktif sekaligus
            $sedangDigunakan = TahapanTransportasi::where(
                'armada_id',
                $armada->id
            )
                ->whereNotIn('status', [
                    'selesai',
                    'completed',
                    'terkirim',
                    'diterima',
                    'dibatalkan',
                    'cancelled',
                ])
                ->exists();

            if ($sedangDigunakan) {
                throw ValidationException::withMessages([
                    'armada_id' => 'Armada sedang digunakan untuk pengiriman lain.',
                ]);
            }

            $urutan = (int) TahapanTransportasi::where(
                'pengiriman_id',
                $pengiriman->id
            )->max('urutan') + 1;

            $lokasiAsal = trim(
                ($pengiriman->kota_asal ?? '') . ', ' .
                ($pengiriman->negara_asal ?? ''),
                ', '
            );

            $lokasiTujuan = trim(
                ($pengiriman->kota_tujuan ?? '') . ', ' .
                ($pengiriman->negara_tujuan ?? ''),
                ', '
            );

            TahapanTransportasi::create([
                'pengiriman_id' => $pengiriman->id,
                'armada_id' => $armada->id,
                'urutan' => $urutan,
                'lokasi_asal' => $lokasiAsal ?: '-',
                'lokasi_tujuan' => $lokasiTujuan ?: '-',
                'status' => 'menunggu',
            ]);
        });

        return redirect()
            ->route('armada.index')
            ->with('success', 'Armada berhasil ditugaskan ke pengiriman.');
    }

    // Hapus armada
    public function destroy(Armada $armada)
    {
        if ($armada->tahapanTransportasi()->exists()) {
            return redirect()
                ->route('armada.index')
                ->with('error', 'Armada tidak dapat dihapus karena sudah digunakan dalam tahapan pengiriman.');
        }

        $armada->delete();

        return redirect()
            ->route('armada.index')
            ->with('success', 'Armada berhasil dihapus.');
    }
}
