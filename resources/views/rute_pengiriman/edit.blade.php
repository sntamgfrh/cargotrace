@extends('layouts.app')
@section('title', 'Edit Rute Pengiriman | CargoTrace')
@section('content')
<header class="page-head"><div><h1>Edit Rute Pengiriman</h1><p class="subtitle">Perbarui data rute antar lokasi.</p></div></header>
<section class="panel"><div class="panel-head"><div><h2>{{ $rute_pengiriman->kode_rute }}</h2></div></div><div class="panel-body">
<form method="POST" action="{{ route('rute-pengiriman.update', $rute_pengiriman) }}">@csrf @method('PUT')
<div class="form-grid">
<div class="field"><label>Kode Rute</label><input name="kode_rute" value="{{ old('kode_rute',$rute_pengiriman->kode_rute) }}" required></div>
<div class="field"><label>Jarak (km)</label><input type="number" step="0.01" min="0" name="jarak_km" value="{{ old('jarak_km',$rute_pengiriman->jarak_km) }}" required></div>
<div class="field"><label>Lokasi Asal</label><select name="lokasi_asal_id" required>@foreach($lokasis as $l)<option value="{{ $l->id }}" @selected(old('lokasi_asal_id',$rute_pengiriman->lokasi_asal_id)==$l->id)>{{ $l->nama_lokasi }}</option>@endforeach</select></div>
<div class="field"><label>Lokasi Tujuan</label><select name="lokasi_tujuan_id" required>@foreach($lokasis as $l)<option value="{{ $l->id }}" @selected(old('lokasi_tujuan_id',$rute_pengiriman->lokasi_tujuan_id)==$l->id)>{{ $l->nama_lokasi }}</option>@endforeach</select></div>
<div class="field full"><label>Estimasi Waktu</label><input name="estimasi_waktu" value="{{ old('estimasi_waktu',$rute_pengiriman->estimasi_waktu) }}" required></div>
<div class="field full"><label>Keterangan</label><textarea name="keterangan">{{ old('keterangan',$rute_pengiriman->keterangan) }}</textarea></div>
</div>
<div class="actions"><button class="btn" type="submit">Simpan Perubahan</button><a class="btn secondary" href="{{ route('rute-pengiriman.index') }}">Batal</a></div>
</form></div></section>
@endsection
