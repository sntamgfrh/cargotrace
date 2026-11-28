@extends('layouts.app')
@section('title', 'Pelacakan Pengiriman | CargoTrace')
@section('content')
<header class="page-head"><div><h1>Pelacakan Pengiriman</h1><p class="subtitle">Cari nomor resi untuk melihat posisi terakhir, perkiraan waktu tiba, peta, dan riwayat perjalanan.</p></div></header>
<section class="panel"><div class="panel-body"><form class="search" method="GET"><input name="resi" value="{{ request('resi') }}" placeholder="Masukkan nomor resi" required style="min-width:300px"><button class="btn" type="submit">Lacak</button></form></div></section>
@if(request()->filled('resi') && !$pengiriman)<div class="alert err">Nomor resi tidak ditemukan.</div>@endif
@if($pengiriman)@include('operator.partials.tracking-detail', ['mapId' => 'mapOperatorTrack'])
<a class="btn" href="{{ route('operator.pengiriman.show', $pengiriman) }}">Kelola pengiriman ini →</a>@endif
@endsection
