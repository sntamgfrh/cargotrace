# CargoTrace UAS Alignment Checklist

This checklist compares the revised source archive against the UAS Final Project Brief (slides 5–22) and the rubric on slide 21. It is a technical review, **not an official lecturer score**. A 98% result cannot be promised from source files alone because deployment, successful CI evidence, public GitHub contributions, live demonstration, and individual code-ownership interviews require actions and proof outside this ZIP.

## Implementation included in this archive

| UAS area | Updated implementation | Evidence location |
|---|---|---|
| Roles and permissions (slide 5) | Server-side role middleware and Policies; admin web CRUD for carriers; admin location management; customer shipment ownership restriction. | `app/Policies/`, `app/Http/Controllers/CarrierController.php`, `routes/web.php` |
| Shipment lifecycle (slide 6) | Only next-step transitions are accepted; repeated status events and invalid/backward transitions are rejected; delivered is terminal. | `app/Services/ShipmentLifecycleService.php`, `tests/Feature/ShipmentLifecycleRulesTest.php` |
| Tracking and timeline (slide 7) | Historical events retained; chronological timeline displays normal tracking and exception events with separate visual labels; latest event drives current location logic. | `resources/views/partials/tracking-detail.blade.php` |
| ETA, delay, exceptions (slide 8) | ETA evaluation returns reason and numeric values; severity boundaries are configurable; `threshold_exceeded` appears in dashboard; exception lifecycle is restricted to `OPEN → INVESTIGATING → RESOLVED`. | `config/cargotrace.php`, `app/Services/EtaService.php`, `app/Services/ExceptionService.php`, `resources/views/dashboard.blade.php` |
| Map and external services (slide 9) | Existing Leaflet/OSM map and external-service integration are documented with provider attribution and limitations. | `README.md`, `docs/EXTERNAL_SERVICES.md` |
| Dashboard/search (slide 10) | Dashboard metrics remain database-backed; dashboard visualisations use Chart.js; threshold-exceeded count is visible. | `app/Http/Controllers/DashboardController.php`, `resources/views/dashboard.blade.php` |
| Data model (slide 11) | ER diagram and data dictionary map Indonesian table names to the slide's logical names, including `riwayat_pengiriman` → `tracking_events` and `perusahaan_pengiriman` → `carriers`. | `docs/ERD.md` |
| REST API (slides 12–13) | Shipment create/read/update/delete, shipment items, tracking, exceptions, carrier/location create, pagination, validation, authorization and sample error contracts documented; Postman collection expanded. | `routes/api.php`, `app/Http/Resources/ShipmentResource.php`, `docs/API.md`, `postman/CargoTrace.postman_collection.json` |
| Stack/architecture (slides 14–15) | Laravel service layer, Policies, API Resource, Docker, CI configuration, and architecture diagram included. Custom CSS/Blade instead of Tailwind/Vite is explicitly documented. | `app/Services/`, `app/Policies/`, `docs/ARCHITECTURE.md`, `docs/architecture.svg`, `Dockerfile`, `.github/workflows/ci.yml` |
| Security/testing (slide 16) | `.env.example` is the local template and `.env.production.example` sets `APP_DEBUG=false`; demo password is supplied through environment; web login is throttled; added feature/unit tests cover requested business and authorization scenarios. | `.env.example`, `config/cargotrace.php`, `tests/`, `docs/VERIFICATION.md` |
| Deliverables/documentation (slide 18) | English README includes setup, features, test steps, deployment baseline, Attribution, Known limitations, Future work, and architecture diagram; Postman and ERD included. | `README.md`, `docs/` |

## External proof still required before claiming full completion

1. **Live deployment:** no VPS/hosting account, domain, TLS certificate, or deployment credentials were supplied. Therefore no live URL or hosted demo credentials have been created.
2. **Public GitHub and team history:** publish the source in a repository owned by the group and use real, meaningful commits from each member. The archive cannot fabricate genuine contribution history.
3. **Green automated test evidence:** the new tests are present, but the current build workspace lacks `dom`, `mbstring`, and `xmlwriter`, so PHPUnit could not start here. Run the suite locally with required extensions or through GitHub Actions and save a real successful run screenshot/link under `docs/`.
4. **GitHub Actions result:** `.github/workflows/ci.yml` is included but has not run against a public repository from this environment.
5. **Code ownership interview/demo:** each group member must be able to explain assigned services, policies, migrations, API contracts, and business rules. This cannot be scored by inspecting a ZIP.

## Deliberately documented trade-offs / follow-up work

- API authentication remains a custom hashed bearer-token implementation with one active token per user. Sanctum is a recommended future improvement for multi-device tokens/abilities; the brief says Sanctum may be used when needed rather than mandating it outright.
- Existing Blade pages use custom CSS and JavaScript rather than a Tailwind/Vite build pipeline. This is disclosed in the README and architecture documentation.
- Map/weather/news/geocoding services rely on external providers. The application uses synthetic shipment/tracking data and does not claim physical GPS or carrier/customs connectivity.

## Score statement

A numerical score such as **98%** would be misleading until the remaining external evidence and automated test run are complete and until the lecturer assesses code ownership. This package closes several concrete code/documentation gaps and adds the deployment/CI scaffolding, but it does not represent a verified live deployment or a confirmed passing PHPUnit run.
