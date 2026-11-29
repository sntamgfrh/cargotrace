[![CargoTrace CI](https://github.com/sntamgfrh/cargotrace/actions/workflows/ci.yml/badge.svg)](https://github.com/sntamgfrh/cargotrace/actions/workflows/ci.yml)

# CargoTrace — Global Shipment Visibility & Tracking Platform

CargoTrace is a Laravel web application that lets logistics companies and their customers follow shipments from booking to delivery. Operators record tracking events, the system evaluates delays with explicit rules, and customers see their own shipments on a timeline and a map.

Built for the **Web Programming 2 — Final Project (UAS)**.

## Table of contents

1. [Live demo](#live-demo)
2. [Problem and solution](#problem-and-solution)
3. [Features](#features)
4. [User roles](#user-roles)
5. [Tech stack](#tech-stack)
6. [Architecture](#architecture)
7. [Database design (ERD)](#database-design-erd)
8. [Business rules](#business-rules)
9. [REST API](#rest-api)
10. [Local setup](#local-setup)
11. [Testing](#testing)
12. [Deployment](#deployment)
13. [Project documentation](#project-documentation)
14. [Attribution](#attribution)
15. [Known limitations and future work](#known-limitations-and-future-work)
16. [Team](#team)

## Live demo

| Item | Value |
|---|---|
| Live URL | <https://cargotrace-exx1.ethiodeploy.app> |
| Administrator | `admin@cargotrace.test` (login at `/administrator/login`) |
| Logistics Operator | `operator@cargotrace.test` (login at `/operator/login`) |
| Customer | `customer@cargotrace.test` (login at `/customer/login`) |
| Demo password | `CargoTraceDemo!2026` (public demo instance only) |

> Replace the placeholders after deployment. Never publish a password for an instance that holds real data. All shipment data in the demo is synthetic.

## Problem and solution

**Problem.** Shipment information is scattered. Customers cannot see the latest status or journey history, delays and exceptions are not visible in one place, and operators lack a dashboard to decide what to follow up first.

**Solution.** CargoTrace centralises shipments, carriers, locations and tracking events. It shows each journey as a timeline and on a map, detects delays with deterministic rules, manages exceptions, and exposes operational metrics.

## Features

- Three roles with server-side authorization: Administrator, Logistics Operator, Customer.
- Shipment management with cargo items; search, filters, sorting and server-side pagination.
- Controlled shipment lifecycle `CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED`, validated in the backend.
- Append-only tracking events (time, location, coordinates, description, creator) shown as a chronological timeline; normal and exception events are visually separated.
- ETA and delay evaluation with LOW / MEDIUM / HIGH severity, the reason, and the values used.
- Exception workflow `OPEN → INVESTIGATING → RESOLVED` with detection and resolution timestamps.
- Leaflet + OpenStreetMap map with origin, destination and tracking markers, plus weather context.
- Dashboard with database-backed metrics and Chart.js charts.
- In-app notifications and an audit log of important changes.
- REST API with token authentication, validation, pagination and a Postman collection.
- Automated tests, Docker and a GitHub Actions workflow.

## User roles

| Role | Main permissions |
|---|---|
| Administrator | Manage users, carriers, locations and fleet; view all shipments, the dashboard and the audit log. |
| Logistics Operator | Create and update shipments, add tracking events, manage exceptions. |
| Customer | View only their own shipments: status, ETA, timeline, map, related exceptions and notifications. |

Authorization is enforced on the server by role middleware and Laravel Policies, not only by hiding buttons. A customer who requests another customer's shipment receives `404`, so the record's existence is not disclosed.

## Tech stack

| Layer | Technology |
|---|---|
| Application | PHP 8.3+, Laravel 13, Blade, custom CSS, vanilla JavaScript (Fetch API) |
| Data | MySQL 8+, Eloquent ORM, migrations and seeders |
| Integration | Laravel HTTP Client (Photon geocoding, Open-Meteo weather, GDELT news), Leaflet.js + OpenStreetMap, Chart.js 4 |
| Engineering | Git + GitHub, PHPUnit, Postman, Docker Compose, GitHub Actions |

> **UI note.** The interface uses the project's own CSS and inline JavaScript inside Blade templates instead of a Tailwind + Vite build. API tokens use a small custom hashed bearer-token middleware, not Laravel Sanctum (see [limitations](#known-limitations-and-future-work)).

## Architecture

Business logic is kept out of controllers. A request moves through these layers:

```mermaid
flowchart LR
    A[Browser / Postman] --> B[Routes + Middleware]
    B --> C[Policies + Validation]
    C --> D[Controllers / API Resources]
    D --> E[Service Layer]
    E --> F[Eloquent Models]
    F --> G[(MySQL)]
    E --> H[Audit log + In-app notifications]
    D --> I[Laravel HTTP Client]
    I --> J[Photon / Open-Meteo / GDELT]
    A --> K[Leaflet + Chart.js]
    K --> L[OSM and other map tiles]
```

| Layer | Responsibility | Location |
|---|---|---|
| Routes + middleware | URL mapping, authentication, role check, throttling | `routes/`, `app/Http/Middleware/` |
| Policies + validation | Ownership and permission rules, input validation | `app/Policies/`, controllers / form validation |
| Controllers + API Resources | HTTP only: read the request, call a service, return a view or JSON | `app/Http/Controllers/`, `app/Http/Resources/` |
| Services | Business rules and database transactions | `app/Services/` |
| Models | Eloquent entities and relationships | `app/Models/` |
| External services | Geocoding, weather and news through the HTTP Client with timeouts and error handling | `app/Services/NewsService.php`, `GeocodingController` |

Main services:

| Service | What it does |
|---|---|
| `ShipmentService` | Creates, updates and archives shipments and items; records audit events. |
| `ShipmentLifecycleService` | Allows only the next valid status and rejects backward or duplicate transitions. |
| `TrackingService` | Adds tracking events in a transaction and triggers audit and notification. |
| `EtaService` | Computes delay hours, severity, threshold result and a readable reason. |
| `ExceptionService` | Creates exceptions and enforces `OPEN → INVESTIGATING → RESOLVED`. |
| `AuditLogger`, `InAppNotifier` | Write audit entries and in-app notifications. |

More detail: [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) and [`docs/architecture.svg`](docs/architecture.svg).

## Database design (ERD)

![CargoTrace simple ERD](docs/img/erd.png)

The same diagram as text (renders on GitHub):

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "owns (customer)"
    CARRIERS ||--o{ SHIPMENTS : handles
    LOCATIONS ||--o{ SHIPMENTS : "origin / destination"
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : contains
    SHIPMENTS ||--o{ TRACKING_EVENTS : records
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : has
    USERS ||--o{ TRACKING_EVENTS : creates
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "reports / resolves"
    USERS ||--o{ AUDIT_LOGS : performs
    USERS ||--o{ NOTIFICATIONS : receives

    USERS {
        bigint id PK
        string name
        string email UK
        string peran
    }
    CARRIERS {
        bigint id PK
        string kode_perusahaan UK
        string nama_perusahaan
    }
    LOCATIONS {
        bigint id PK
        string nama_lokasi
        decimal latitude
        decimal longitude
    }
    SHIPMENTS {
        bigint id PK
        string nomor_resi UK
        bigint customer_id FK
        bigint perusahaan_pengiriman_id FK
        bigint lokasi_asal_id FK
        bigint lokasi_tujuan_id FK
        string status
        datetime estimated_arrival
    }
    SHIPMENT_ITEMS {
        bigint id PK
        bigint shipment_id FK
        string nama_barang
    }
    TRACKING_EVENTS {
        bigint id PK
        bigint pengiriman_id FK
        bigint user_id FK
        string status
        datetime waktu_kejadian
    }
    SHIPMENT_EXCEPTIONS {
        bigint id PK
        bigint shipment_id FK
        string jenis
        string severity
        string status
    }
    NOTIFICATIONS {
        uuid id PK
        string notifiable_type
        bigint notifiable_id
    }
    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string aksi
        string entity_type
    }
```

### Relationships and cardinality

| Relationship | Cardinality | Why |
|---|---|---|
| `users` → `shipments` | 1 : N | One customer can own many shipments; `customer_id` is nullable. |
| `carriers` → `shipments` | 1 : N | One carrier handles many shipments. |
| `locations` → `shipments` | 1 : N (twice) | `lokasi_asal_id` and `lokasi_tujuan_id` both point to `lokasi`, so origin and destination reuse one master table. |
| `shipments` → `shipment_items` | 1 : N | A shipment carries several cargo lines; items are deleted with the shipment. |
| `shipments` → `tracking_events` | 1 : N | Journey history. Rows are only added, never overwritten. |
| `shipments` → `shipment_exceptions` | 1 : N | A shipment can have several incidents over time. |
| `users` → `tracking_events`, `shipment_exceptions`, `audit_logs` | 1 : N | Records who created, resolved or changed something. The key is set to null if the user is deleted. |
| `users` → `notifications` | 1 : N (polymorphic) | Laravel database notifications use `notifiable_type` + `notifiable_id`. |

### Design decisions

- **`shipments` is the aggregate root.** Items, tracking events and exceptions all hang off it.
- **Tracking history is append-only.** The current location comes from the latest valid event, so old events stay as evidence.
- **Status is validated in the service layer.** The column is a string, and `ShipmentLifecycleService` decides which transition is allowed.
- **Soft delete only on `shipments`.** The API "delete" archives the record so history is preserved.
- **Unique keys:** user email, shipment number, carrier code, fleet code, route code.
- **Indexes** on `shipments(status, created_at)`, `shipments(customer_id, status)`, `riwayat_pengiriman(pengiriman_id, waktu_kejadian)` and `shipment_exceptions(shipment_id, detected_at)` for dashboard, customer lists and timelines.
- **Indonesian table names are kept** to avoid a destructive rename. Mapping to the brief:

| Name in the brief | Physical table |
|---|---|
| `carriers` | `perusahaan_pengiriman` |
| `locations` | `lokasi` |
| `tracking_events` | `riwayat_pengiriman` |

Extra tables not in the diagram above: `armada` (fleet), `tahapan_transportasi` (ordered transport legs per shipment), `rute_pengiriman` (reusable routes) and the legacy `kurir`. The full data dictionary is in [`docs/ERD.md`](docs/ERD.md).

## Business rules

**Shipment status** moves one step forward at a time. Repeating or going backward is rejected, and `DELIVERED` is terminal.

```text
CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED
```

**ETA and delay.** If the latest ETA is later than the expected arrival, the shipment is delayed. Without an ETA, a shipment that is not delivered and past its expected arrival is delayed. The result includes timestamps, delay hours, reason and thresholds.

| Delay | Severity |
|---|---|
| 0–6 hours | LOW |
| >6–24 hours | MEDIUM |
| >24 hours | HIGH |

Severity boundaries come from `CARGOTRACE_SEVERITY_LOW_MAX_HOURS` and `CARGOTRACE_SEVERITY_MEDIUM_MAX_HOURS`. The warning threshold comes from `CARGOTRACE_DELAY_THRESHOLD_HOURS` (default 12) and can be set per shipment.

**Exceptions** follow `OPEN → INVESTIGATING → RESOLVED`. Skipping, repeating and reopening are rejected. Resolving stores the time and the responsible user.

## REST API

Base URL (local): `http://127.0.0.1:8000/api`. All responses are JSON. Status codes: `200/201` success, `401` unauthenticated, `403` forbidden, `404` not found, `422` validation error.

| Area | Endpoints |
|---|---|
| Auth | `POST /register`, `POST /login`, `POST /logout`, `GET /user` |
| Shipments | `GET/POST /shipments`, `GET/PUT/PATCH/DELETE /shipments/{id}` |
| Tracking | `GET/POST /shipments/{id}/tracking` |
| Exceptions | `GET/POST /shipments/{id}/exceptions`, `PATCH /exceptions/{id}` |
| Reference data | `GET/POST /carriers`, `GET/POST /locations` |

See [`docs/API.md`](docs/API.md) and import `postman/CargoTrace.postman_collection.json` (it includes `401`, `403`, `404` and `422` examples).

## Local setup

Requirements: PHP 8.3+ with `pdo_mysql`, `curl`, `mbstring`, `dom`, `xml`, `xmlwriter`, `simplexml`, `xmlreader`, `ctype`, `fileinfo`, `tokenizer`, `openssl` (add `pdo_sqlite` to run tests), Composer 2, and MySQL 8+ or MariaDB.

```bash
git clone https://github.com/sntamgfrh/cargotrace.git
cd cargotrace
cp .env.example .env
composer install
php artisan key:generate
```

Edit `.env`: set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and a unique `CARGOTRACE_DEMO_PASSWORD` of at least 12 characters. Create the database, then:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open `http://127.0.0.1:8000`. If `CARGOTRACE_DEMO_PASSWORD` is empty, the seeder creates no demo accounts, so no default password exists in the code. Do not run `migrate:fresh` on data you still need.

## Testing

```bash
php artisan test
```

Tests use in-memory SQLite. They cover login (valid, invalid, no login), shipment CRUD with validation and authorization, tracking events and invalid status transitions, ETA/delay rules, the exception lifecycle, role access, and API responses `401/403/404/422`.

CI runs the same command on every push and pull request (`.github/workflows/ci.yml`). To save test evidence, run `sh scripts/run-tests-with-evidence.sh` and see [`docs/TEST_EVIDENCE.md`](docs/TEST_EVIDENCE.md). Never run tests against a production database.

## Deployment

```bash
cp .env.production.example .env     # fill in every secret, APP_DEBUG=false
docker compose up -d --build
docker compose exec app php artisan db:seed --force   # only when demo data is appropriate
```

Compose runs the Laravel/Apache container and MySQL, and migrations run at container start. Put the app behind HTTPS (for example Caddy or Nginx). `docker/entrypoint.sh` also supports single-container hosts that inject `$PORT`; use that only for demos. Compose is a baseline and does not replace backups, a firewall or monitoring.

## Project documentation

| Document | Content |
|---|---|
| [`docs/ERD.md`](docs/ERD.md) | Full ERD and data dictionary |
| [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md) | Layers, services, integration boundaries |
| [`docs/API.md`](docs/API.md) | Endpoint contract and error examples |
| [`docs/EXTERNAL_SERVICES.md`](docs/EXTERNAL_SERVICES.md) | Providers and behaviour when they fail |
| [`docs/INTERVIEW_GUIDE.md`](docs/INTERVIEW_GUIDE.md) | Where each business rule lives in the code |
| [`docs/TEST_EVIDENCE.md`](docs/TEST_EVIDENCE.md) | Automated test proof |
| [`docs/EVIDENCE_CHECKLIST.md`](docs/EVIDENCE_CHECKLIST.md) | Brief requirement → proof to collect |
| [`docs/templates/`](docs/templates/) | Fill-in templates for the remaining evidence |

## Attribution

- **Leaflet.js** (BSD 2-Clause) and **OpenStreetMap contributors** (ODbL) for maps.
- **Photon (Komoot)** for geocoding; **Open-Meteo** for weather and time zone (weather is context only, never proof of delay); **GDELT** for news; **RainViewer** for radar.
- **Esri World Imagery, OpenTopoMap, OpenRailwayMap, OpenSeaMap** for extra map layers; attribution is shown on each layer.
- **Chart.js** (MIT) for charts.
- **Laravel and Composer packages**: see `composer.json` and `composer.lock`.

Further code, template and AI-assistance sources are recorded in [`docs/templates/04-attribution-and-ai-usage.md`](docs/templates/04-attribution-and-ai-usage.md). Provider terms can change; check them before any public or commercial use.

## Known limitations and future work

**Limitations**

- Data is synthetic. No GPS devices, real carriers, ports, customs or payments are connected.
- API tokens are custom and hashed, one active token per user. Laravel Sanctum is not installed.
- Maps, weather, news and geocoding depend on third-party services that may be slow or unavailable.
- ETA and delay use fixed rules, not AI or weather prediction.
- Custom CSS and Blade are used instead of Tailwind + Vite.
- Email is not configured; the default mailer writes to the log. In-app notifications work.

**Future work**

- Public deployment with HTTPS, monitoring and backups.
- Laravel Sanctum for multi-device tokens, abilities and revocation.
- Email notifications through queued jobs; richer audit filters; exportable reports.
- Carrier webhooks or integrations when sandbox credentials exist.

Author

This project was designed and built by one student as an individual submission.

Name	Student ID	Responsibility
<Sinta Magfirah>	<250180043>	Full stack: database design, backend services, API, UI, tests, deployment and documentation

GitHub: @sntamgfrh

Academic and student portfolio project.


