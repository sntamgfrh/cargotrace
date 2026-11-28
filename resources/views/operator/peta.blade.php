@extends('layouts.app')
@section('title', 'Peta dan Rute | CargoTrace')
@section('content')
<header class="page-head"><div><h1>Peta Global dan Rute</h1><p class="subtitle">Pilih layer peta, lihat rute shipment, cek radar hujan, dan pantau jam berbagai kota dunia.</p></div></header>
<section class="panel">
    <div class="panel-head"><div><h2>Peta Operasional Global</h2><p>{{ count($rute) }} rute terdaftar · {{ count($posisi) }} shipment aktif dengan titik tracking</p></div></div>
    <div class="panel-body"><div style="margin:-2px">@include('partials.map-explorer', ['mapId' => 'operatorGlobalMap', 'routeData' => $rute, 'positionData' => $posisi])</div></div>
</section>
<section class="panel"><div class="panel-head"><div><h2>Daftar Rute</h2></div></div><div class="table-wrap"><table><thead><tr><th>KODE</th><th>ASAL</th><th>TUJUAN</th><th>JARAK</th><th>ESTIMASI</th></tr></thead><tbody>
@forelse($rute as $r)<tr><td><strong>{{ $r['kode'] }}</strong></td><td>{{ $r['asal']['nama'] }}</td><td>{{ $r['tujuan']['nama'] }}</td><td>{{ $r['jarak'] ? number_format($r['jarak'],0,',','.') . ' km' : '—' }}</td><td>{{ $r['estimasi'] }}</td></tr>
@empty<tr><td colspan="5" class="empty">Belum ada rute dengan koordinat. Administrator dapat menambahkan rute.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
