@extends('layouts.app')
@section('title', 'Detail Pengiriman | CargoTrace')
@section('content')
<header class="page-head"><div><h1>Detail Pengiriman</h1><p class="subtitle">Informasi lengkap dan perkembangan pengiriman Anda.</p></div>
    <a class="btn secondary" href="{{ route('customer.pengiriman.index') }}">← Kembali</a></header>
@include('customer.partials.tracking-detail', ['mapId' => 'mapCustomerDetail'])
@endsection
