[![CargoTrace CI](https://github.com/sntamgfrh/cargotrace/actions/workflows/ci.yml/badge.svg)](https://github.com/sntamgfrh/cargotrace/actions/workflows/ci.yml)

# CargoTrace — Global Shipment Visibility & Tracking Platform

CargoTrace is a Laravel-based shipment tracking and monitoring platform for administrators, logistics operators and customers. It combines shipment management, a historical tracking timeline, deterministic ETA and delay evaluation, exception management, interactive maps, external data integrations, role-based access control, a REST API, an audit log and an operational dashboard.

This project was built for the **Web Programming 2 — Final Project (UAS)**.

## Live demo

| Item | Value |
|---|---|
| Live URL | `<ADD-LIVE-URL-HERE>` |
| Administrator | `admin@cargotrace.test` — login at `/administrator/login` |
| Logistics Operator | `operator@cargotrace.test` — login at `/operator/login` |
| Customer | `customer@cargotrace.test` — login at `/customer/login` |
| Demo password | `<ADD-DEMO-PASSWORD-HERE>` (only for the public demo instance) |

> Replace the placeholders above after the application is deployed. Do not publish the demo password of any instance that holds real data.

## Problem and solution

Shipment information is scattered, customers cannot see the latest status and journey history, delays and exceptions are not visible in one place, and operators need a dashboard to prioritise follow-up. CargoTrace centralises shipments, carriers, locations and tracking events; shows each journey as a timeline and on a map; detects delays with explicit rules; and exposes operational metrics.

## Main features

- Role-based access for three roles: Administrator, Logistics Operator and Customer.
- Create, update, archive and manage shipments together with their cargo items.
- Shipment list with search, filters, sorting and server-side pagination.
- Controlled shipment lifecycle: `CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED`. Repeated or backward transitions are rejected by the backend.
- Historical tracking events (time, location, coordinates, description and the user who created the event). Old events are never overwritten.
- Chronological timeline that visually separates normal events from exception events.
- ETA and delay evaluation with explicit rules, the reason and values used, configurable severity boundaries, a per-shipment delay threshold and a `threshold_exceeded` dashboard metric.
- Exception workflow: `OPEN → INVESTIGATING → RESOLVED`, with detection and resolution timestamps.
- CRUD pages for carriers and locations (administrator) and API endpoints for reference data.
- Leaflet map with OpenStreetMap, satellite, terrain and transport layers, tracking markers and weather information.
- Global logistics news, time-zone information, in-app notifications and an audit log.
- REST API with Bearer-token authentication, validation, authorization, pagination and a Postman collection.
- Automated feature and unit tests, Docker Compose and a GitHub Actions CI workflow.

## User roles and permissions

| Role | Main permissions |
|---|---|
| Administrator | Manage users, carriers, locations, fleet references, all shipments, the dashboard and the audit log. |
| Logistics Operator | Create and update operational shipments, add tracking events, manage exceptions and view operational data. |
| Customer | View only their own shipments, including ETA, journey history, map and related exceptions. |

Authorization is enforced on the server through role middleware and Laravel Policies. When a customer requests a shipment that belongs to another customer, the system answers `404` so that the existence of the record is not disclosed.

## Tech stack

- PHP 8.3+ and Laravel 13
- MySQL 8+ (or compatible MariaDB)
- Blade templates, custom CSS and vanilla JavaScript (Fetch API)
- Leaflet.js with OpenStreetMap and other tile providers
- Chart.js 4 for dashboard charts
- Laravel HTTP Client for geocoding and external services
- PHPUnit for automated tests
- Postman for API testing
- Docker Compose for containerised deployment
- GitHub Actions for CI

**UI note:** the interface uses the project's own CSS and inline JavaScript inside Blade templates instead of a Tailwind + Vite build, so `@vite` is not called from the shared layout. `vite.config.js` is kept in case the team later moves to a bundled asset pipeline. Chart.js is loaded only on the dashboard and report pages.

## System requirements

- PHP 8.3+ with the extensions `pdo_mysql`, `curl`, `mbstring`, `dom`, `xml`, `xmlwriter`, `simplexml`, `xmlreader`, `ctype`, `fileinfo`, `tokenizer` and `openssl`. Add `pdo_sqlite` to run the automated tests (they use in-memory SQLite).
- Composer 2
- MySQL 8+ or compatible MariaDB
- Node.js/npm is only needed if the frontend is later moved to a bundled asset pipeline.

## Local setup

1. Clone the repository and open a terminal in the project directory.

2. Copy the environment template:

   ```bash
   cp .env.example .env
   ```

3. Edit `.env` for your local database:

   ```dotenv
   APP_ENV=local
   APP_URL=http://127.0.0.1:8000
   APP_DEBUG=false
   DB_DATABASE=cargotrace
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Laragon and XAMPP usually use the `root` account locally. Never use `root` on a production server.

4. Set a demo password **before** seeding (at least 12 characters; do not reuse a personal password):

   ```dotenv
   CARGOTRACE_DEMO_PASSWORD=choose-a-strong-demo-password
   ```

5. Install dependencies and generate the application key:

   ```bash
   composer install
   php artisan key:generate
   ```

6. Create the database, then run migrations and seeders:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   php artisan optimize:clear
   ```

7. Start the application:

   ```bash
   php artisan serve
   ```

8. Open `http://127.0.0.1:8000` in your browser.

The seeder deliberately creates **no** demo accounts when `CARGOTRACE_DEMO_PASSWORD` is empty. No default password is hard-coded in the source code.

For a database that already contains data, use additive migrations and back up first. Do not run `migrate:fresh` on data you still need, because it drops all tables.

### Demo accounts created by the seeder

| Role | Email | Login URL |
|---|---|---|
| Administrator | `admin@cargotrace.test` | `/administrator/login` |
| Logistics Operator | `operator@cargotrace.test` | `/operator/login` |
| Customer | `customer@cargotrace.test` | `/customer/login` |

All demo accounts use the password set in `CARGOTRACE_DEMO_PASSWORD`. The demo shipments, tracking events and exceptions are synthetic data.

## Deployment with Docker

Docker Compose runs the Laravel/Apache application and MySQL. On the deployment machine:

1. Copy the production template and fill it in:

   ```bash
   cp .env.production.example .env
   ```

   Use a dedicated database user (the template uses `cargotrace`, not `root`) and fill in every secret.

2. Generate the Laravel application key before starting the containers, for example on a Linux VPS:

   ```bash
   printf 'APP_KEY=base64:%s\n' "$(openssl rand -base64 32 | tr -d '\n')"
   ```

   Put the generated value in `.env`. Also set:

   - `APP_URL`
   - `APP_DEBUG=false`
   - `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_ROOT_PASSWORD`
   - `CARGOTRACE_DEMO_PASSWORD`

   Use strong, unique passwords. Never commit `.env` to GitHub.

3. Protect the server with HTTPS, for example through a reverse proxy such as Caddy or Nginx.

4. Build and start the containers:

   ```bash
   docker compose up -d --build
   ```

5. Seed demonstration data only when this is appropriate for the environment:

   ```bash
   docker compose exec app php artisan db:seed --force
   ```

The application container runs migrations at startup. Database data and Laravel storage live in Docker named volumes.

The included Compose configuration is a baseline. It does not replace HTTPS, a firewall, database backups, server monitoring or secret management on the VPS or hosting provider you choose.

## System rules and configuration

### Shipment status flow

```text
CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED
```

A status can only move forward one step at a time. The system rejects a transition that repeats the current status or moves backward. `DELIVERED` is the terminal status of the normal flow.

### ETA and delay evaluation

- `perkiraan_tiba` is the expected arrival time; `estimated_arrival` is the latest estimated arrival time.
- If the latest ETA is later than the expected arrival, the shipment is considered delayed.
- If there is no latest ETA, a shipment that is not yet delivered and is past its expected arrival is considered delayed.
- The evaluation returns the timestamps, delay in hours, the reason, severity boundaries, the per-shipment threshold (`delay_threshold_hours`) and `threshold_exceeded`.
- Default severity boundaries:
  - `0–6 hours = LOW`
  - `>6–24 hours = MEDIUM`
  - `>24 hours = HIGH`
- The boundaries are configurable through `CARGOTRACE_SEVERITY_LOW_MAX_HOURS` and `CARGOTRACE_SEVERITY_MEDIUM_MAX_HOURS` in `.env`.
- The delay warning threshold uses `CARGOTRACE_DELAY_THRESHOLD_HOURS` and can be set per shipment.

### Exception workflow

```text
OPEN → INVESTIGATING → RESOLVED
```

Invalid exception transitions (skipping a step, repeating a status or moving backward) are rejected. When an exception is resolved, the resolution time and the responsible user are stored.

## REST API

**Base URL (local):**

```text
http://127.0.0.1:8000/api
```

### Authentication endpoints

| Method | Endpoint | Purpose |
|---|---|---|
| POST | `/register` | Register a user account. |
| POST | `/login` | Log in and receive an access token. |
| POST | `/logout` | Log out. |
| GET | `/user` | Get the authenticated user. |

### Shipment endpoints

- `GET /shipments` — list shipments
- `POST /shipments` — create a shipment
- `GET /shipments/{id}` — show a shipment
- `PUT /shipments/{id}` — update a shipment
- `PATCH /shipments/{id}` — partially update a shipment
- `DELETE /shipments/{id}` — delete (archive) a shipment
- `GET /shipments/{id}/tracking` and `POST /shipments/{id}/tracking` — tracking events
- `GET /shipments/{id}/exceptions` and `POST /shipments/{id}/exceptions` — exceptions

### Supporting endpoints

- `GET /carriers` and `POST /carriers` — carriers
- `GET /locations` and `POST /locations` — locations
- `PATCH /exceptions/{id}` — update an exception

Full endpoint lists, request/response formats and error examples are in:

- `docs/API.md` — REST API documentation
- `postman/CargoTrace.postman_collection.json` — importable Postman collection

The Postman collection also contains example error responses for `401`, `403`, `404` and `422`.

### API authentication

The API uses Bearer-token authentication. Tokens are stored hashed in the database. The current implementation supports one active API token per user: logging in again replaces the previous token.

Laravel Sanctum is not installed in this project. Using Sanctum (multi-device tokens, abilities, expiry and revocation) is the recommended next step if multiple sessions or finer token permissions are needed.

## Testing and continuous integration

Run the automated tests with:

```bash
php artisan test
```

The test environment uses in-memory SQLite and a test-only demo password that is independent of your local `.env`.

The suite covers, among others: authentication (valid and invalid login, access without login), shipment CRUD with validation and authorization, tracking events and invalid status transitions, ETA/delay rules, exception lifecycle, role access and API quality (`401`, `403`, `404`, `422`).

CI is defined in `.github/workflows/ci.yml`. It installs the required PHP extensions and runs `php artisan test` on every push and pull request.

Useful extra checks:

```bash
php artisan route:list
php artisan migrate:status
```

Never run the tests against a production database.

To generate and store test evidence (CI badge, saved test output and a mapping of tests to the brief), see `docs/TEST_EVIDENCE.md` and run:

```bash
sh scripts/run-tests-with-evidence.sh
```

Additional verification notes are in `docs/VERIFICATION.md`.

## Code ownership guide

`docs/INTERVIEW_GUIDE.md` shows where each business rule lives in the code and how to change:

- the delay threshold
- the delay severity boundaries
- exception types
- shipment status transitions

## Architecture and data model

![CargoTrace layered architecture](docs/architecture.svg)

General request flow:

```text
Browser / Postman
       ↓
Routes and Middleware
       ↓
Policies and Validation
       ↓
Controllers / API Resources
       ↓
Service Layer
       ↓
Eloquent / MySQL
```

Business rules live in services such as `ShipmentService`, `TrackingService`, `EtaService` and `ExceptionService`. Data from external services is requested through the Laravel HTTP Client.

Supporting documentation:

- `docs/ARCHITECTURE.md` — system layers, services and integration boundaries
- `docs/ERD.md` — ERD, data dictionary and mapping of local table names to the concepts in the brief
- `docs/API.md` — endpoint contract and API error examples
- `docs/EXTERNAL_SERVICES.md` — external providers and behaviour when a service fails
- `docs/KESESUAIAN_PPT.md` — compliance mapping against the assignment brief

## Attribution and third-party services

- **Leaflet.js** — interactive maps library, BSD 2-Clause license.
- **OpenStreetMap contributors** — road map data, available under the Open Database License (ODbL).
- **Photon (Komoot)** — geocoding search used for location lookup in the API and on the map.
- **Open-Meteo** — weather and time-zone information. Weather is supporting information only and is never used as proof of a delay.
- **GDELT Project** — global news search and feed for logistics-related news.
- **RainViewer** — weather radar map layer. Availability and terms follow the provider's policy.
- **Chart.js** — dashboard and report charts, MIT license.
- **Map layer providers** — Esri World Imagery, OpenTopoMap, OpenRailwayMap and OpenSeaMap supply the satellite, terrain, railway and sea-route layers. Attribution is shown on every map layer used, and usage must follow each provider's terms.
- **Laravel and Composer packages** — see `composer.json` and `composer.lock` for the full list and their licenses.

All provider names, libraries and trademarks remain the property of their respective owners. External services can change their availability, response format, attribution or terms; review the latest terms before any public or commercial deployment.

## Known limitations

- The live deployment URL and demo account must be configured by the project team (see the *Live demo* section).
- Demo shipment and tracking data is synthetic. The application is not connected to physical GPS devices, real carrier systems, ports, customs or payment services.
- The API token system supports one active token per user. Laravel Sanctum and multi-device tokens are not included.
- Weather, news, geocoding, maps and radar depend on third-party services and may be unavailable or rate-limited.
- Weather is supporting information only. ETA and delay evaluation use predefined rules, not AI or weather-based prediction.
- The interface uses custom CSS and Blade rather than a Tailwind + Vite build.
- Email delivery is not configured by default. In-app notifications are available; the default mailer writes messages to the log.
- Running the tests locally requires the PHP extensions listed under *System requirements*. CI can be used for a clean PHP environment.

## Future work

- Deploy to a VPS or cloud service with HTTPS, server monitoring, automated database backups and a documented public demo account.
- Keep a real, meaningful contribution history from every team member in the GitHub repository.
- Adopt Laravel Sanctum for multi-device tokens, token abilities, expiry and revocation.
- Add webhooks or direct integrations with carriers when credentials and sandbox APIs are available.
- Add email notifications through queued jobs, richer audit-log filters and exportable operational reports.
- Move the Blade styling to a frontend build pipeline such as Tailwind/Vite if the team standardises on it.
- Add map route optimisation and more granular permission policies.

## License and ownership

CargoTrace is an academic and student portfolio project.
