@extends('layouts.app')
@section('title', 'Pelacakan Pengiriman | CargoTrace')
@section('content')
<header class="page-head"><div><h1>Pelacakan Pengiriman</h1><p class="subtitle">Peta rute, posisi terakhir, status, perkiraan waktu tiba, dan timeline perjalanan.</p></div></header>
<section class="panel"><div class="panel-body"><form class="search" method="GET"><input name="resi" list="resiSaya" value="{{ request('resi') }}" placeholder="Nomor pengiriman Anda" required style="min-width:300px">
<datalist id="resiSaya">@foreach($saya as $s)<option value="{{ $s->nomor_resi }}">@endforeach</datalist><button class="btn" type="submit">Lacak</button></form></div></section>
@if(request()->filled('resi') && !$pengiriman)<div class="alert err">Nomor pengiriman tidak ditemukan pada akun Anda.</div>@endif
@if($pengiriman)@include('customer.partials.tracking-detail', ['mapId' => 'mapCustomerTrack'])@endif
@endsection
