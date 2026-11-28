@extends('layouts.app')
@section('title', 'Tambah Pengiriman | CargoTrace')
@section('content')
<header class="page-head"><div><h1>Tambah Pengiriman</h1><p class="subtitle">Buat pengiriman baru. Status awal otomatis "Dibuat".</p></div></header>
<section class="panel"><div class="panel-head"><div><h2>Data Pengiriman</h2></div></div><div class="panel-body">
<form method="POST" action="{{ route('operator.pengiriman.store') }}">@csrf
<div class="form-grid">
<div class="field"><label>Nomor Resi</label><input name="nomor_resi" value="{{ old('nomor_resi', 'CT-'.now()->format('Ymd-His')) }}" required></div>
<div class="field"><label>Customer</label><select name="customer_id" required><option value="">Pilih customer</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }} ({{ $c->email }})</option>@endforeach</select></div>
<div class="field"><label>Perusahaan Pengiriman</label><select name="perusahaan_pengiriman_id"><option value="">-</option>@foreach($perusahaan as $c)<option value="{{ $c->id }}" @selected(old('perusahaan_pengiriman_id')==$c->id)>{{ $c->nama_perusahaan }}</option>@endforeach</select></div>
<div class="field"><label>Jenis Layanan</label><select name="jenis_layanan" required>@foreach(['Reguler','Ekspres','Kargo Laut','Kargo Udara'] as $j)<option @selected(old('jenis_layanan')===$j)>{{ $j }}</option>@endforeach</select></div>
<div class="field"><label>Lokasi Asal</label><select name="lokasi_asal_id"><option value="">-</option>@foreach($lokasis as $l)<option value="{{ $l->id }}" @selected(old('lokasi_asal_id')==$l->id)>{{ $l->nama_lokasi }}</option>@endforeach</select></div>
<div class="field"><label>Lokasi Tujuan</label><select name="lokasi_tujuan_id"><option value="">-</option>@foreach($lokasis as $l)<option value="{{ $l->id }}" @selected(old('lokasi_tujuan_id')==$l->id)>{{ $l->nama_lokasi }}</option>@endforeach</select></div>
<div class="field"><label>Kota Asal</label><input name="kota_asal" value="{{ old('kota_asal') }}" required></div>
<div class="field"><label>Negara Asal</label><input name="negara_asal" value="{{ old('negara_asal','Indonesia') }}" required></div>
<div class="field"><label>Kota Tujuan</label><input name="kota_tujuan" value="{{ old('kota_tujuan') }}" required></div>
<div class="field"><label>Negara Tujuan</label><input name="negara_tujuan" value="{{ old('negara_tujuan','Indonesia') }}" required></div>
<div class="field"><label>Nama Pengirim</label><input name="nama_pengirim" value="{{ old('nama_pengirim') }}" required></div>
<div class="field"><label>Telepon Pengirim</label><input name="telepon_pengirim" value="{{ old('telepon_pengirim') }}" required></div>
<div class="field full"><label>Alamat Pengirim</label><textarea name="alamat_pengirim" required>{{ old('alamat_pengirim') }}</textarea></div>
<div class="field"><label>Nama Penerima</label><input name="nama_penerima" value="{{ old('nama_penerima') }}" required></div>
<div class="field"><label>Telepon Penerima</label><input name="telepon_penerima" value="{{ old('telepon_penerima') }}" required></div>
<div class="field full"><label>Alamat Penerima</label><textarea name="alamat_penerima" required>{{ old('alamat_penerima') }}</textarea></div>
<div class="field"><label>Jenis Barang</label><input name="jenis_barang" value="{{ old('jenis_barang') }}"></div>
<div class="field"><label>Berat (kg)</label><input type="number" step="0.01" min="0.01" name="berat" value="{{ old('berat') }}" required></div>
<div class="field"><label>Volume (m³)</label><input type="number" step="0.01" min="0" name="volume" value="{{ old('volume') }}"></div>
<div class="field"><label>Biaya Pengiriman (Rp)</label><input type="number" step="0.01" min="0" name="biaya_pengiriman" value="{{ old('biaya_pengiriman') }}" required></div>
<div class="field"><label>Target Tiba</label><input type="datetime-local" name="perkiraan_tiba" value="{{ old('perkiraan_tiba') }}"></div>
<div class="field"><label>Ambang Keterlambatan (jam)</label><input type="number" min="1" max="240" name="delay_threshold_hours" value="{{ old('delay_threshold_hours', config('cargotrace.delay_threshold_hours')) }}"></div>
<div class="field full"><label>Deskripsi Paket</label><textarea name="deskripsi_paket" required>{{ old('deskripsi_paket') }}</textarea></div>
</div>
<div class="actions"><button class="btn" type="submit">Simpan Pengiriman</button><a class="btn secondary" href="{{ route('operator.pengiriman.index') }}">Batal</a></div>
</form></div></section>
@endsection
