@extends('layouts.app')
@section('title', 'Pengiriman Saya | CargoTrace')
@section('content')
@use('App\Support\Label')
<header class="page-head"><div><h1>Pengiriman Saya</h1><p class="subtitle">Daftar pengiriman milik Anda. Cari berdasarkan nomor pengiriman atau status.</p></div></header>
<section class="panel"><div class="panel-head"><div><h2>Daftar Pengiriman</h2><p>{{ $pengiriman->total() }} pengiriman</p></div>
<form class="search" method="GET"><input name="search" value="{{ request('search') }}" placeholder="Cari nomor pengiriman"><select name="status"><option value="">Semua status</option>@foreach(['created','booked','picked_up','in_transit','delivered'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ Label::status($s) }}</option>@endforeach</select><button class="btn" type="submit">Cari</button></form></div>
<div class="table-wrap"><table><thead><tr><th>NOMOR PENGIRIMAN</th><th>ASAL</th><th>TUJUAN</th><th>TRANSPORTASI</th><th>PERKIRAAN TIBA</th><th>STATUS</th><th>AKSI</th></tr></thead><tbody>
@forelse($pengiriman as $p)<tr><td><strong>{{ $p->nomor_resi }}</strong></td><td>{{ $p->kota_asal }}</td><td>{{ $p->kota_tujuan }}</td><td>
@php
    $labelModa = ['truk' => 'Darat', 'kapal_laut' => 'Laut', 'pesawat' => 'Udara'];
    $modaPengiriman = $p->tahapanTransportasi
        ->map(fn ($tahap) => $labelModa[$tahap->armada?->jenis_transportasi ?? ''] ?? null)
        ->filter()->unique()->values();
@endphp
@if($modaPengiriman->isNotEmpty()){{ $modaPengiriman->implode(' / ') }}@else<span class="muted">Belum ditentukan</span>@endif
</td><td>{{ ($p->estimated_arrival ?? $p->perkiraan_tiba)?->format('d M Y H:i') ?? '-' }}</td>
<td><span class="badge {{ Label::statusClass($p->status) }}">{{ Label::status($p->status) }}</span></td><td><a class="btn secondary sm" href="{{ route('customer.pengiriman.show',$p->id) }}">Detail</a></td></tr>
@empty<tr><td colspan="7" class="empty">Belum ada pengiriman.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $pengiriman->links() }}</div></section>
@endsection
