@extends('layouts.app')
@section('title', 'Dashboard Operasional | CargoTrace')
@section('content')
@use('App\Support\Label')
<header class="page-head"><div><h1>Dashboard Operasional</h1><p class="subtitle">Prioritaskan tindak lanjut pengiriman dan kendala hari ini.</p></div>
    <a class="btn" href="{{ route('operator.pengiriman.create') }}">+ Tambah Pengiriman</a></header>
<div class="stats">
    <div class="stat-card"><div class="lbl">Total Pengiriman</div><div class="num">{{ number_format($stat['total']) }}</div><div class="note">Seluruh shipment yang dapat diakses operator</div></div>
    <div class="stat-card"><div class="lbl">Dalam Perjalanan</div><div class="num">{{ number_format($stat['transit']) }}</div></div>
    <div class="stat-card"><div class="lbl">Terlambat</div><div class="num" style="color:var(--red)">{{ number_format($terlambat) }}</div><div class="note">Berdasarkan ETA dan target tiba</div></div>
    <div class="stat-card"><div class="lbl">Kendala Terbuka</div><div class="num" style="color:var(--orange)">{{ number_format($stat['kendala']) }}</div></div>
</div>


<style>
.op-extra-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:16px;margin:18px 0}
.op-weather,.op-notice{background:var(--panel);border:1px solid var(--border);border-radius:14px;padding:17px}
.op-weather-main{display:flex;align-items:center;gap:16px;margin-top:12px}.op-weather-icon{font-size:38px}.op-weather-temp{font-size:30px;font-weight:800}.op-weather-meta{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-top:14px}.op-weather-meta div{padding:10px;background:var(--panel2);border-radius:9px}.op-weather-meta small{display:block;color:var(--muted);font-size:9px}.op-weather-meta b{display:block;margin-top:4px;font-size:11px}
.op-world-clock{margin-top:12px;padding:13px;background:var(--panel2);border:1px solid var(--border);border-radius:12px}.op-clock-controls{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(130px,.8fr);gap:8px 10px;align-items:center}.op-clock-controls label{font-size:10px;font-weight:800;color:var(--muted)}.op-clock-controls select{width:100%;min-width:0;padding:9px 10px;border:1px solid var(--border);border-radius:9px;background:var(--panel);color:var(--text);font-size:10px}.op-clock-display{margin-top:12px;padding:13px;border-radius:10px;background:linear-gradient(135deg,var(--panel),var(--panel2));text-align:center}.op-clock-time{font-size:clamp(27px,4vw,36px);font-weight:900;font-variant-numeric:tabular-nums;letter-spacing:-1px}.op-clock-date{font-size:10px;color:var(--muted);margin-top:5px}.op-clock-zone{font-size:9px;color:var(--muted);margin-top:6px}
.op-notice-item{padding:10px 0;border-bottom:1px solid var(--border)}.op-notice-item:last-child{border:0}.op-notice-item b{font-size:10px}.op-notice-item p{font-size:10px;color:var(--muted);margin-top:4px;line-height:1.5}.op-notice-item small{font-size:8px;color:var(--muted)}
@media(max-width:900px){.op-extra-grid{grid-template-columns:1fr}.op-weather-meta{grid-template-columns:1fr 1fr}.op-clock-controls{grid-template-columns:1fr}}
</style>
<div class="op-extra-grid">
<section class="op-weather">
  <div class="panel-head" style="padding:0;border:0"><div><h2>Cuaca & Waktu Lokasi</h2><p>Cuaca berdasarkan posisi shipment terbaru</p></div><span class="badge">Open-Meteo</span></div>
  @if($cuaca && isset($cuaca['current']))
    @php $currentWeather=$cuaca['current']; $weatherCodes=[0=>'Cerah',1=>'Cerah sebagian',2=>'Berawan sebagian',3=>'Mendung',45=>'Berkabut',48=>'Kabut tebal',51=>'Gerimis',53=>'Gerimis',55=>'Gerimis lebat',61=>'Hujan ringan',63=>'Hujan sedang',65=>'Hujan lebat',71=>'Salju ringan',73=>'Salju sedang',75=>'Salju lebat',80=>'Hujan lokal',81=>'Hujan lokal',82=>'Hujan lebat',95=>'Badai petir',96=>'Badai petir',99=>'Badai petir kuat']; $weatherCode=(int)($currentWeather['weather_code']??-1); @endphp
    <div class="op-weather-main"><div class="op-weather-icon">{{ in_array($weatherCode,[0,1])?'☀️':(in_array($weatherCode,[2,3])?'☁️':(in_array($weatherCode,[95,96,99])?'⛈️':'🌧️')) }}</div><div><div class="op-weather-temp">{{ $currentWeather['temperature_2m'] ?? '—' }}°C</div><b>{{ $weatherCodes[$weatherCode] ?? 'Kondisi tidak diketahui' }}</b><div class="hint">{{ $cuaca['place'] ?? 'Lokasi shipment' }} · {{ $cuaca['timezone'] ?? 'Zona waktu lokal' }}</div></div></div>
    <div class="op-weather-meta"><div><small>Terasa seperti</small><b>{{ $currentWeather['apparent_temperature'] ?? '—' }}°C</b></div><div><small>Kelembapan</small><b>{{ $currentWeather['relative_humidity_2m'] ?? '—' }}%</b></div><div><small>Kecepatan angin</small><b>{{ $currentWeather['wind_speed_10m'] ?? '—' }} km/jam</b></div></div>
    <p class="hint" style="margin-top:10px">Waktu lokasi: {{ $currentWeather['time'] ?? 'Tidak tersedia' }}. Cuaca hanya informasi operasional, bukan bukti prediksi keterlambatan.</p>
  @else
    <p class="hint" style="margin-top:14px">Data cuaca sementara tidak tersedia. Periksa koneksi internet dan coba muat ulang dashboard.</p>
  @endif
  <div class="op-world-clock" id="operatorWorldClock">
    <div class="panel-head" style="padding:0;border:0;margin-bottom:10px"><div><h2>🌐 Jam Dunia</h2><p>Pilih kota dan format waktu.</p></div><span class="badge">LIVE</span></div>
    <div class="op-clock-controls">
      <label for="opTimezoneSelect">Pilih kota / zona waktu</label>
      <select id="opTimezoneSelect">
        <option value="Asia/Jakarta">🇮🇩 Jakarta, Indonesia</option><option value="Asia/Makassar">🇮🇩 Makassar, Indonesia</option><option value="Asia/Jayapura">🇮🇩 Jayapura, Indonesia</option><option value="Asia/Singapore">🇸🇬 Singapura</option><option value="Asia/Kuala_Lumpur">🇲🇾 Kuala Lumpur, Malaysia</option><option value="Asia/Bangkok">🇹🇭 Bangkok, Thailand</option><option value="Asia/Tokyo">🇯🇵 Tokyo, Jepang</option><option value="Asia/Seoul">🇰🇷 Seoul, Korea Selatan</option><option value="Asia/Shanghai">🇨🇳 Shanghai, Tiongkok</option><option value="Asia/Dubai">🇦🇪 Dubai, Uni Emirat Arab</option><option value="Europe/London">🇬🇧 London, Inggris</option><option value="Europe/Paris">🇫🇷 Paris, Prancis</option><option value="Europe/Berlin">🇩🇪 Berlin, Jerman</option><option value="Africa/Cairo">🇪🇬 Kairo, Mesir</option><option value="America/New_York">🇺🇸 New York, Amerika Serikat</option><option value="America/Los_Angeles">🇺🇸 Los Angeles, Amerika Serikat</option><option value="America/Sao_Paulo">🇧🇷 Sao Paulo, Brasil</option><option value="Australia/Sydney">🇦🇺 Sydney, Australia</option>
      </select>
      <label for="opTimeFormat">Format waktu</label>
      <select id="opTimeFormat"><option value="24">24 jam (13:45:08)</option><option value="12">12 jam (01:45:08 PM)</option></select>
    </div>
    <div class="op-clock-display"><div class="op-clock-time" id="opWorldClockTime">--:--:--</div><div class="op-clock-date" id="opWorldClockDate">Memuat tanggal…</div><div class="op-clock-zone" id="opWorldClockZone">Zona waktu: Asia/Jakarta</div></div>
  </div>
</section>
<section class="op-notice" id="operator-notifications">
  <div class="panel-head" style="padding:0;border:0"><div><h2>Notifikasi Operator</h2><p>{{ $unreadNotifications }} notifikasi belum dibaca</p></div>
    @if($unreadNotifications>0)<form method="POST" action="{{ route('operator.notifications.read') }}">@csrf<button class="btn secondary sm" type="submit">Tandai dibaca</button></form>@endif
  </div>
  @forelse($notifications as $notification)
    @php $noticeData=$notification->data ?? []; @endphp
    <div class="op-notice-item">
      <b>{{ $noticeData['title'] ?? 'Pembaruan CargoTrace' }}</b>
      <p>{{ $noticeData['message'] ?? 'Ada aktivitas pengiriman terbaru.' }}</p>
      @if(!empty($noticeData['url']))
        <a href="{{ $noticeData['url'] }}" style="font-size:9px;font-weight:700">Lihat detail pengiriman →</a>
      @endif
      <small style="display:block;margin-top:4px">{{ $notification->created_at?->diffForHumans() }} · {{ $notification->read_at ? 'Sudah dibaca' : 'Belum dibaca' }}</small>
    </div>
  @empty <p class="hint" style="margin-top:16px">Belum ada notifikasi. Notifikasi akan muncul ketika pengiriman baru dibuat.</p> @endforelse
</section>
</div>
<script>
(function(){const city=document.getElementById('opTimezoneSelect'),format=document.getElementById('opTimeFormat'),time=document.getElementById('opWorldClockTime'),date=document.getElementById('opWorldClockDate'),zoneLabel=document.getElementById('opWorldClockZone');function tick(){if(!city||!format||!time)return;try{time.textContent=new Intl.DateTimeFormat('id-ID',{timeZone:city.value,hour:'2-digit',minute:'2-digit',second:'2-digit',hour12:format.value==='12'}).format(new Date());date.textContent=new Intl.DateTimeFormat('id-ID',{timeZone:city.value,weekday:'long',day:'numeric',month:'long',year:'numeric'}).format(new Date());zoneLabel.textContent='Zona waktu: '+city.value.replaceAll('_',' ')}catch(e){time.textContent='--:--:--';date.textContent='Zona waktu tidak dapat dimuat.'}}if(city)city.addEventListener('change',tick);if(format)format.addEventListener('change',tick);tick();setInterval(tick,1000)})();
</script>

<div class="grid-2">
<section class="panel"><div class="panel-head"><div><h2>Pengiriman Terbaru</h2></div><a class="btn secondary sm" href="{{ route('operator.pengiriman.index') }}">Lihat semua</a></div>
<div class="table-wrap"><table><thead><tr><th>RESI</th><th>RUTE</th><th>STATUS</th></tr></thead><tbody>
@forelse($terbaru as $p)<tr><td><a href="{{ route('operator.pengiriman.show',$p) }}"><strong>{{ $p->nomor_resi }}</strong></a></td><td>{{ $p->kota_asal }} → {{ $p->kota_tujuan }}</td><td><span class="badge {{ Label::statusClass($p->status) }}">{{ Label::status($p->status) }}</span></td></tr>
@empty<tr><td colspan="3" class="empty">Belum ada pengiriman.</td></tr>@endforelse
</tbody></table></div></section>
<section class="panel"><div class="panel-head"><div><h2>Kendala Perlu Tindakan</h2></div><a class="btn secondary sm" href="{{ route('operator.kendala.index') }}">Kelola</a></div>
<div class="table-wrap"><table><thead><tr><th>RESI</th><th>JENIS</th><th>TINGKAT</th></tr></thead><tbody>
@forelse($kendala as $k)<tr><td>{{ $k->shipment?->nomor_resi }}</td><td>{{ Label::jenisKendala($k->jenis) }}</td><td><span class="badge {{ Label::tingkatClass($k->severity) }}">{{ Label::tingkat($k->severity) }}</span></td></tr>
@empty<tr><td colspan="3" class="empty">Tidak ada kendala terbuka.</td></tr>@endforelse
</tbody></table></div></section>
</div>
@endsection
