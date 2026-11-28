@extends('layouts.app')
@section('title', 'Manajemen Kendala | CargoTrace')
@section('content')
@use('App\Support\Label')
<header class="page-head"><div><h1>Manajemen Kendala</h1><p class="subtitle">Tangani keterlambatan dan kendala pengiriman. Kendala baru dicatat dari halaman detail pengiriman.</p></div></header>
<section class="panel"><div class="panel-head"><div><h2>Daftar Kendala</h2><p>{{ $kendala->total() }} kendala</p></div>
<form class="search" method="GET"><select name="status"><option value="">Semua status</option>@foreach(['OPEN','INVESTIGATING','RESOLVED'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ Label::statusKendala($s) }}</option>@endforeach</select><button class="btn" type="submit">Filter</button></form></div>
<div class="table-wrap"><table><thead><tr><th>RESI</th><th>JENIS</th><th>TINGKAT</th><th>KETERANGAN</th><th>TERDETEKSI</th><th>STATUS</th><th>UBAH</th></tr></thead><tbody>
@forelse($kendala as $x)<tr><td>@if($x->shipment)<a href="{{ route('operator.pengiriman.show',$x->shipment) }}"><strong>{{ $x->shipment->nomor_resi }}</strong></a>@endif</td>
<td>{{ Label::jenisKendala($x->jenis) }}</td><td><span class="badge {{ Label::tingkatClass($x->severity) }}">{{ Label::tingkat($x->severity) }}</span></td><td>{{ $x->deskripsi }}</td><td>{{ $x->detected_at?->format('d M Y H:i') }}</td>
<td><span class="badge {{ Label::statusKendalaClass($x->status) }}">{{ Label::statusKendala($x->status) }}</span>@if($x->resolved_at)<div class="hint">Selesai {{ $x->resolved_at->format('d M Y H:i') }}</div>@endif</td>
<td><form method="POST" action="{{ route('exceptions.update',$x) }}" class="search">@csrf @method('PATCH')<select name="status">@foreach(['OPEN','INVESTIGATING','RESOLVED'] as $s)<option value="{{ $s }}" @selected($x->status===$s)>{{ Label::statusKendala($s) }}</option>@endforeach</select><button class="btn sm" type="submit">Simpan</button></form></td></tr>
@empty<tr><td colspan="7" class="empty">Belum ada kendala.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $kendala->links() }}</div></section>
@endsection
