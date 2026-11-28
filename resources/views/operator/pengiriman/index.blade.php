@extends('layouts.app')
@section('title', 'Manajemen Pengiriman | CargoTrace')
@section('content')
@use('App\Support\Label')
<header class="page-head"><div><h1>Manajemen Pengiriman</h1><p class="subtitle">Kelola pengiriman, tambahkan riwayat pelacakan, dan tangani kendala.</p></div>
    <a class="btn" href="{{ route('operator.pengiriman.create') }}">+ Tambah Pengiriman</a></header>
<section class="panel">
<div class="panel-head"><div><h2>Daftar Pengiriman</h2><p>{{ $pengiriman->total() }} pengiriman</p></div>
<form class="search" method="GET"><input name="search" value="{{ request('search') }}" placeholder="Cari resi, nama, atau kota">
<select name="status"><option value="">Semua status</option>@foreach(['menunggu'=>'Menunggu','created'=>'Dibuat','booked'=>'Dipesan','picked_up'=>'Diambil','in_transit'=>'Dalam Perjalanan','delivered'=>'Terkirim'] as $value => $label)<option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>@endforeach</select>
<button class="btn" type="submit">Cari</button></form></div>
<div class="table-wrap"><table><thead><tr><th>NOMOR RESI</th><th>CUSTOMER</th><th>RUTE</th><th>TRANSPORTASI</th><th>TARGET TIBA</th><th>STATUS</th><th>AKSI</th></tr></thead><tbody>
@forelse($pengiriman as $p)<tr><td><strong>{{ $p->nomor_resi }}</strong></td><td>{{ $p->customer?->name ?? '-' }}</td><td>{{ $p->kota_asal }} → {{ $p->kota_tujuan }}</td><td>
@php
    $labelModa = ['truk' => 'Darat', 'kapal_laut' => 'Laut', 'pesawat' => 'Udara'];
    $modaPengiriman = $p->tahapanTransportasi
        ->map(fn ($tahap) => $labelModa[$tahap->armada?->jenis_transportasi ?? ''] ?? null)
        ->filter()->unique()->values();
@endphp
@if($modaPengiriman->isNotEmpty()){{ $modaPengiriman->implode(' / ') }}@else<span class="muted">Belum ditentukan</span>@endif
</td><td>{{ $p->perkiraan_tiba?->format('d M Y H:i') ?? '-' }}</td>
<td><span class="badge {{ Label::statusClass($p->status) }}">{{ Label::status($p->status) }}</span></td>
<td><a class="btn secondary sm" href="{{ route('operator.pengiriman.show',$p) }}">Kelola</a></td></tr>
@empty<tr><td colspan="7" class="empty">Belum ada pengiriman.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $pengiriman->links() }}</div></section>
@endsection
