@extends('layouts.app')
@section('title', 'Riwayat Perjalanan | CargoTrace')
@section('content')
@use('App\Support\Label')
<header class="page-head"><div><h1>Riwayat Perjalanan</h1><p class="subtitle">Catatan perjalanan seluruh pengiriman Anda, diurutkan dari yang terbaru.</p></div></header>
<section class="panel"><div class="panel-body">
<div class="timeline">
@forelse($events as $e)<div class="tl-item {{ $e->isException() ? 'exc' : '' }}"><h4>@if($e->isException())<span class="badge bad">KENDALA</span> {{ Label::statusKendala($e->status) }}@else<span class="badge">PELACAKAN</span> {{ Label::status($e->status) }}@endif · {{ $e->lokasi }}</h4><p>
<a href="{{ route('customer.pengiriman.show',$e->pengiriman_id) }}" style="color:var(--link);font-weight:600">{{ $e->pengiriman?->nomor_resi }}</a> · {{ $e->waktu_kejadian?->format('d M Y H:i') }}{{ $e->keterangan ? ' — '.$e->keterangan : '' }}</p></div>
@empty<div class="empty">Belum ada riwayat perjalanan.</div>@endforelse
</div></div><div class="pagination">{{ $events->links() }}</div></section>
@endsection
