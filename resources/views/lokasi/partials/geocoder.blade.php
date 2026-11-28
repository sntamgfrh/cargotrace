@php
    $geoLatitude = old('latitude', isset($lokasi) ? $lokasi->latitude : '');
    $geoLongitude = old('longitude', isset($lokasi) ? $lokasi->longitude : '');
@endphp

<div class="form-group full geo-form-group">
    <label for="geo-search">Cari Lokasi Otomatis</label>

    <div class="geo-card">
        <div class="geo-search-row">
            <div class="geo-search-control">
                <input
                    type="search"
                    id="geo-search"
                    class="form-control"
                    placeholder="Contoh: Pelabuhan Tanjung Priok, Jakarta"
                    autocomplete="off"
                    aria-label="Cari nama tempat atau alamat"
                    aria-controls="geo-results"
                    aria-expanded="false"
                >
                <div id="geo-results" class="geo-results" role="listbox" hidden></div>
            </div>
            <button type="button" id="geo-search-button" class="geo-search-button">
                <span aria-hidden="true">⌕</span> Cari Lokasi
            </button>
        </div>

        <p class="geo-help">
            Ketik nama kota, pelabuhan, bandara, gudang, atau alamat. Pilih salah satu hasil untuk mengisi kota, negara, alamat, latitude, dan longitude secara otomatis.
        </p>
        <div id="geo-status" class="geo-status" role="status" aria-live="polite">
            Kamu juga bisa mengeklik peta atau menggeser marker untuk menentukan koordinat secara manual.
        </div>

        <div id="geo-map" class="geo-map" aria-label="Peta pemilihan koordinat lokasi"></div>

        <div class="geo-coordinate-grid">
            <div class="form-group">
                <label for="latitude">Latitude (Garis Lintang)</label>
                <input
                    type="number"
                    step="any"
                    id="latitude"
                    name="latitude"
                    class="form-control"
                    placeholder="Contoh: -6.2088000"
                    value="{{ $geoLatitude }}"
                    inputmode="decimal"
                >
                @error('latitude')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="longitude">Longitude (Garis Bujur)</label>
                <input
                    type="number"
                    step="any"
                    id="longitude"
                    name="longitude"
                    class="form-control"
                    placeholder="Contoh: 106.8456000"
                    value="{{ $geoLongitude }}"
                    inputmode="decimal"
                >
                @error('longitude')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="geo-attribution">
            Pencarian lokasi oleh <a href="https://github.com/komoot/photon" target="_blank" rel="noopener noreferrer">Photon</a> · Peta © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap contributors</a>
        </div>
    </div>
</div>

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""
></script>

<script>
(function () {
    'use strict';

    const mapElement = document.getElementById('geo-map');
    if (!mapElement || mapElement.dataset.initialized === 'true') return;
    mapElement.dataset.initialized = 'true';

    const searchEndpoint = @json(route('geocoding.search'));
    const reverseEndpoint = @json(route('geocoding.reverse'));

    const searchInput = document.getElementById('geo-search');
    const searchButton = document.getElementById('geo-search-button');
    const resultsElement = document.getElementById('geo-results');
    const statusElement = document.getElementById('geo-status');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const nameInput = document.getElementById('nama_lokasi');
    const cityInput = document.getElementById('kota');
    const countryInput = document.getElementById('negara');
    const addressInput = document.getElementById('alamat');

    let map = null;
    let marker = null;
    let debounceTimer = null;
    let searchController = null;
    let reverseController = null;
    let activeFeatures = [];

    function setStatus(message, state) {
        statusElement.textContent = message;
        statusElement.dataset.state = state || 'info';
    }

    function closeResults() {
        resultsElement.hidden = true;
        resultsElement.innerHTML = '';
        searchInput.setAttribute('aria-expanded', 'false');
    }

    function getPlaceName(properties) {
        return properties.name
            || properties.street
            || properties.city
            || properties.town
            || properties.village
            || 'Lokasi terpilih';
    }

    function getCity(properties) {
        return properties.city
            || properties.town
            || properties.village
            || properties.municipality
            || properties.county
            || properties.district
            || '';
    }

    function getAddress(properties) {
        const parts = [
            [properties.housenumber, properties.street].filter(Boolean).join(' '),
            properties.suburb,
            properties.district,
            properties.city || properties.town || properties.village,
            properties.state,
            properties.postcode,
            properties.country
        ].filter(Boolean);

        return [...new Set(parts)].join(', ');
    }

    function setCoordinates(latitude, longitude, zoom, shouldPan) {
        const lat = Number(latitude);
        const lon = Number(longitude);

        if (!Number.isFinite(lat) || !Number.isFinite(lon)
            || Math.abs(lat) > 90 || Math.abs(lon) > 180) {
            setStatus('Koordinat tidak valid. Periksa nilai latitude dan longitude.', 'error');
            return false;
        }

        latitudeInput.value = lat.toFixed(7);
        longitudeInput.value = lon.toFixed(7);

        const position = [lat, lon];
        if (marker) {
            marker.setLatLng(position);
        } else {
            marker = L.marker(position, { draggable: true }).addTo(map);
            marker.on('dragend', function (event) {
                const point = event.target.getLatLng();
                setCoordinates(point.lat, point.lng, map.getZoom(), false);
                reverseLookup(point.lat, point.lng);
            });
        }

        if (shouldPan) {
            map.setView(position, zoom || 14);
        }

        return true;
    }

    function applyFeature(feature) {
        const coordinates = feature && feature.geometry && feature.geometry.coordinates;
        const properties = feature && feature.properties ? feature.properties : {};

        if (!Array.isArray(coordinates) || coordinates.length < 2) {
            setStatus('Hasil lokasi tidak memiliki koordinat yang valid.', 'error');
            return;
        }

        // GeoJSON menyimpan koordinat dalam urutan [longitude, latitude].
        const longitude = Number(coordinates[0]);
        const latitude = Number(coordinates[1]);

        if (!setCoordinates(latitude, longitude, 14, true)) return;

        const placeName = getPlaceName(properties);
        if (nameInput && !nameInput.value.trim()) {
            nameInput.value = placeName;
        }

        const city = getCity(properties);
        if (cityInput && city) cityInput.value = city;
        if (countryInput && properties.country) countryInput.value = properties.country;

        const address = getAddress(properties);
        if (addressInput && address) addressInput.value = address;

        searchInput.value = [placeName, city, properties.country]
            .filter(Boolean)
            .join(', ');
        closeResults();
        setStatus('Lokasi dipilih. Koordinat, kota, negara, dan alamat telah diisi. Periksa kembali sebelum menyimpan.', 'success');
    }

    function renderResults(features) {
        activeFeatures = Array.isArray(features) ? features : [];
        resultsElement.innerHTML = '';

        if (activeFeatures.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'geo-result-empty';
            empty.textContent = 'Lokasi tidak ditemukan. Coba kata kunci atau nama kota lain.';
            resultsElement.appendChild(empty);
            resultsElement.hidden = false;
            searchInput.setAttribute('aria-expanded', 'true');
            return;
        }

        activeFeatures.forEach(function (feature, index) {
            const properties = feature.properties || {};
            const coordinates = feature.geometry && feature.geometry.coordinates;
            const title = getPlaceName(properties);
            const detail = [
                properties.street,
                getCity(properties),
                properties.state,
                properties.country
            ].filter(Boolean).join(', ');

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'geo-result';
            button.setAttribute('role', 'option');
            button.setAttribute('aria-selected', 'false');

            const titleElement = document.createElement('strong');
            titleElement.textContent = title;
            const detailElement = document.createElement('span');
            detailElement.textContent = detail || 'Tempat pada OpenStreetMap';

            button.appendChild(titleElement);
            button.appendChild(detailElement);
            button.addEventListener('click', function () {
                applyFeature(activeFeatures[index]);
            });
            resultsElement.appendChild(button);
        });

        resultsElement.hidden = false;
        searchInput.setAttribute('aria-expanded', 'true');
    }

    async function searchPlaces() {
        const query = searchInput.value.trim();
        if (query.length < 3) {
            closeResults();
            setStatus('Masukkan minimal 3 karakter untuk mencari lokasi.', 'info');
            return;
        }

        if (searchController) searchController.abort();
        searchController = new AbortController();
        setStatus('Sedang mencari lokasi melalui Photon…', 'loading');
        searchButton.disabled = true;

        try {
            const params = new URLSearchParams({ q: query });
            const response = await fetch(
                searchEndpoint + '?' + params.toString(),
                {
                    signal: searchController.signal,
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                }
            );

            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(data.message || ('Server geocoding mengembalikan HTTP ' + response.status));
            }

            renderResults(data.features || []);
            if (data.features && data.features.length) {
                const providerNote = data.provider === 'Open-Meteo'
                    ? ' Hasil cadangan ini menunjukkan kota/wilayah, bukan selalu titik pelabuhan atau gudang yang tepat.'
                    : '';
                setStatus(
                    'Pilih hasil yang paling sesuai dengan lokasi gudang.' + providerNote,
                    data.provider === 'Open-Meteo' ? 'info' : 'success'
                );
            } else {
                setStatus(data.message || 'Tidak ada hasil. Coba nama tempat yang lebih spesifik.', 'info');
            }
        } catch (error) {
            if (error.name === 'AbortError') return;
            closeResults();
            setStatus(error.message || 'Pencarian tidak dapat dihubungi. Periksa koneksi internet atau isi koordinat secara manual.', 'error');
        } finally {
            searchButton.disabled = false;
        }
    }

    async function reverseLookup(latitude, longitude) {
        if (reverseController) reverseController.abort();
        reverseController = new AbortController();

        try {
            const params = new URLSearchParams({
                lat: String(latitude),
                lon: String(longitude),
                lang: 'id'
            });
            const response = await fetch(
                reverseEndpoint + '?' + params.toString(),
                {
                    signal: reverseController.signal,
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                }
            );
            if (!response.ok) return;

            const data = await response.json();
            const feature = data.features && data.features[0];
            if (!feature || !feature.properties) return;

            const properties = feature.properties;
            const city = getCity(properties);
            const address = getAddress(properties);

            if (cityInput && city) cityInput.value = city;
            if (countryInput && properties.country) countryInput.value = properties.country;
            if (addressInput && address) addressInput.value = address;

            setStatus('Koordinat diperbarui dari peta. Informasi alamat terdekat berhasil ditemukan.', 'success');
        } catch (error) {
            if (error.name !== 'AbortError') {
                setStatus('Koordinat sudah diperbarui. Detail alamat tidak dapat dimuat; kamu bisa mengisinya secara manual.', 'info');
            }
        }
    }

    if (typeof L === 'undefined') {
        setStatus('Library peta tidak dapat dimuat. Kamu masih bisa mencari lokasi dan mengisi koordinat secara manual setelah koneksi pulih.', 'error');
        return;
    }

    const initialLat = Number(latitudeInput.value);
    const initialLon = Number(longitudeInput.value);
    const hasInitialCoordinates = latitudeInput.value.trim() !== ''
        && longitudeInput.value.trim() !== ''
        && Number.isFinite(initialLat)
        && Number.isFinite(initialLon)
        && Math.abs(initialLat) <= 90
        && Math.abs(initialLon) <= 180;

    map = L.map(mapElement, { scrollWheelZoom: false })
        .setView(
            hasInitialCoordinates ? [initialLat, initialLon] : [-2.5, 118],
            hasInitialCoordinates ? 13 : 4
        );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap contributors</a>'
    }).addTo(map);

    if (hasInitialCoordinates) {
        setCoordinates(initialLat, initialLon, 13, false);
    }

    map.on('click', function (event) {
        setCoordinates(event.latlng.lat, event.latlng.lng, map.getZoom(), false);
        setStatus('Koordinat peta dipilih. Sedang mencari nama tempat terdekat…', 'loading');
        reverseLookup(event.latlng.lat, event.latlng.lng);
    });

    searchInput.addEventListener('input', function () {
        window.clearTimeout(debounceTimer);
        const query = searchInput.value.trim();
        if (query.length < 3) {
            closeResults();
            setStatus('Masukkan minimal 3 karakter untuk mencari lokasi.', 'info');
            return;
        }
        debounceTimer = window.setTimeout(searchPlaces, 550);
    });

    searchButton.addEventListener('click', searchPlaces);
    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            window.clearTimeout(debounceTimer);
            searchPlaces();
        }
        if (event.key === 'Escape') closeResults();
    });

    document.addEventListener('click', function (event) {
        if (!resultsElement.contains(event.target) && event.target !== searchInput) {
            closeResults();
        }
    });

    function updateMapFromManualCoordinates() {
        if (latitudeInput.value.trim() === '' || longitudeInput.value.trim() === '') return;
        const lat = Number(latitudeInput.value);
        const lon = Number(longitudeInput.value);
        if (Number.isFinite(lat) && Number.isFinite(lon)
            && Math.abs(lat) <= 90 && Math.abs(lon) <= 180) {
            setCoordinates(lat, lon, map.getZoom(), true);
        }
    }

    latitudeInput.addEventListener('change', updateMapFromManualCoordinates);
    longitudeInput.addEventListener('change', updateMapFromManualCoordinates);

    setStatus(
        hasInitialCoordinates
            ? 'Koordinat lokasi tersimpan ditampilkan pada peta. Kamu dapat mencari atau memindahkan marker.'
            : 'Ketik nama lokasi untuk mencari otomatis, atau klik peta untuk memilih koordinat.',
        'info'
    );

    // Leaflet perlu ukuran peta final setelah layout selesai dirender.
    window.setTimeout(function () { map.invalidateSize(); }, 150);
})();
</script>
