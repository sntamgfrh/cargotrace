@extends('layouts.app')
@section('title', 'CargoTrace | Edit Carrier')
@section('crumb', 'Carrier Management / Edit')
@section('content')
<div class="page-head"><div><h1>Edit Carrier</h1><p class="subtitle">Perbarui identitas dan informasi kontak carrier.</p></div><a class="btn secondary" href="{{ route('carriers.index') }}">Kembali</a></div>
@include('carriers._form', ['action' => route('carriers.update', $carrier), 'method' => 'PUT', 'carrier' => $carrier])
@endsection
