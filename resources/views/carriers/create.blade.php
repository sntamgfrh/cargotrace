@extends('layouts.app')
@section('title', 'CargoTrace | Add Carrier')
@section('crumb', 'Carrier Management / Add')
@section('content')
<div class="page-head"><div><h1>Tambah Carrier</h1><p class="subtitle">Masukkan identitas dan informasi kontak perusahaan pengiriman.</p></div><a class="btn secondary" href="{{ route('carriers.index') }}">Kembali</a></div>
@include('carriers._form', ['action' => route('carriers.store'), 'method' => 'POST', 'carrier' => null])
@endsection
