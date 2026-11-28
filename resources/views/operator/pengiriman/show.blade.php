@extends('layouts.app')
@section('title', 'Detail Pengiriman | CargoTrace')
@section('content')
@use('App\Support\Label')
@php
    $alur = [
        'created' => 'booked',
        'booked' => 'picked_up',
        'picked_up' => 'in_transit',
        'in_transit' => 'delivered',
    ];
    $saatIni = Label::normalisasi($pengiriman->status);
    $berikut = $alur[$saatIni] ?? null;
    // Samakan pilihan status tampilan Operator dengan Administrator.
    // ShipmentLifecycleService tetap memvalidasi transisi yang benar di backend.
    $opsiStatus = [
        'created' => 'Dibuat',
        'booked' => 'Dipesan',
        'picked_up' => 'Diambil',
        'in_transit' => 'Dalam Perjalanan',
        'delivered' => 'Terkirim',
    ];
@endphp
<header class="page-head"><div><h1>Detail Pengiriman</h1><p class="subtitle">Customer: {{ $pengiriman->customer?->name ?? '-' }} · {{ $pengiriman->perusahaanPengiriman?->nama_perusahaan ?? 'Tanpa perusahaan' }}</p></div>
    <a class="btn secondary" href="{{ route('operator.pengiriman.index') }}">← Kembali</a></header>
@include('operator.partials.tracking-detail', ['mapId' => 'mapOperator'])
<section class="panel"><div class="panel-head"><div><h2>Perbarui Data Pengiriman</h2><p>ETA, perkiraan tiba, ambang keterlambatan, dan catatan</p></div></div><div class="panel-body">
<form method="POST" action="{{ route('pengiriman.update', $pengiriman) }}">@csrf @method('PATCH')<div class="form-grid">
<div class="field"><label>Estimasi Keberangkatan</label><input type="datetime-local" name="estimasi_keberangkatan" value="{{ $pengiriman->estimasi_keberangkatan?->format('Y-m-d\TH:i') }}"></div>
<div class="field"><label>Perkiraan Tiba (target)</label><input type="datetime-local" name="perkiraan_tiba" value="{{ $pengiriman->perkiraan_tiba?->format('Y-m-d\TH:i') }}"></div>
<div class="field"><label>Estimasi Tiba Terbaru (ETA)</label><input type="datetime-local" name="estimated_arrival" value="{{ $pengiriman->estimated_arrival?->format('Y-m-d\TH:i') }}"></div>
<div class="field"><label>Ambang Keterlambatan (jam)</label><input type="number" name="delay_threshold_hours" min="1" max="240" required value="{{ $pengiriman->delay_threshold_hours ?? 12 }}"></div>
<div class="field full"><label>Catatan</label><textarea name="catatan">{{ $pengiriman->catatan }}</textarea></div></div>
<div class="actions"><button class="btn" type="submit">Simpan Perubahan</button></div></form>
</div></section>
<div class="grid-2">
<section class="panel"><div class="panel-head"><div><h2>Tambah Riwayat Pelacakan</h2><p>Status saat ini: <b>{{ Label::status($saatIni) }}</b> · Status berikutnya yang valid: <b>{{ $berikut ? Label::status($berikut) : 'tidak ada (status akhir)' }}</b></p></div></div><div class="panel-body">
<form method="POST" action="{{ route('pengiriman.tracking.store', $pengiriman) }}">@csrf<div class="form-grid">
<div class="field"><label>Status</label><select name="status" required><option value="">Pilih status berikutnya</option>@foreach($opsiStatus as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></div>
<div class="field"><label>Waktu Kejadian</label><input type="datetime-local" name="waktu_kejadian" value="{{ now()->format('Y-m-d\TH:i') }}" required></div>
<div class="field full"><label>Lokasi</label><input name="lokasi" required placeholder="Contoh: Gudang Jakarta"></div>
<div class="field"><label>Latitude</label><input name="latitude" type="number" step="any" min="-90" max="90"></div>
<div class="field"><label>Longitude</label><input name="longitude" type="number" step="any" min="-180" max="180"></div>
<div class="field full"><label>Keterangan</label><textarea name="keterangan"></textarea></div></div>
<div class="actions"><button class="btn" type="submit">Simpan Riwayat</button></div>
<p class="subtitle" style="margin-top:10px">Pilihan status ditampilkan sama seperti Administrator. Backend tetap hanya menerima transisi berikutnya yang sah sesuai alur shipment.</p>
</form>
</div></section>
<section class="panel"><div class="panel-head"><div><h2>Catat Kendala</h2><p>Laporkan hambatan pada pengiriman ini</p></div></div><div class="panel-body">
<form method="POST" action="{{ route('pengiriman.exceptions.store', $pengiriman) }}">@csrf<div class="form-grid">
<div class="field"><label>Jenis Kendala</label><select name="jenis">@foreach(['CUSTOMS_HOLD','WEATHER_DELAY','PORT_CONGESTION','DAMAGED','MISROUTED','DOCUMENTATION_ISSUE'] as $j)<option value="{{ $j }}">{{ Label::jenisKendala($j) }}</option>@endforeach</select></div>
<div class="field"><label>Tingkat Keparahan</label><select name="severity">@foreach(['LOW','MEDIUM','HIGH'] as $j)<option value="{{ $j }}">{{ Label::tingkat($j) }}</option>@endforeach</select></div>
<div class="field full"><label>Keterangan</label><textarea name="deskripsi" required></textarea></div></div>
<div class="actions"><button class="btn" type="submit">Catat Kendala</button></div></form>
</div></section>
</div>
@if($pengiriman->exceptions->count())
<section class="panel"><div class="panel-head"><div><h2>Kendala Pengiriman Ini</h2></div></div><div class="table-wrap"><table><thead><tr><th>JENIS</th><th>TINGKAT</th><th>KETERANGAN</th><th>STATUS</th><th>UBAH STATUS</th></tr></thead><tbody>
@foreach($pengiriman->exceptions as $x)<tr><td>{{ Label::jenisKendala($x->jenis) }}</td><td><span class="badge {{ Label::tingkatClass($x->severity) }}">{{ Label::tingkat($x->severity) }}</span></td><td>{{ $x->deskripsi }}</td><td><span class="badge {{ Label::statusKendalaClass($x->status) }}">{{ Label::statusKendala($x->status) }}</span></td>
<td><form method="POST" action="{{ route('exceptions.update',$x) }}" class="search">@csrf @method('PATCH')<select name="status">@foreach(['OPEN','INVESTIGATING','RESOLVED'] as $s)<option value="{{ $s }}" @selected($x->status===$s)>{{ Label::statusKendala($s) }}</option>@endforeach</select><button class="btn sm" type="submit">Simpan</button></form></td></tr>@endforeach
</tbody></table></div></section>
@endif
@endsection
