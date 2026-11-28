@extends('layouts.app')

@section('title', 'CargoTrace | Carrier Management')
@section('crumb', 'Carrier Management')

@section('content')
<div class="page-head">
    <div>
        <h1>Carrier Management</h1>
        <p class="subtitle">Kelola perusahaan pengiriman yang digunakan pada shipment.</p>
    </div>
    <a class="btn" href="{{ route('carriers.create') }}">+ Tambah Carrier</a>
</div>

<form class="search" method="GET" action="{{ route('carriers.index') }}" style="margin-bottom:16px">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode carrier">
    <button class="btn secondary" type="submit">Cari</button>
    @if(request()->filled('search'))<a class="btn secondary" href="{{ route('carriers.index') }}">Reset</a>@endif
</form>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nama Carrier</th><th>Kode</th><th>Kontak</th><th>Negara</th><th>Shipment</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($carriers as $carrier)
                <tr>
                    <td><strong>{{ $carrier->nama_perusahaan }}</strong></td>
                    <td>{{ $carrier->kode_perusahaan }}</td>
                    <td>{{ $carrier->email ?: '-' }}<br>{{ $carrier->telepon ?: '' }}</td>
                    <td>{{ $carrier->kota ? $carrier->kota.', ' : '' }}{{ $carrier->negara }}</td>
                    <td>{{ $carrier->pengiriman_count }}</td>
                    <td><span class="badge {{ $carrier->status === 'aktif' ? 'ok' : 'warn' }}">{{ ucfirst($carrier->status) }}</span></td>
                    <td>
                        <a class="btn secondary sm" href="{{ route('carriers.edit', $carrier) }}">Edit</a>
                        <form method="POST" action="{{ route('carriers.destroy', $carrier) }}" style="display:inline" onsubmit="return confirm('Hapus carrier ini?')">
                            @csrf @method('DELETE')
                            <button class="btn danger sm" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">Belum ada data carrier.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $carriers->links() }}</div>
</section>
@endsection
