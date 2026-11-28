<?php

namespace App\Http\Controllers;

use App\Models\PerusahaanPengiriman;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CarrierController extends Controller
{
    public function index(Request $request)
    {
        $carriers = PerusahaanPengiriman::query()
            ->when($request->filled('search'), fn ($query) => $query->where(function ($filter) use ($request) {
                $term = (string) $request->string('search');
                $filter->where('nama_perusahaan', 'like', '%'.$term.'%')
                    ->orWhere('kode_perusahaan', 'like', '%'.$term.'%');
            }))
            ->withCount('pengiriman')
            ->orderBy('nama_perusahaan')
            ->paginate(15)
            ->withQueryString();

        return view('carriers.index', compact('carriers'));
    }

    public function create()
    {
        Gate::authorize('manage', PerusahaanPengiriman::class);

        return view('carriers.create');
    }

    public function store(Request $request, AuditLogger $audit)
    {
        Gate::authorize('manage', PerusahaanPengiriman::class);
        $data = $this->validated($request);
        $carrier = PerusahaanPengiriman::create($data);
        $audit->record('carrier.created', 'carrier', $carrier->id, ['name' => $carrier->nama_perusahaan]);

        return redirect()->route('carriers.index')->with('success', 'Carrier berhasil ditambahkan.');
    }

    public function edit(PerusahaanPengiriman $carrier)
    {
        Gate::authorize('manage', PerusahaanPengiriman::class);

        return view('carriers.edit', compact('carrier'));
    }

    public function update(Request $request, PerusahaanPengiriman $carrier, AuditLogger $audit)
    {
        Gate::authorize('manage', PerusahaanPengiriman::class);
        $carrier->update($this->validated($request, $carrier));
        $audit->record('carrier.updated', 'carrier', $carrier->id, ['name' => $carrier->nama_perusahaan]);

        return redirect()->route('carriers.index')->with('success', 'Carrier berhasil diperbarui.');
    }

    public function destroy(PerusahaanPengiriman $carrier, AuditLogger $audit)
    {
        Gate::authorize('manage', PerusahaanPengiriman::class);
        $audit->record('carrier.deleted', 'carrier', $carrier->id, ['name' => $carrier->nama_perusahaan]);
        $carrier->delete();

        return redirect()->route('carriers.index')->with('success', 'Carrier berhasil dihapus.');
    }

    private function validated(Request $request, ?PerusahaanPengiriman $carrier = null): array
    {
        return $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'kode_perusahaan' => ['required', 'string', 'max:255', Rule::unique('perusahaan_pengiriman', 'kode_perusahaan')->ignore($carrier?->id)],
            'email' => ['nullable', 'email', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
            'kota' => ['nullable', 'string', 'max:255'],
            'negara' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);
    }
}
