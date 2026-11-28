{{-- CargoTrace global map explorer. Expects: mapId, routeData, positionData. --}}
@php
    $mapId = $mapId ?? 'cargoGlobalMap';
    $routeData = $routeData ?? [];
    $positionData = $positionData ?? [];
@endphp
<style>
.ct-map-shell{position:relative;width:100%;height:540px;min-height:420px;overflow:hidden;border-radius:18px;border:1px solid rgba(126,165,215,.24);background:#0b1728;isolation:isolate}
.ct-map-canvas{position:absolute;inset:0;z-index:1;background:#101d30}
.ct-map-toolbar{position:absolute;z-index:700;top:14px;left:14px;display:flex;gap:8px;flex-wrap:wrap;max-width:calc(100% - 28px)}
.ct-map-toolgroup{display:flex;align-items:center;gap:5px;padding:6px;background:rgba(8,19,35,.82);border:1px solid rgba(170,205,245,.28);border-radius:15px;box-shadow:0 10px 28px rgba(0,0,0,.25);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px)}
.ct-map-tool{display:inline-flex;align-items:center;gap:7px;min-height:37px;padding:8px 11px;border:1px solid transparent;border-radius:11px;background:transparent;color:#dceaff;font:600 10px Inter,Arial,sans-serif;cursor:pointer;transition:transform .18s ease,background .18s ease,border-color .18s ease,box-shadow .18s ease;white-space:nowrap}
.ct-map-tool .ct-map-icon{font-size:16px;line-height:1;filter:drop-shadow(0 2px 4px rgba(0,0,0,.3))}
.ct-map-tool:hover{transform:translateY(-2px);background:rgba(75,145,240,.20);border-color:rgba(130,185,255,.42);box-shadow:0 6px 15px rgba(0,0,0,.2)}
.ct-map-tool.active{background:linear-gradient(135deg,rgba(64,138,255,.4),rgba(31,92,177,.32));border-color:rgba(134,190,255,.72);color:#fff;box-shadow:0 0 18px rgba(62,139,255,.2)}
.ct-map-search{position:absolute;z-index:705;top:70px;left:14px;display:flex;gap:6px;width:min(360px,calc(100% - 28px));padding:7px;background:rgba(8,19,35,.88);border:1px solid rgba(170,205,245,.28);border-radius:12px;backdrop-filter:blur(14px)}.ct-map-search input{min-width:0;flex:1;background:#10233a;color:#e6f1ff;border:1px solid #36516f;border-radius:8px;padding:9px 10px;font:10px Inter,Arial}.ct-map-search button{border:0;border-radius:8px;background:#2869cb;color:#fff;padding:0 12px;font:700 10px Inter,Arial;cursor:pointer}.ct-map-search-status{position:absolute;z-index:705;left:14px;top:122px;color:#e6f1ff;background:rgba(8,19,35,.85);padding:6px 9px;border-radius:8px;font-size:9px;max-width:min(360px,calc(100% - 28px));display:none}.ct-map-search-status.show{display:block}.ct-map-actions{position:absolute;z-index:700;top:14px;right:14px;display:flex;gap:7px}
.ct-map-glass{background:rgba(8,19,35,.84);border:1px solid rgba(170,205,245,.28);border-radius:15px;box-shadow:0 10px 28px rgba(0,0,0,.25);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);color:#e6f1ff}
.ct-map-weather,.ct-map-time{position:absolute;z-index:710;right:14px;top:62px;width:min(320px,calc(100% - 28px));padding:15px;display:none}
.ct-map-weather.show,.ct-map-time.show{display:block;animation:ctMapPop .2s ease-out}
@keyframes ctMapPop{from{opacity:0;transform:translateY(-5px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}
.ct-map-panel-title{font-size:11px;font-weight:800;margin-bottom:10px;display:flex;align-items:center;justify-content:space-between;gap:10px;color:#f5f9ff}
.ct-map-panel-close{width:24px;height:24px;border-radius:8px;border:1px solid #36516f;background:#1b2d45;color:#dceaff;cursor:pointer}
.ct-map-muted{font-size:9px;line-height:1.6;color:#9cb2cd}
.ct-map-clock-list{display:block;margin-top:10px}
.ct-map-time-select{display:block;width:100%;margin-top:10px;padding:10px 11px;border:1px solid #36516f;border-radius:9px;background:#10233a;color:#e6f1ff;font:600 10px Inter,Arial,sans-serif;outline:none}
.ct-map-time-select:focus{border-color:#68a8ff;box-shadow:0 0 0 2px rgba(70,145,255,.18)}
.ct-map-clock{padding:9px 10px;border-radius:10px;background:rgba(33,58,88,.72);border:1px solid rgba(138,177,222,.16)}
.ct-map-clock span{display:block;color:#9bb4d1;font-size:8px;margin-bottom:5px}
.ct-map-clock strong{font-size:13px;letter-spacing:.3px;color:#fff;font-variant-numeric:tabular-nums}
.ct-map-clock small{display:block;color:#98acc5;font-size:8px;margin-top:3px}
.ct-map-weather-result{margin-top:10px;padding:12px;border-radius:11px;background:rgba(35,68,105,.72);border:1px solid rgba(138,177,222,.18);font-size:10px;line-height:1.7;color:#e9f3ff}
.ct-map-footer{position:absolute;z-index:650;left:14px;bottom:13px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;pointer-events:none}
.ct-map-status{padding:7px 10px;border-radius:10px;font-size:9px;color:#e4f0ff;max-width:min(490px,calc(100vw - 330px))}
.ct-map-dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#38d99a;margin-right:6px;box-shadow:0 0 9px #38d99a}
.ct-map-count{padding:7px 10px;border-radius:10px;font-size:9px;color:#cde2ff}
.ct-map-note{margin-top:10px;color:#8295ad;font-size:9px;line-height:1.6}
.ct-map-legend{display:flex;gap:16px;align-items:center;flex-wrap:wrap;padding:12px 2px 0;color:#91a7c1;font-size:9px}
.ct-map-legend b{display:inline-flex;align-items:center;gap:6px;font-weight:600}
.ct-map-legend i{width:8px;height:8px;border-radius:50%;display:inline-block}
.ct-map-shell .leaflet-control-attribution{font-size:8px!important;background:rgba(8,19,35,.78)!important;color:#d9e8fb!important}
.ct-map-shell .leaflet-control-attribution a{color:#93c6ff!important}
.ct-map-shell .leaflet-control-zoom a{background:#11233a!important;color:#dceaff!important;border-color:#2a4565!important}
.ct-map-marker{width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px solid #fff;box-shadow:0 3px 14px rgba(0,0,0,.5);font-size:11px}.ct-map-vehicle{width:38px;height:38px;border-radius:14px;display:flex;align-items:center;justify-content:center;background:rgba(9,25,45,.94);border:2px solid #fff;box-shadow:0 5px 18px rgba(0,0,0,.55);font-size:23px;line-height:1;filter:drop-shadow(0 2px 5px rgba(0,0,0,.35))}
.ct-map-marker.ship{background:#2779e8}.ct-map-marker.current{background:#08a978;animation:ctMapPulse 1.8s infinite}
@keyframes ctMapPulse{0%{box-shadow:0 0 0 0 rgba(18,207,145,.6),0 3px 14px #0008}70%{box-shadow:0 0 0 10px rgba(18,207,145,0),0 3px 14px #0008}100%{box-shadow:0 0 0 0 rgba(18,207,145,0),0 3px 14px #0008}}
@media(max-width:760px){.ct-map-search{top:68px}.ct-map-search-status{top:120px}.ct-map-shell{height:520px;min-height:420px}.ct-map-toolbar{right:12px;left:12px;top:12px}.ct-map-toolgroup{max-width:100%;overflow-x:auto}.ct-map-tool{padding:7px 9px;font-size:9px}.ct-map-tool .ct-map-label{display:none}.ct-map-actions{top:auto;bottom:62px;right:12px}.ct-map-footer{left:10px;bottom:10px}.ct-map-status{max-width:calc(100vw - 105px)}.ct-map-weather,.ct-map-time{right:10px;top:58px}}
</style>
<div class="ct-map-shell" id="{{ $mapId }}-shell">
    <div class="ct-map-toolbar" aria-label="Map layers">
        <div class="ct-map-toolgroup">
            @if($gmapsKey = config('services.google_maps.key'))
            <button type="button" class="ct-map-tool active" data-ct-base="google" title="Google Maps"><span class="ct-map-icon">📍</span><span class="ct-map-label">Google</span></button>
            <button type="button" class="ct-map-tool" data-ct-base="google_sat" title="Google Satellite"><span class="ct-map-icon">🛰️</span><span class="ct-map-label">Google Satelit</span></button>
            @endif
            <button type="button" class="ct-map-tool {{ $gmapsKey ? '' : 'active' }}" data-ct-base="street" title="Street map"><span class="ct-map-icon">🌐</span><span class="ct-map-label">Peta</span></button>
            <button type="button" class="ct-map-tool" data-ct-base="satellite" title="Satellite"><span class="ct-map-icon">🛰️</span><span class="ct-map-label">Satelit</span></button>
            <button type="button" class="ct-map-tool" data-ct-base="terrain" title="Terrain"><span class="ct-map-icon">⛰️</span><span class="ct-map-label">Medan</span></button>
            <button type="button" class="ct-map-tool" data-ct-base="transport" title="Transportation"><span class="ct-map-icon">🚆</span><span class="ct-map-label">Transportasi</span></button>
            <button type="button" class="ct-map-tool active" id="{{ $mapId }}-routes-btn" title="Tampilkan/sembunyikan rute"><span class="ct-map-icon">🧭</span><span class="ct-map-label">Rute</span></button>
        </div>
    </div>
    <form class="ct-map-search" id="{{ $mapId }}-search-form" role="search">
        <input id="{{ $mapId }}-search-input" type="search" placeholder="Cari kota, pelabuhan, bandara, atau negara…" aria-label="Cari lokasi global">
        <button type="submit">Cari Lokasi</button>
    </form>
    <div class="ct-map-search-status" id="{{ $mapId }}-search-status" role="status"></div>
    <div class="ct-map-actions">
        <div class="ct-map-toolgroup">
            <button type="button" class="ct-map-tool" id="{{ $mapId }}-weather-btn" title="Weather radar"><span class="ct-map-icon">🌦️</span><span class="ct-map-label">Cuaca</span></button>
            <button type="button" class="ct-map-tool" id="{{ $mapId }}-time-btn" title="World time"><span class="ct-map-icon">🕒</span><span class="ct-map-label">Waktu</span></button>
        </div>
    </div>
    <div id="{{ $mapId }}-canvas" class="ct-map-canvas" role="application" aria-label="Peta interaktif CargoTrace"></div>
    <section class="ct-map-weather ct-map-glass" id="{{ $mapId }}-weather-panel">
        <div class="ct-map-panel-title"><span>🌦️ Cuaca pada lokasi peta</span><button class="ct-map-panel-close" type="button" data-ct-close="weather">×</button></div>
        <div class="ct-map-muted">Klik titik mana pun di peta untuk memeriksa cuaca saat ini pada koordinat tersebut. Radar hujan dapat diaktifkan dari tombol Cuaca.</div>
        <div class="ct-map-weather-result" id="{{ $mapId }}-weather-result">Belum ada lokasi dipilih.</div>
    </section>
    <section class="ct-map-time ct-map-glass" id="{{ $mapId }}-time-panel">
        <div class="ct-map-panel-title"><span>🕒 Jam dunia</span><button class="ct-map-panel-close" type="button" data-ct-close="time">×</button></div>
        <div class="ct-map-muted">Pilih kota atau zona waktu untuk melihat jam lokalnya. Jam tidak akan menampilkan kota lain secara otomatis.</div>
        <select class="ct-map-time-select" id="{{ $mapId }}-timezone" aria-label="Pilih kota atau zona waktu">
            <option value="">-- Pilih kota / zona waktu --</option>
            <option value="Asia/Jakarta">Jakarta (WIB)</option>
            <option value="Asia/Makassar">Makassar (WITA)</option>
            <option value="Asia/Jayapura">Jayapura (WIT)</option>
            <option value="Asia/Singapore">Singapore</option>
            <option value="Asia/Tokyo">Tokyo</option>
            <option value="Asia/Dubai">Dubai</option>
            <option value="Europe/London">London</option>
            <option value="Europe/Amsterdam">Amsterdam</option>
            <option value="America/New_York">New York</option>
            <option value="Australia/Sydney">Sydney</option>
            <option value="UTC">UTC</option>
        </select>
        <div class="ct-map-clock-list" id="{{ $mapId }}-clocks"><div class="ct-map-muted">Silakan pilih zona waktu terlebih dahulu.</div></div>
    </section>
    <div class="ct-map-footer">
        <div class="ct-map-glass ct-map-status"><span class="ct-map-dot"></span><span id="{{ $mapId }}-status">Peta global siap · data shipment dari database</span></div>
        <div class="ct-map-glass ct-map-count"><strong>{{ count($routeData) }}</strong> rute · <strong>{{ count($positionData) }}</strong> titik tracking</div>
    </div>
</div>
<div class="ct-map-legend">
    <b><i style="background:#2779e8"></i> Asal / tujuan</b>
    <b><i style="background:#08a978"></i> Tracking terakhir</b>
    <b><i style="background:#f5a623"></i> Riwayat tracking</b>
    <b><i style="background:#4388ff"></i> Jalur shipment</b>
    <b>✈️ 🚢 🚚 Ikon moda sesuai armada database</b>
</div>
<p class="ct-map-note">Lokasi shipment bersumber dari koordinat yang tersimpan; bukan GPS fisik real-time. Radar hujan oleh <a href="https://www.rainviewer.com/" target="_blank" rel="noopener noreferrer">RainViewer</a> dan kondisi cuaca lokasi oleh <a href="https://open-meteo.com/" target="_blank" rel="noopener noreferrer">Open-Meteo</a>. Gunakan data ini sebagai konteks operasional, bukan sebagai bukti prediksi keterlambatan.</p>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@if($gmapsKey)
<script src="https://maps.googleapis.com/maps/api/js?key={{ $gmapsKey }}" async defer></script>
<script src="https://unpkg.com/leaflet.gridlayer.googlemutant@0.14.1/dist/Leaflet.GoogleMutant.js"></script>
@endif
<script>
(function () {
    const mapId = @json($mapId);
    const canvasId = mapId + '-canvas';
    const el = document.getElementById(canvasId);
    if (!el || typeof window.L === 'undefined') {
        const status = document.getElementById(mapId + '-status');
        if (status) status.textContent = 'Library peta tidak tersedia. Periksa koneksi internet lalu muat ulang.';
        return;
    }

    const routes = @json($routeData);
    const positions = @json($positionData);
    const map = L.map(el, { zoomControl: false, worldCopyJump: true, preferCanvas: true }).setView([18, 0], 2.4);
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    const street = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    });
    const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxZoom: 19,
        attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community'
    });
    const terrain = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
        maxZoom: 17,
        attribution: 'Map data &copy; OpenStreetMap contributors, SRTM | Map style &copy; <a href="https://opentopomap.org">OpenTopoMap</a>'
    });
    const rail = L.tileLayer('https://tiles.openrailwaymap.org/standard/{z}/{x}/{y}.png', {
        maxZoom: 19,
        opacity: .88,
        attribution: 'Rail data &copy; OpenStreetMap contributors, style &copy; <a href="https://www.openrailwaymap.org">OpenRailwayMap</a>'
    });
    const sea = L.tileLayer('https://tiles.openseamap.org/seamark/{z}/{x}/{y}.png', {
        maxZoom: 18,
        opacity: .85,
        attribution: 'Nautical marks &copy; <a href="https://www.openseamap.org">OpenSeaMap</a>'
    });
    // Google Maps sebagai layer dasar Leaflet (GoogleMutant); hanya aktif bila GOOGLE_MAPS_API_KEY diisi.
    const googleKey = @json((bool) $gmapsKey);
    let googleRoad = null, googleSat = null;
    function googleLayer(type) {
        if (!googleKey || !L.gridLayer || !L.gridLayer.googleMutant || !(window.google && google.maps)) return null;
        return L.gridLayer.googleMutant({ type: type, maxZoom: 20 });
    }
    let activeBase = googleKey ? 'google' : 'street';
    let transportEnabled = false;
    let rainLayer = null;
    let rainEnabled = false;
    let rainTiles = null;
    if (googleKey) {
        // API Google dimuat async; coba lagi sampai siap, lalu fallback ke OpenStreetMap bila gagal.
        let tries = 0;
        (function initGoogle() {
            googleRoad = googleLayer('roadmap');
            if (googleRoad) { googleSat = googleLayer('hybrid'); googleRoad.addTo(map); return; }
            if (++tries < 40) return setTimeout(initGoogle, 250);
            activeBase = 'street'; street.addTo(map);
            document.querySelectorAll('#' + mapId + '-shell [data-ct-base^="google"]').forEach(function (b) { b.remove(); });
            setStatus('Google Maps tidak dapat dimuat (periksa API key/koneksi) · memakai OpenStreetMap');
        })();
    } else {
        street.addTo(map);
    }

    const statusEl = document.getElementById(mapId + '-status');
    function setStatus(message) { if (statusEl) statusEl.textContent = message; }
    function setBase(name) {
        if (googleRoad && map.hasLayer(googleRoad)) map.removeLayer(googleRoad);
        if (googleSat && map.hasLayer(googleSat)) map.removeLayer(googleSat);
        if (activeBase === 'street') map.removeLayer(street);
        if (activeBase === 'satellite') map.removeLayer(satellite);
        if (activeBase === 'terrain') map.removeLayer(terrain);
        if (activeBase === 'transport') {
            map.removeLayer(street);
            if (map.hasLayer(rail)) map.removeLayer(rail);
            if (map.hasLayer(sea)) map.removeLayer(sea);
        }
        activeBase = name;
        if (name === 'google' && googleRoad) googleRoad.addTo(map);
        else if (name === 'google_sat' && googleSat) googleSat.addTo(map);
        else if (name === 'satellite') satellite.addTo(map);
        else if (name === 'terrain') terrain.addTo(map);
        else {
            street.addTo(map);
            if (name === 'transport') {
                rail.addTo(map);
                sea.addTo(map);
            }
        }
        document.querySelectorAll('#' + mapId + '-shell [data-ct-base]').forEach(function (button) {
            button.classList.toggle('active', button.dataset.ctBase === name);
        });
        setStatus(name === 'transport' ? 'Layer transportasi: jalan, jalur kereta, dan tanda navigasi laut' : 'Layer ' + name + ' aktif · peta global');
        if (rainLayer && rainEnabled) rainLayer.bringToFront();
    }
    document.querySelectorAll('#' + mapId + '-shell [data-ct-base]').forEach(function (button) {
        button.addEventListener('click', function () { setBase(button.dataset.ctBase); });
    });


    // Global location search via OpenStreetMap Nominatim geocoding.
    const searchForm = document.getElementById(mapId + '-search-form');
    const searchInput = document.getElementById(mapId + '-search-input');
    const searchStatus = document.getElementById(mapId + '-search-status');
    let searchMarker = null;
    if (searchForm && searchInput) {
        searchForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const query = searchInput.value.trim();
            if (!query) { setStatus('Masukkan nama kota, negara, pelabuhan, atau bandara.'); return; }
            searchStatus.textContent = 'Mencari lokasi global…'; searchStatus.classList.add('show');
            try {
                const response = await fetch('https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&q=' + encodeURIComponent(query), { headers: { 'Accept':'application/json' } });
                if (!response.ok) throw new Error('Layanan pencarian lokasi tidak tersedia.');
                const results = await response.json();
                if (!Array.isArray(results) || !results.length) throw new Error('Lokasi tidak ditemukan. Coba nama kota dan negara.');
                const result = results[0], lat = Number(result.lat), lng = Number(result.lon);
                if (!Number.isFinite(lat) || !Number.isFinite(lng)) throw new Error('Koordinat lokasi tidak valid.');
                map.setView([lat,lng], 9);
                if (searchMarker) map.removeLayer(searchMarker);
                searchMarker = L.marker([lat,lng]).addTo(map).bindPopup('<strong>' + escapeHtml(result.display_name || query) + '</strong>').openPopup();
                searchStatus.textContent = result.display_name || 'Lokasi ditemukan';
                setStatus('Lokasi ditemukan · ' + (result.display_name || query));
            } catch (error) { searchStatus.textContent = error.message || 'Pencarian lokasi gagal.'; }
        });
    }

    function getTransportInfo(type) {
        const key = String(type || '').toLowerCase();
        if (key === 'pesawat' || key.includes('air') || key.includes('udara')) return { icon: '✈️', label: 'Pesawat' };
        if (key === 'kapal_laut' || key.includes('kapal') || key.includes('sea') || key.includes('laut') || key.includes('maritim')) return { icon: '🚢', label: 'Kapal' };
        if (key === 'truk' || key.includes('truck') || key.includes('darat') || key.includes('land')) return { icon: '🚚', label: 'Truk' };
        return { icon: '📦', label: 'Transportasi belum ditentukan' };
    }

    const routePoints = [];
    const routeLayer = L.layerGroup().addTo(map);
    routes.forEach(function (route) {
        if (!route.asal || !route.tujuan) return;
        const start = [Number(route.asal.lat), Number(route.asal.lng)];
        const end = [Number(route.tujuan.lat), Number(route.tujuan.lng)];
        if (!Number.isFinite(start[0]) || !Number.isFinite(start[1]) || !Number.isFinite(end[0]) || !Number.isFinite(end[1])) return;
        routePoints.push(start, end);
        const transport = getTransportInfo(route.transportasi);
        L.polyline([start, end], { color: '#4388ff', weight: 3.5, opacity: .95, dashArray: '7 7' })
            .addTo(routeLayer)
            .bindPopup('<strong>' + escapeHtml(route.kode || 'Shipment') + '</strong><br>' + escapeHtml(route.asal.nama || '') + ' → ' + escapeHtml(route.tujuan.nama || '') + '<br>Moda: ' + transport.label + '<br>Status: ' + escapeHtml(route.status || '-') + '<br>ETA: ' + escapeHtml(route.estimasi || '-'));
        L.circleMarker(start, { radius: 5.5, color: '#ffffff', weight: 1.5, fillColor: '#2779e8', fillOpacity: 1 }).addTo(routeLayer)
            .bindPopup('Asal: ' + escapeHtml(route.asal.nama || route.kode || ''));
        L.circleMarker(end, { radius: 5.5, color: '#ffffff', weight: 1.5, fillColor: '#f15b69', fillOpacity: 1 }).addTo(routeLayer)
            .bindPopup('Tujuan: ' + escapeHtml(route.tujuan.nama || route.kode || ''));

        // Ikon moda ditempatkan di tengah jalur berdasarkan jenis armada dari database.
        const midpoint = [(start[0] + end[0]) / 2, (start[1] + end[1]) / 2];
        const vehicleIcon = L.divIcon({
            className: '',
            html: '<span class="ct-map-vehicle">' + transport.icon + '</span>',
            iconSize: [38, 38],
            iconAnchor: [19, 19]
        });
        L.marker(midpoint, { icon: vehicleIcon, zIndexOffset: 500 }).addTo(routeLayer)
            .bindPopup('<strong>' + escapeHtml(route.kode || 'Pengiriman') + '</strong><br>Moda transportasi: ' + transport.label + '<br>' + escapeHtml(route.asal.nama || '') + ' → ' + escapeHtml(route.tujuan.nama || ''));
    });
    positions.forEach(function (point) {
        const lat = Number(point.lat), lng = Number(point.lng);
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
        routePoints.push([lat, lng]);
        const transport = getTransportInfo(point.transportasi);
        const markerHtml = point.current
            ? '<span class="ct-map-marker current">' + transport.icon + '</span>'
            : '<span class="ct-map-marker" style="background:#f5a623">•</span>';
        const trackingIcon = L.divIcon({ className: '', html: markerHtml, iconSize: [24, 24], iconAnchor: [12, 12] });
        L.marker([lat, lng], { icon: trackingIcon }).addTo(map)
            .bindPopup('<strong>' + escapeHtml(point.resi || 'Tracking') + '</strong><br>Moda: ' + transport.label + '<br>' + escapeHtml(point.status || '-') + '<br>' + escapeHtml(point.lokasi || '-') + '<br>' + escapeHtml(point.waktu || '-') + (point.current ? '<br><b>Posisi terakhir</b>' : '<br>Riwayat perjalanan'));
    });
    const routesButton = document.getElementById(mapId + '-routes-btn');
    let routesVisible = true;
    if (routesButton) routesButton.addEventListener('click', function () {
        routesVisible = !routesVisible;
        if (routesVisible) routeLayer.addTo(map); else map.removeLayer(routeLayer);
        routesButton.classList.toggle('active', routesVisible);
        setStatus(routesVisible ? 'Jalur rute pengiriman ditampilkan' : 'Jalur rute pengiriman disembunyikan');
    });
    if (routePoints.length) {
        map.fitBounds(routePoints, { padding: [55, 55], maxZoom: 6 });
        setStatus(routes.length + ' rute dan ' + positions.length + ' titik tracking berhasil dimuat');
    } else {
        setStatus('Peta aktif. Belum ada data rute dengan koordinat asal dan tujuan yang lengkap.');
    }

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (ch) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[ch];
        });
    }

    const weatherButton = document.getElementById(mapId + '-weather-btn');
    const timeButton = document.getElementById(mapId + '-time-btn');
    const weatherPanel = document.getElementById(mapId + '-weather-panel');
    const timePanel = document.getElementById(mapId + '-time-panel');
    const weatherResult = document.getElementById(mapId + '-weather-result');
    function closePanel(which) {
        const panel = which === 'weather' ? weatherPanel : timePanel;
        const button = which === 'weather' ? weatherButton : timeButton;
        if (panel) panel.classList.remove('show');
        if (button) button.classList.remove('active');
    }
    document.querySelectorAll('#' + mapId + '-shell [data-ct-close]').forEach(function (button) {
        button.addEventListener('click', function () { closePanel(button.dataset.ctClose); });
    });
    weatherButton.addEventListener('click', async function () {
        rainEnabled = !rainEnabled;
        weatherPanel.classList.add('show');
        weatherButton.classList.toggle('active', rainEnabled);
        if (rainEnabled) {
            try {
                if (!rainTiles) {
                    const response = await fetch('https://api.rainviewer.com/public/weather-maps.json', { cache: 'no-store' });
                    if (!response.ok) throw new Error('Layanan radar hujan tidak merespons.');
                    const data = await response.json();
                    const frames = data && data.radar && data.radar.past ? data.radar.past : [];
                    if (!frames.length) throw new Error('Data radar hujan belum tersedia.');
                    const frame = frames[frames.length - 1];
                    rainTiles = data.host + frame.path + '/256/{z}/{x}/{y}/2/1_1.png';
                }
                if (!rainLayer) rainLayer = L.tileLayer(rainTiles, { opacity: .48, maxNativeZoom: 7, maxZoom: 18, attribution: 'Weather radar &copy; <a href="https://www.rainviewer.com/">RainViewer</a>' });
                rainLayer.addTo(map);
                rainLayer.bringToFront();
                setStatus('Radar presipitasi global aktif · RainViewer');
            } catch (error) {
                rainEnabled = false;
                weatherButton.classList.remove('active');
                weatherResult.textContent = error.message || 'Radar hujan gagal dimuat. Cuaca lokasi masih dapat diperiksa dengan klik peta.';
                setStatus('Radar hujan tidak tersedia saat ini');
            }
        } else {
            if (rainLayer && map.hasLayer(rainLayer)) map.removeLayer(rainLayer);
            setStatus('Radar hujan dimatikan');
        }
    });

    const timezoneSelect = document.getElementById(mapId + '-timezone');
    const clocks = document.getElementById(mapId + '-clocks');
    function refreshClocks() {
        if (!clocks || !timezoneSelect) return;
        const zone = timezoneSelect.value;
        clocks.innerHTML = '';
        if (!zone) {
            const hint = document.createElement('div');
            hint.className = 'ct-map-muted';
            hint.textContent = 'Silakan pilih zona waktu terlebih dahulu.';
            clocks.appendChild(hint);
            return;
        }
        const cityName = timezoneSelect.options[timezoneSelect.selectedIndex].text;
        const now = new Date();
        const card = document.createElement('div');
        card.className = 'ct-map-clock';
        const name = document.createElement('span'); name.textContent = cityName;
        const time = document.createElement('strong');
        time.textContent = new Intl.DateTimeFormat('id-ID', { timeZone: zone, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(now);
        const date = document.createElement('small');
        date.textContent = new Intl.DateTimeFormat('id-ID', { timeZone: zone, weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' }).format(now);
        card.append(name, time, date);
        clocks.appendChild(card);
    }
    if (timezoneSelect) timezoneSelect.addEventListener('change', refreshClocks);
    timeButton.addEventListener('click', function () {
        const opening = !timePanel.classList.contains('show');
        timePanel.classList.toggle('show', opening);
        timeButton.classList.toggle('active', opening);
        if (opening) refreshClocks();
    });

    function describeWeather(code) {
        const descriptions = { 0: 'Cerah', 1: 'Cerah berawan', 2: 'Berawan sebagian', 3: 'Mendung', 45: 'Berkabut', 48: 'Kabut tebal', 51: 'Gerimis ringan', 53: 'Gerimis', 55: 'Gerimis lebat', 61: 'Hujan ringan', 63: 'Hujan sedang', 65: 'Hujan lebat', 71: 'Salju ringan', 73: 'Salju sedang', 75: 'Salju lebat', 80: 'Hujan lokal', 81: 'Hujan lokal sedang', 82: 'Hujan lokal lebat', 95: 'Badai petir', 96: 'Badai petir dan hujan es', 99: 'Badai petir kuat' };
        return descriptions[code] || 'Kondisi tidak diketahui';
    }
    let selectedMarker = null;
    map.on('click', async function (event) {
        const lat = event.latlng.lat, lng = event.latlng.lng;
        weatherPanel.classList.add('show');
        weatherButton.classList.add('active');
        weatherResult.textContent = 'Mengambil data cuaca untuk ' + lat.toFixed(3) + ', ' + lng.toFixed(3) + '…';
        if (selectedMarker) map.removeLayer(selectedMarker);
        selectedMarker = L.circleMarker([lat, lng], { radius: 7, color: '#ffffff', weight: 2, fillColor: '#f5a623', fillOpacity: 1 }).addTo(map);
        try {
            const url = 'https://api.open-meteo.com/v1/forecast?latitude=' + encodeURIComponent(lat) + '&longitude=' + encodeURIComponent(lng) + '&current=temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m&timezone=auto';
            const response = await fetch(url);
            if (!response.ok) throw new Error('Layanan cuaca tidak merespons.');
            const data = await response.json();
            const current = data.current || {};
            weatherResult.textContent = [
                'Koordinat: ' + lat.toFixed(3) + ', ' + lng.toFixed(3),
                'Cuaca: ' + describeWeather(current.weather_code),
                'Suhu: ' + (current.temperature_2m ?? '-') + ' °C · Terasa: ' + (current.apparent_temperature ?? '-') + ' °C',
                'Kelembapan: ' + (current.relative_humidity_2m ?? '-') + '% · Angin: ' + (current.wind_speed_10m ?? '-') + ' km/jam',
                'Zona waktu: ' + (data.timezone || 'tidak tersedia'),
                'Waktu lokasi: ' + (current.time || 'tidak tersedia'),
                'Data dari Open-Meteo · bukan prediksi keterlambatan shipment.'
            ].join('\n');
            weatherResult.style.whiteSpace = 'pre-line';
        } catch (error) {
            weatherResult.textContent = (error.message || 'Gagal mengambil cuaca.') + ' Coba kembali setelah beberapa saat.';
        }
    });

    window.setTimeout(function () { map.invalidateSize(); }, 250);
    window.addEventListener('resize', function () { map.invalidateSize(); });
})();
</script>
