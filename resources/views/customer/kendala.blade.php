@extends('layouts.app')
@section('title', 'Informasi Kendala | CargoTrace')
@section('content')
@use('App\Support\Label')
<header class="page-head"><div><h1>Informasi Kendala</h1><p class="subtitle">Jenis kendala, tingkat keparahan, keterangan, dan perkembangan penanganannya.</p></div></header>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>PENGIRIMAN</th><th>JENIS KENDALA</th><th>TINGKAT</th><th>KETERANGAN</th><th>TERDETEKSI</th><th>PENANGANAN</th></tr></thead><tbody>
@forelse($kendala as $x)<tr><td><a href="{{ route('customer.pengiriman.show',$x->shipment_id) }}"><strong>{{ $x->shipment?->nomor_resi }}</strong></a></td><td>{{ Label::jenisKendala($x->jenis) }}</td>
<td><span class="badge {{ Label::tingkatClass($x->severity) }}">{{ Label::tingkat($x->severity) }}</span></td><td>{{ $x->deskripsi }}</td><td>{{ $x->detected_at?->format('d M Y H:i') }}</td>
<td><span class="badge {{ Label::statusKendalaClass($x->status) }}">{{ Label::statusKendala($x->status) }}</span>@if($x->resolved_at)<div class="hint">Selesai {{ $x->resolved_at->format('d M Y H:i') }}</div>@endif</td></tr>
@empty<tr><td colspan="6" class="empty">Tidak ada kendala pada pengiriman Anda.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $kendala->links() }}</div></section>
@endsection
