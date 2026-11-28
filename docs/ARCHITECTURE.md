# CargoTrace Architecture

![CargoTrace layered architecture](architecture.svg)

```mermaid
flowchart TD
    A[Browser / Postman] --> B[Web + API Routes]
    B --> C[Authentication, Throttle, Role Middleware]
    C --> D[Policies + Form Validation]
    D --> E[Controllers / API Resources]
    E --> F[Business Services]
    F --> G[Eloquent Models]
    G --> H[(MySQL)]
    F --> I[Audit + In-app Notification]
    E --> J[Laravel HTTP Client]
    J --> K[Photon / Open-Meteo / GDELT]
    A --> L[Leaflet + Chart.js]
    L --> M[OSM / Satellite / Terrain / RainViewer Tiles]
```

## Request flow

The request path is **Routes → middleware → policy/validation → controller → service → Eloquent → MySQL**. Controllers own HTTP concerns and delegate state changes to services.

- `ShipmentService`: creates, updates, archives shipments and adds shipment items; records audit events. New shipments begin with `created` and an initial tracking event.
- `ShipmentLifecycleService`: validates forward-only shipment state transitions and chronological tracking-event timestamps; duplicate same-status events are rejected.
- `TrackingService`: coordinates lifecycle changes, audit records and customer notifications in a database transaction.
- `EtaService`: evaluates delay duration, configurable LOW/MEDIUM/HIGH boundaries, per-shipment threshold, and a human-readable reason/value explanation.
- `ExceptionService`: creates exceptions and enforces `OPEN → INVESTIGATING → RESOLVED`, including resolver and resolution timestamp.
- `Policy` classes: centralize shipment ownership and role-based mutation authorization.
- API Resource classes (`ShipmentResource`, `CarrierResource`, `LocationResource`, `TrackingEventResource`, `ShipmentExceptionResource`, and `ShipmentItemResource`): control stable JSON representations for the main API resources.
- `NewsService` and Laravel HTTP Client integrations: retrieve news, geocoding and weather context with bounded timeouts and failure handling.
- `AuditLogger` and `InAppNotifier`: provide a record of important changes and in-app notifications.

## Persistence and integrations

MySQL stores application data. `shipments` is the aggregate root for shipment items, tracking history, exceptions and transport stages. External APIs are not treated as authoritative shipment telemetry. Map coordinates are stored values; weather is contextual information and is not a delay prediction.

## Frontend assets

Most authenticated screens use the project's existing custom CSS and JavaScript, not Tailwind utility classes. The default Blade layout therefore does not call `@vite`; `resources/css/app.css` and the Tailwind/Vite toolchain remain starter assets rather than the current visual system. The administrator dashboard uses Chart.js 4.4.7 for the activity bar chart and status doughnut chart.

## Authentication note

The project currently uses a small custom bearer-token middleware backed by a SHA-256 token hash on the `users` table. It is not Laravel Sanctum and currently stores one active token per user. Sanctum is a sensible next migration if multiple devices/tokens, abilities and token revocation management are required; do not describe the custom token as Sanctum.
