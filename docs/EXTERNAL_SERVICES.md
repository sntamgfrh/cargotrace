# External services and data attribution

CargoTrace uses third-party map tiles and public data feeds. Internet access is required for these features.

| Feature | Provider | Purpose | Attribution / notes |
|---|---|---|---|
| Street map | OpenStreetMap | Global road and place map | © OpenStreetMap contributors; comply with the OSM tile usage policy. |
| Satellite | Esri World Imagery | Satellite/aerial imagery | Esri, Maxar, Earthstar Geographics, and GIS User Community. |
| Terrain | OpenTopoMap | Topographic terrain | © OpenStreetMap contributors, SRTM; © OpenTopoMap. |
| Rail transport | OpenRailwayMap | Rail infrastructure overlay | © OpenStreetMap contributors; OpenRailwayMap style. Best-effort community service. |
| Maritime transport | OpenSeaMap | Nautical marks overlay | OpenSeaMap. |
| Weather radar | RainViewer | Global precipitation radar tiles | Weather data by RainViewer; free public API is intended for personal, educational, and small-community use without an SLA. |
| Current weather/time zone | Open-Meteo | Current conditions and time zone for a selected map coordinate | Data is informational only; it is not a shipment-delay forecast. |
| Global news | GDELT DOC API | Cross-country article search for logistics topics | Cite/link the GDELT Project and link readers to the original publisher. Google News RSS is a fallback. |
| Geocoding | Photon | City/country geocoding used in shipment views/API | Public geocoding endpoint; handle no-result and service errors. |

Do not hide map attribution, bulk-download or prefetch community map tiles, or treat an external service's best-effort availability as guaranteed. Review each provider's current terms before a public/high-volume deployment.
