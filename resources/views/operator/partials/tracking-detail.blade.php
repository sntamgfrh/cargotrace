{{-- Ringkasan, ETA, peta, dan timeline. Variabel: $pengiriman, $eta, $mapPoints, $mapId --}}
@use('App\Support\Label')
<div class="grid-2">
    <section class="panel">
        <div class="panel-head"><div><h2>{{ $pengiriman->nomor_resi }}</h2><p>{{ $pengiriman->kota_asal }} → {{ $pengiriman->kota_tujuan }}</p></div>
            <span class="badge {{ Label::statusClass($pengiriman->status) }}">{{ Label::status($pengiriman->status) }}</span></div>
        <div class="panel-body">
            <div class="kv">
                <div><span>LOKASI TERAKHIR</span><b>{{ $pengiriman->riwayat->where('jenis_event', 'status_update')->sortByDesc('waktu_kejadian')->first()?->lokasi ?? '-' }}</b></div>
                <div><span>PERKIRAAN WAKTU TIBA TERBARU</span><b>{{ ($pengiriman->estimated_arrival ?? $pengiriman->perkiraan_tiba)?->format('d M Y H:i') ?? '-' }}</b></div>
                <div><span>TARGET TIBA</span><b>{{ $pengiriman->perkiraan_tiba?->format('d M Y H:i') ?? '-' }}</b></div>
                <div><span>STATUS KETERLAMBATAN</span><b>
                    @if($eta['is_delayed'])
                        <span class="badge {{ Label::tingkatClass($eta['severity']) ?: 'warn' }}">Terlambat {{ $eta['delay_hours'] }} jam · {{ Label::tingkat($eta['severity']) }}</span>
                    @else <span class="badge ok">Tepat Waktu</span> @endif
                </b></div>
                <div><span>NAMA PENERIMA</span><b>{{ $pengiriman->nama_penerima }}</b></div>
                <div><span>JENIS BARANG</span><b>{{ $pengiriman->jenis_barang ?? $pengiriman->deskripsi_paket }}</b></div>
            </div>
            @if($eta['is_delayed'])
                <p class="hint" style="margin-top:14px">Alasan keterlambatan: {{ $eta['delay_reason'] }} Durasi {{ number_format($eta['delay_hours'], 2, ',', '.') }} jam; tingkat rendah ≤ {{ $eta['severity_thresholds']['low_max_hours'] }} jam, sedang ≤ {{ $eta['severity_thresholds']['medium_max_hours'] }} jam, selebihnya tinggi. Ambang keterlambatan pengiriman {{ $eta['delay_threshold_hours'] }} jam{{ $eta['threshold_exceeded'] ? ' (terlampaui)' : ' (belum terlampaui)' }}.</p>
            @endif
        </div>
    </section>
    <section class="panel">
        <div class="panel-head"><div><h2>Peta Rute</h2><p>Lokasi asal, titik pelacakan, dan tujuan</p></div></div>
        <div class="panel-body"><div id="{{ $mapId }}" class="map"></div>
            @if(count($mapPoints) === 0)<p class="hint" style="margin-top:10px">Koordinat lokasi pengiriman ini belum tersedia.</p>@endif</div>
    </section>
</div>
@include('partials.leaflet', ['mapId' => $mapId, 'mapPoints' => $mapPoints])
<section class="panel">
    <div class="panel-head"><div><h2>Riwayat Perjalanan</h2><p>Diurutkan berdasarkan waktu kejadian</p></div></div>
    <div class="panel-body">
        @php
            $timeline = collect($pengiriman->riwayat)->reject(fn ($event) => $event->jenis_event === 'exception')->map(fn ($event) => [
                'type' => 'tracking', 'at' => $event->waktu_kejadian, 'event' => $event,
            ])->concat(collect($pengiriman->exceptions ?? [])->map(fn ($exception) => [
                'type' => 'exception', 'at' => $exception->detected_at, 'event' => $exception,
            ]))->sortBy(fn ($item) => $item['at']?->timestamp ?? 0)->values();
        @endphp
        <div class="timeline">
            @forelse($timeline as $item)
                @if($item['type'] === 'tracking')
                    @php($event = $item['event'])
                    <div class="tl-item">
                        <h4><span class="badge">PELACAKAN</span> {{ Label::status($event->status) }} · {{ $event->lokasi }}</h4>
                        <p>{{ $event->waktu_kejadian?->format('d M Y H:i') }}{{ $event->keterangan ? ' — '.$event->keterangan : '' }}</p>
                    </div>
                @else
                    @php($exception = $item['event'])
                    <div class="tl-item exc">
                        <h4><span class="badge bad">KENDALA</span> {{ Label::jenisKendala($exception->jenis) }} · {{ Label::tingkat($exception->severity) }}</h4>
                        <p>{{ $exception->detected_at?->format('d M Y H:i') }} — {{ $exception->deskripsi }} · {{ Label::statusKendala($exception->status) }}</p>
                    </div>
                @endif
            @empty <div class="empty">Belum ada riwayat perjalanan atau kendala.</div> @endforelse
        </div>
    </div>
</section>
