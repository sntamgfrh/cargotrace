<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPengiriman;
use App\Models\ShipmentException;
use App\Services\EtaService;
use App\Support\Label;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

/** Seluruh halaman Customer. Semua query dibatasi pada pengiriman milik customer yang login. */
class CustomerPengirimanController extends Controller
{
    private function milik()
    {
        return auth()->user()->pengiriman();
    }

    public function dashboard()
    {
        $user = auth()->user();
        $semua = $user->pengiriman()->get();
        $selesai = ['delivered', 'terkirim', 'selesai', 'diterima'];
        $stat = [
            'total' => $semua->count(),
            'perjalanan' => $semua->filter(fn ($p) => in_array(Label::normalisasi($p->status), ['picked_up', 'in_transit']))->count(),
            'terkirim' => $semua->filter(fn ($p) => in_array(strtolower($p->status), $selesai) || Label::normalisasi($p->status) === 'delivered')->count(),
            'kendala' => ShipmentException::whereIn('shipment_id', $semua->pluck('id'))->where('status', '!=', 'RESOLVED')->count(),
        ];
        $pengiriman = $user->pengiriman()->latest()->take(5)->get();
        $notifications = $user->notifications()->latest()->take(8)->get();
        $belumDibaca = $user->notifications()->whereNull('read_at')->count();

        return view('customer.dashboard', compact('stat', 'pengiriman', 'notifications', 'belumDibaca'));
    }

    /** Tandai notifikasi milik customer yang sedang login sebagai sudah dibaca. */
    public function markNotificationsRead(Request $request)
    {
        $request->user()->unreadNotifications()->update([
            'read_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    public function index(Request $request)
    {
        $q = $this->milik()->with(['lokasiAsal', 'lokasiTujuan', 'tahapanTransportasi.armada']);
        if ($request->filled('search')) {
            $s = $request->search;
            $q->where(fn ($w) => $w->where('nomor_resi', 'like', "%$s%")->orWhere('kota_tujuan', 'like', "%$s%")->orWhere('negara_asal', 'like', "%$s%")->orWhere('negara_tujuan', 'like', "%$s%")->orWhere('nama_penerima', 'like', "%$s%"));
        }
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }
        $pengiriman = $q->latest()->paginate(10)->withQueryString();

        return view('customer.pengiriman.index', compact('pengiriman'));
    }

    public function show(int $id)
    {
        $pengiriman = $this->milik()
            ->with(['lokasiAsal', 'lokasiTujuan', 'tahapanTransportasi.armada', 'riwayat' => fn ($q) => $q->orderBy('waktu_kejadian'), 'exceptions' => fn ($q) => $q->latest('detected_at')])
            ->whereKey($id)->firstOrFail();

        return view('customer.pengiriman.show', [
            'pengiriman' => $pengiriman,
            'eta' => app(EtaService::class)->evaluate($pengiriman),
            'mapPoints' => Label::titikPeta($pengiriman),
        ]);
    }

    public function pelacakan(Request $request)
    {
        $pengiriman = null;
        if ($request->filled('resi')) {
            $pengiriman = $this->milik()->with(['lokasiAsal', 'lokasiTujuan', 'riwayat' => fn ($q) => $q->orderBy('waktu_kejadian'), 'exceptions' => fn ($q) => $q->orderBy('detected_at')])
                ->where('nomor_resi', trim($request->resi))->first();
        }
        $saya = $this->milik()->latest()->take(10)->get(['id', 'nomor_resi']);
        $eta = $pengiriman ? app(EtaService::class)->evaluate($pengiriman) : null;
        $mapPoints = $pengiriman ? Label::titikPeta($pengiriman) : [];

        return view('customer.pelacakan', compact('pengiriman', 'saya', 'eta', 'mapPoints'));
    }

    public function riwayat()
    {
        $ids = $this->milik()->pluck('id');
        $events = RiwayatPengiriman::with('pengiriman')->whereIn('pengiriman_id', $ids)
            ->orderByDesc('waktu_kejadian')->paginate(15);

        return view('customer.riwayat', compact('events'));
    }

    public function kendala()
    {
        $ids = $this->milik()->pluck('id');
        $kendala = ShipmentException::with('shipment')->whereIn('shipment_id', $ids)->latest('detected_at')->paginate(10);

        return view('customer.kendala', compact('kendala'));
    }

    public function profil()
    {
        return view('customer.profil', ['user' => auth()->user()]);
    }

    public function updateProfil(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
        if (empty($data['password'])) { unset($data['password']); }
        if ($request->hasFile('foto')) {
            $newAvatarPath = $request->file('foto')->store('customer-avatars', 'public');
            if (!$newAvatarPath) {
                return back()->withErrors(['foto' => 'Foto profil gagal disimpan. Silakan coba lagi.'])->withInput();
            }
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $data['avatar_path'] = $newAvatarPath;
        }
        unset($data['foto']);
        // peran tidak pernah diambil dari input (mass-assignment aman)
        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
