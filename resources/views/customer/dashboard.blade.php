@extends('layouts.app')

@section('title', 'Dasbor Customer | CargoTrace')

@section('content')
@use('App\Support\Label')

@php
    $customer = auth()->user();
    $customerInitial = mb_strtoupper(mb_substr($customer->name ?? 'C', 0, 1));
    $customerAvatarUrl = $customer->avatar_path
        ? asset('storage/' . ltrim($customer->avatar_path, '/'))
        : null;
    $latestShipment = $pengiriman->first();
@endphp

<style>
    .ct-customer { --ct-ink:#142747; --ct-blue:#2463eb; --ct-muted:#71819b; color:var(--ct-ink); }
    .ct-customer .ct-hero { position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between; gap:22px; min-height:225px; padding:30px 34px; border-radius:23px; color:#fff; background:linear-gradient(90deg,rgba(5,35,86,.94) 0%,rgba(9,59,126,.78) 43%,rgba(12,65,128,.12) 100%),url('{{ asset('images/cargotrace-harbor.png') }}') center 54%/cover no-repeat; box-shadow:0 12px 30px rgba(38,99,190,.16); }
    .ct-customer .ct-hero:before { content:"";position:absolute;inset:0;background:linear-gradient(0deg,rgba(4,26,65,.18),transparent 65%);pointer-events:none; }
    .ct-customer .ct-hero-copy { position:relative;z-index:2;max-width:560px; }
    .ct-customer .ct-eyebrow { font-size:10px;font-weight:900;letter-spacing:1.7px;color:#b9dcff;margin-bottom:9px; }
    .ct-customer .ct-hero h1 { margin:0 0 8px;font-size:clamp(23px,3vw,34px);font-weight:850;letter-spacing:-.8px;color:#fff; }
    .ct-customer .ct-hero p { margin:0;color:#e0efff;font-size:13px;line-height:1.65; }
    .ct-customer .ct-hero-art { display:none!important; }
    .ct-customer .ct-primary { display:inline-flex;align-items:center;gap:9px;margin-top:17px;padding:11px 17px;border-radius:12px;background:#fff;color:#1649a5!important;font-size:12px;font-weight:800;box-shadow:0 7px 16px rgba(0,0,0,.18); }
    .ct-customer .ct-profile { display:flex;align-items:center;gap:12px;margin-bottom:18px; }
    .ct-customer .ct-avatar { width:54px;height:54px;border-radius:50%;object-fit:cover;border:3px solid white;box-shadow:0 5px 15px #173e7822;background:#dceaff;display:grid;place-items:center;color:#2056b5;font-size:21px;font-weight:800; }
    .ct-customer .ct-stats { display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin:17px 0; }
    .ct-customer .ct-stat { display:flex;align-items:center;gap:13px;padding:17px 16px;border:1px solid #e6edf7;border-radius:17px;background:var(--panel,#fff);box-shadow:0 5px 18px rgba(24,55,99,.045);min-width:0; }
    .ct-customer .ct-stat-icon { width:43px;height:43px;flex:0 0 43px;display:grid;place-items:center;border-radius:14px;background:#e8f0ff;color:#2563eb;font-size:21px; }
    .ct-customer .ct-stat:nth-child(2) .ct-stat-icon{background:#e4f8ef;color:#15945c}.ct-customer .ct-stat:nth-child(3) .ct-stat-icon{background:#fff2df;color:#e68b18}.ct-customer .ct-stat:nth-child(4) .ct-stat-icon{background:#f1eaff;color:#8654db}
    .ct-customer .ct-stat-label { color:var(--ct-muted);font-size:10px;font-weight:700;line-height:1.4; }
    .ct-customer .ct-stat-number { margin-top:3px;font-size:25px;font-weight:850;line-height:1.1;color:#142747; }
    .ct-customer .ct-columns { display:grid;grid-template-columns:minmax(0,1.55fr) minmax(280px,1fr);gap:15px;margin-bottom:15px; }
    .ct-customer .ct-panel { min-width:0;border:1px solid #e6edf7;border-radius:19px;background:var(--panel,#fff);box-shadow:0 6px 22px rgba(24,55,99,.045);overflow:hidden; }
    .ct-customer .ct-panel-head { display:flex;align-items:center;justify-content:space-between;gap:12px;padding:17px 19px;border-bottom:1px solid #edf1f7; }
    .ct-customer .ct-panel-head h2 { margin:0;font-size:15px;font-weight:850;color:#172b4b; }
    .ct-customer .ct-panel-head p { margin:4px 0 0;color:var(--ct-muted);font-size:10px; }
    .ct-customer .ct-link { color:#2862d5;font-size:11px;font-weight:800;white-space:nowrap; }
    .ct-customer .ct-map { position:relative;min-height:230px;margin:14px;border-radius:15px;overflow:hidden;background:radial-gradient(ellipse at 22% 35%,#fff 0 2%,transparent 2.5%),radial-gradient(ellipse at 70% 65%,#fff 0 2%,transparent 2.5%),linear-gradient(135deg,#e9f3ff,#c9e1ff 55%,#e7f2ff); }
    .ct-customer .ct-map:before { content:"";position:absolute;inset:0;opacity:.45;background-image:linear-gradient(25deg,transparent 47%,#fff 48%,#fff 49%,transparent 50%),linear-gradient(145deg,transparent 47%,#fff 48%,#fff 49%,transparent 50%);background-size:90px 70px,120px 95px; }
    .ct-customer .ct-route { position:absolute;left:18%;top:58%;width:65%;height:2px;border-top:3px dashed #3478e8;transform:rotate(-13deg); }
    .ct-customer .ct-pin { position:absolute;display:grid;place-items:center;width:35px;height:35px;border:3px solid white;border-radius:50%;background:#2563eb;color:#fff;box-shadow:0 4px 13px #1d4ed855;font-size:15px; }
    .ct-customer .ct-pin.start{left:15%;top:57%}.ct-customer .ct-pin.end{right:14%;top:30%;background:#0e9f75}
    .ct-customer .ct-map-note { position:absolute;right:15px;bottom:14px;padding:9px 12px;border-radius:11px;background:#ffffffed;color:#1b355b;font-size:10px;font-weight:800;box-shadow:0 4px 12px #23456a18; }
    .ct-customer .ct-shipment-body { padding:17px 19px; }
    .ct-customer .ct-resi { font-size:17px;font-weight:900;letter-spacing:.1px;overflow-wrap:anywhere; }
    .ct-customer .ct-route-text { margin:9px 0 17px;color:#5b6e89;font-size:11px; }
    .ct-customer .ct-steps { display:grid;grid-template-columns:repeat(4,1fr);gap:4px;position:relative;margin:15px 0 8px; }
    .ct-customer .ct-step { position:relative;text-align:center;color:#7b8ba3;font-size:9px;font-weight:700; }
    .ct-customer .ct-step:before { content:"";display:block;width:13px;height:13px;margin:0 auto 8px;border-radius:50%;border:3px solid #d8e1ee;background:#fff;position:relative;z-index:1; }
    .ct-customer .ct-step.done:before { border-color:#2870ed;background:#2870ed;box-shadow:inset 0 0 0 3px white; }
    .ct-customer .ct-step:not(:last-child):after { content:"";position:absolute;height:2px;background:#dce5f2;left:calc(50% + 9px);right:calc(-50% + 9px);top:6px; }
    .ct-customer .ct-step.done:not(:last-child):after { background:#2870ed; }
    .ct-customer .ct-empty { padding:24px;text-align:center;color:var(--ct-muted);font-size:12px; }
    .ct-customer .ct-table-wrap { overflow:auto;padding:0 14px 13px; }
    .ct-customer table { width:100%;border-collapse:collapse;min-width:480px; }
    .ct-customer th { padding:12px 10px;background:#f3f7fd;color:#71819b;text-align:left;font-size:9px;letter-spacing:.5px; }
    .ct-customer td { padding:13px 10px;border-bottom:1px solid #edf1f7;color:#334966;font-size:11px; }
    .ct-customer tr:last-child td{border-bottom:0}.ct-customer td a{color:#225ac4;font-weight:800}
    .ct-customer .ct-notice { padding:13px 17px;border-bottom:1px solid #edf1f7; }.ct-customer .ct-notice:last-child{border-bottom:0}
    .ct-customer .ct-notice strong{display:block;color:#243957;font-size:11px}.ct-customer .ct-notice p{margin:5px 0 0;color:#71819b;font-size:10px;line-height:1.5}
    .ct-customer .ct-world-weather { display:grid;grid-template-columns:minmax(0,1.7fr) minmax(250px,1fr);gap:14px;margin:15px 0 17px; }
    .ct-customer .ct-clock-panel,.ct-customer .ct-weather-panel { border:1px solid #e6edf7;border-radius:18px;background:var(--panel,#fff);box-shadow:0 6px 22px rgba(24,55,99,.045);padding:16px 18px;min-width:0; }
    .ct-customer .ct-widget-heading { display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:13px; }
    .ct-customer .ct-widget-heading h2 { margin:0;color:#172b4b;font-size:14px;font-weight:850; }
    .ct-customer .ct-widget-sub { margin-top:4px;color:var(--ct-muted);font-size:10px; }
    .ct-customer .ct-clock-controls { display:grid;grid-template-columns:minmax(0,1.5fr) minmax(150px,.8fr);gap:7px 10px;align-items:center; }
    .ct-customer .ct-clock-label { color:#58708f;font-size:10px;font-weight:800; }
    .ct-customer .ct-clock-select { width:100%;min-width:0;padding:10px 12px;border:1px solid #dce6f4;border-radius:11px;background:#f8fbff;color:#1b355b;font-size:11px;outline:none; }
    .ct-customer .ct-clock-select:focus { border-color:#4381e8;box-shadow:0 0 0 3px #4381e81c; }
    .ct-customer .ct-clock-display { margin-top:13px;padding:15px 16px;border-radius:14px;background:linear-gradient(135deg,#eff6ff,#e1edff);text-align:center; }
    .ct-customer .ct-clock-time { color:#16345e;font-size:clamp(29px,4vw,40px);font-weight:900;font-variant-numeric:tabular-nums;letter-spacing:-1px;white-space:nowrap; }
    .ct-customer .ct-clock-date { margin-top:5px;color:#58708f;font-size:11px;font-weight:700; }
    .ct-customer .ct-clock-zone { margin:7px 0 0;color:#71819b;font-size:10px; }
    .ct-customer .ct-weather-main { display:flex;align-items:center;gap:13px;min-height:75px; }
    .ct-customer .ct-weather-icon { width:58px;height:58px;display:grid;place-items:center;border-radius:17px;background:linear-gradient(145deg,#e6f4ff,#d7e8ff);font-size:31px; }
    .ct-customer .ct-weather-temp { color:#16345e;font-size:29px;font-weight:900;line-height:1; }
    .ct-customer .ct-weather-desc { margin-top:6px;color:#58708f;font-size:11px;font-weight:700; }
    .ct-customer .ct-weather-meta { display:flex;justify-content:space-between;gap:8px;margin-top:10px;padding-top:10px;border-top:1px solid #edf1f7;color:#71819b;font-size:9px; }
    .ct-customer .ct-weather-location { color:#2862d5;font-size:10px;font-weight:800; }
    @media(max-width:900px){.ct-customer .ct-world-weather{grid-template-columns:1fr}.ct-customer .ct-clock-controls{grid-template-columns:1fr}.ct-customer .ct-clock-label{margin-top:4px}}
    @media(max-width:900px){.ct-customer .ct-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.ct-customer .ct-columns{grid-template-columns:1fr}}
    @media(max-width:560px){.ct-customer .ct-hero{padding:22px;min-height:185px;background-position:58% center}.ct-customer .ct-clock-controls{grid-template-columns:1fr}.ct-customer .ct-stats{gap:8px}.ct-customer .ct-stat{padding:12px 10px;gap:8px}.ct-customer .ct-stat-icon{width:35px;height:35px;flex-basis:35px;font-size:17px}.ct-customer .ct-stat-number{font-size:21px}.ct-customer .ct-panel-head{padding:14px}}
</style>

<div class="ct-customer">
    <section class="ct-hero">
        <div class="ct-hero-copy">
            <div class="ct-eyebrow">CARGOTRACE · GLOBAL LOGISTICS</div>
            <div class="ct-profile">
                @if ($customerAvatarUrl)
                    <img class="ct-avatar" src="{{ $customerAvatarUrl }}" alt="Foto profil {{ $customer->name }}" onerror="this.style.display='none';">
                @else
                    <span class="ct-avatar">{{ $customerInitial }}</span>
                @endif
                <div>
                    <h1>Halo, {{ $customer->name }}! 👋</h1>
                    <p>Kelola dan pantau perjalanan paket Anda dalam satu tempat.</p>
                </div>
            </div>
            <a class="ct-primary" href="{{ route('customer.pelacakan') }}">⌕ &nbsp; Lacak Pengiriman <span>→</span></a>
        </div>
    </section>

    <section class="ct-world-weather" aria-label="Jam dunia dan cuaca">
        <div class="ct-clock-panel">
            <div class="ct-widget-heading"><div><h2>🌐 Jam Dunia</h2><div class="ct-widget-sub">Pilih kota dan format waktu seperti pada Dashboard Admin.</div></div><span class="ct-widget-sub">LIVE</span></div>
            <div class="ct-clock-controls">
                <label class="ct-clock-label" for="ctTimezoneSelect">Pilih kota / zona waktu</label>
                <select id="ctTimezoneSelect" class="ct-clock-select">
                    <option value="Asia/Jakarta">🇮🇩 Jakarta, Indonesia</option>
                    <option value="Asia/Makassar">🇮🇩 Makassar, Indonesia</option>
                    <option value="Asia/Jayapura">🇮🇩 Jayapura, Indonesia</option>
                    <option value="Asia/Singapore">🇸🇬 Singapura</option>
                    <option value="Asia/Kuala_Lumpur">🇲🇾 Kuala Lumpur, Malaysia</option>
                    <option value="Asia/Bangkok">🇹🇭 Bangkok, Thailand</option>
                    <option value="Asia/Tokyo">🇯🇵 Tokyo, Jepang</option>
                    <option value="Asia/Seoul">🇰🇷 Seoul, Korea Selatan</option>
                    <option value="Asia/Shanghai">🇨🇳 Shanghai, Tiongkok</option>
                    <option value="Asia/Dubai">🇦🇪 Dubai, Uni Emirat Arab</option>
                    <option value="Europe/London">🇬🇧 London, Inggris</option>
                    <option value="Europe/Paris">🇫🇷 Paris, Prancis</option>
                    <option value="Europe/Berlin">🇩🇪 Berlin, Jerman</option>
                    <option value="Africa/Cairo">🇪🇬 Kairo, Mesir</option>
                    <option value="America/New_York">🇺🇸 New York, Amerika Serikat</option>
                    <option value="America/Los_Angeles">🇺🇸 Los Angeles, Amerika Serikat</option>
                    <option value="America/Sao_Paulo">🇧🇷 Sao Paulo, Brasil</option>
                    <option value="Australia/Sydney">🇦🇺 Sydney, Australia</option>
                </select>
                <label class="ct-clock-label" for="ctTimeFormat">Format waktu</label>
                <select id="ctTimeFormat" class="ct-clock-select ct-clock-format">
                    <option value="24">24 jam (13:45:08)</option>
                    <option value="12">12 jam (01:45:08 PM)</option>
                </select>
            </div>
            <div class="ct-clock-display">
                <div class="ct-clock-time" id="ctWorldClockTime">--:--:--</div>
                <div class="ct-clock-date" id="ctWorldClockDate">Memuat tanggal…</div>
                <p class="ct-clock-zone" id="ctWorldClockZone">Zona waktu: Asia/Jakarta</p>
            </div>
        </div>
        <div class="ct-weather-panel">
            <div class="ct-widget-heading"><div><h2>☀️ Cuaca Saat Ini</h2><div class="ct-widget-sub">Informasi cuaca terkini</div></div><span class="ct-weather-location" id="ctWeatherLocation">Mendeteksi lokasi…</span></div>
            <div class="ct-weather-main"><div class="ct-weather-icon" id="ctWeatherIcon">🌤️</div><div><div class="ct-weather-temp" id="ctWeatherTemp">--°C</div><div class="ct-weather-desc" id="ctWeatherDesc">Mengambil data cuaca…</div></div></div>
            <div class="ct-weather-meta"><span id="ctWeatherWind">Angin: -- km/j</span><span id="ctWeatherUpdated">Open-Meteo</span></div>
        </div>
    </section>

    <section class="ct-stats" aria-label="Ringkasan pengiriman">
        <div class="ct-stat"><div class="ct-stat-icon">▣</div><div><div class="ct-stat-label">Total Pengiriman</div><div class="ct-stat-number">{{ $stat['total'] }}</div></div></div>
        <div class="ct-stat"><div class="ct-stat-icon">↗</div><div><div class="ct-stat-label">Dalam Perjalanan</div><div class="ct-stat-number">{{ $stat['perjalanan'] }}</div></div></div>
        <div class="ct-stat"><div class="ct-stat-icon">✓</div><div><div class="ct-stat-label">Terkirim</div><div class="ct-stat-number">{{ $stat['terkirim'] }}</div></div></div>
        <div class="ct-stat"><div class="ct-stat-icon">!</div><div><div class="ct-stat-label">Kendala Aktif</div><div class="ct-stat-number">{{ $stat['kendala'] }}</div></div></div>
    </section>

    <div class="ct-columns">
        <section class="ct-panel">
            <div class="ct-panel-head"><div><h2>🌍 Peta Pelacakan</h2><p>Ringkasan visual perjalanan pengiriman Anda</p></div><a class="ct-link" href="{{ route('customer.pelacakan') }}">Buka pelacakan →</a></div>
            <div class="ct-map" role="img" aria-label="Ilustrasi peta rute pengiriman"><div class="ct-route"></div><span class="ct-pin start">📦</span><span class="ct-pin end">⌖</span><div class="ct-map-note">🚚 Pantau perjalanan paket</div></div>
        </section>
        <section class="ct-panel">
            <div class="ct-panel-head"><div><h2>📦 Pengiriman Terbaru</h2><p>Informasi paket terakhir Anda</p></div></div>
            @if($latestShipment)
                <div class="ct-shipment-body">
                    <div class="ct-resi">{{ $latestShipment->nomor_resi }}</div>
                    <div class="ct-route-text">Tujuan: <strong>{{ $latestShipment->kota_tujuan }}</strong></div>
                    <span class="badge {{ Label::statusClass($latestShipment->status) }}">{{ Label::status($latestShipment->status) }}</span>
                    <div class="ct-steps"><div class="ct-step done">Dibuat</div><div class="ct-step {{ in_array($latestShipment->status, ['dalam_perjalanan','terkirim','selesai']) ? 'done' : '' }}">Diproses</div><div class="ct-step {{ in_array($latestShipment->status, ['terkirim','selesai']) ? 'done' : '' }}">Tiba</div><div class="ct-step {{ in_array($latestShipment->status, ['terkirim','selesai']) ? 'done' : '' }}">Selesai</div></div>
                    <a class="ct-link" href="{{ route('customer.pengiriman.show', $latestShipment->id) }}">Lihat detail pengiriman →</a>
                </div>
            @else
                <div class="ct-empty">Belum ada pengiriman. Pesanan Anda akan tampil di sini.</div>
            @endif
        </section>
    </div>

    <div class="ct-columns">
        <section class="ct-panel">
            <div class="ct-panel-head"><div><h2>🕘 Riwayat Pengiriman</h2><p>Daftar pengiriman terbaru</p></div><a class="ct-link" href="{{ route('customer.pengiriman.index') }}">Lihat semua →</a></div>
            <div class="ct-table-wrap"><table><thead><tr><th>NOMOR RESI</th><th>TUJUAN</th><th>STATUS</th></tr></thead><tbody>
                @forelse($pengiriman as $p)
                    <tr><td><a href="{{ route('customer.pengiriman.show', $p->id) }}">{{ $p->nomor_resi }}</a></td><td>{{ $p->kota_tujuan }}</td><td><span class="badge {{ Label::statusClass($p->status) }}">{{ Label::status($p->status) }}</span></td></tr>
                @empty
                    <tr><td colspan="3" class="ct-empty">Belum ada pengiriman.</td></tr>
                @endforelse
            </tbody></table></div>
        </section>
        <section class="ct-panel">
            <div class="ct-panel-head"><div><h2>🔔 Notifikasi</h2><p>{{ $belumDibaca }} belum dibaca</p></div></div>
            @forelse($notifications as $n)
                <div class="ct-notice"><strong>{{ $n->data['title'] ?? 'Pemberitahuan' }}</strong><p>{{ $n->data['message'] ?? '' }} · {{ $n->created_at?->diffForHumans() }}</p></div>
            @empty
                <div class="ct-empty">Belum ada notifikasi baru.</div>
            @endforelse
        </section>
    </div>
</div>

<script>
(function () {
    // Jam dunia customer mengikuti pola Dashboard Admin: kota/zona waktu dan format jam dapat dipilih.
    const worldTimezone = document.getElementById('ctTimezoneSelect');
    const worldTimeFormat = document.getElementById('ctTimeFormat');
    const worldClockTime = document.getElementById('ctWorldClockTime');
    const worldClockDate = document.getElementById('ctWorldClockDate');
    const worldClockZone = document.getElementById('ctWorldClockZone');
    function updateWorldClock() {
        if (!worldTimezone || !worldTimeFormat || !worldClockTime) return;
        const zone = worldTimezone.value;
        const now = new Date();
        try {
            worldClockTime.textContent = new Intl.DateTimeFormat('id-ID', {
                timeZone: zone, hour: '2-digit', minute: '2-digit', second: '2-digit',
                hour12: worldTimeFormat.value === '12'
            }).format(now);
            worldClockDate.textContent = new Intl.DateTimeFormat('id-ID', {
                timeZone: zone, weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            }).format(now);
            worldClockZone.textContent = 'Zona waktu: ' + zone.replaceAll('_', ' ');
        } catch (error) {
            worldClockTime.textContent = '--:--:--';
            worldClockDate.textContent = 'Zona waktu tidak dapat dimuat.';
        }
    }
    if (worldTimezone) worldTimezone.addEventListener('change', updateWorldClock);
    if (worldTimeFormat) worldTimeFormat.addEventListener('change', updateWorldClock);
    updateWorldClock();
    window.setInterval(updateWorldClock, 1000);

    const weatherCodes = {
        0:['Cerah','☀️'],1:['Cerah berawan','🌤️'],2:['Berawan sebagian','⛅'],3:['Berawan','☁️'],
        45:['Berkabut','🌫️'],48:['Kabut tebal','🌫️'],51:['Gerimis ringan','🌦️'],53:['Gerimis','🌦️'],55:['Gerimis lebat','🌧️'],
        61:['Hujan ringan','🌦️'],63:['Hujan','🌧️'],65:['Hujan lebat','🌧️'],71:['Salju ringan','🌨️'],73:['Salju','🌨️'],75:['Salju lebat','❄️'],
        80:['Hujan lokal','🌦️'],81:['Hujan sedang','🌧️'],82:['Hujan deras','⛈️'],95:['Badai petir','⛈️'],96:['Badai petir dan hujan es','⛈️'],99:['Badai petir kuat','⛈️']
    };
    const put = (id, value) => { const el = document.getElementById(id); if (el) el.textContent = value; };
    async function loadWeather(latitude, longitude, place) {
        put('ctWeatherLocation', place);
        const url = `https://api.open-meteo.com/v1/forecast?latitude=${latitude}&longitude=${longitude}&current=temperature_2m,relative_humidity_2m,apparent_temperature,is_day,precipitation,weather_code,wind_speed_10m&timezone=auto`;
        try {
            const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) throw new Error('Weather request failed');
            const data = await response.json();
            const current = data.current;
            const info = weatherCodes[current.weather_code] || ['Kondisi cuaca berubah','🌤️'];
            put('ctWeatherIcon', info[1]);
            put('ctWeatherTemp', `${Math.round(current.temperature_2m)}°C`);
            put('ctWeatherDesc', `${info[0]} · Terasa ${Math.round(current.apparent_temperature)}°C`);
            put('ctWeatherWind', `Angin: ${Math.round(current.wind_speed_10m)} km/j`);
            put('ctWeatherUpdated', 'Diperbarui otomatis');
        } catch (error) {
            put('ctWeatherDesc', 'Data cuaca belum tersedia. Coba muat ulang halaman.');
            put('ctWeatherUpdated', 'Koneksi cuaca gagal');
        }
    }
    function detectWeatherLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                position => loadWeather(position.coords.latitude, position.coords.longitude, 'Lokasi Anda'),
                () => loadWeather(5.1801, 97.1507, 'Lhokseumawe'),
                { enableHighAccuracy: false, timeout: 5000, maximumAge: 600000 }
            );
        } else {
            loadWeather(5.1801, 97.1507, 'Lhokseumawe');
        }
    }
    detectWeatherLocation();
})();
</script>

@endsection
