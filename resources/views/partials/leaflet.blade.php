{{-- Peta Leaflet + OpenStreetMap. Variabel: $mapId, $mapPoints (array titik) --}}
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function(){
    var el=document.getElementById(@json($mapId)); if(!el) return;
    var pts=@json($mapPoints ?? []);
    if(typeof L==='undefined'){el.innerHTML='<div class="empty">Peta tidak dapat dimuat. Periksa koneksi internet.</div>';return;}
    var map=L.map(el).setView([-2.5,118],4);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:18,attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'}).addTo(map);
    if(!pts.length){return;}
    var ll=pts.map(function(p){return [p.lat,p.lng];});
    pts.forEach(function(p){L.marker([p.lat,p.lng]).addTo(map).bindPopup(p.label);});
    if(ll.length>1){L.polyline(ll,{color:'#0284c7',weight:3,dashArray:'6 6'}).addTo(map);}
    map.fitBounds(ll,{padding:[40,40],maxZoom:10});
})();
</script>
@endpush
