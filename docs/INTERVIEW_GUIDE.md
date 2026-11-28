# Code ownership interview guide (slides 19–20)

Every member should be able to open these files and explain them without reading line by line.

## 1. Where each rule lives

| Question | File | What to explain |
|---|---|---|
| How is an invalid status prevented? | `app/Services/ShipmentLifecycleService.php` | `TRANSITIONS` is a state machine; only the next step is accepted, same status = duplicate, `delivered` is terminal. Called by `TrackingService` for both web and API. |
| Why can't a resolved exception be reopened? | `app/Services/ExceptionService.php` | `TRANSITIONS`: OPEN→INVESTIGATING→RESOLVED. Every change also writes an `exception` event to the timeline. |
| How is a delay computed? | `app/Services/EtaService.php` | ETA > expected arrival ⇒ delayed; hours = difference; severity from config bands; `delay_reason` explains the values used. |
| Where is the threshold configured? | `config/cargotrace.php` + `.env` | `CARGOTRACE_DELAY_THRESHOLD_HOURS`, `CARGOTRACE_SEVERITY_LOW_MAX_HOURS`, `CARGOTRACE_SEVERITY_MEDIUM_MAX_HOURS`. A shipment can override its own `delay_threshold_hours`. |
| How is authorization done? | `app/Policies/*`, `app/Http/Middleware/RoleMiddleware.php`, `routes/web.php`, `routes/api.php` | Route middleware by role + policies (customer sees only own shipments). Hiding buttons is never the only protection. |
| Why `hasMany`? | `app/Models/Pengiriman.php` | One shipment has many tracking events (`riwayat`), exceptions and items; each child row has one `shipment` FK. |
| What happens if validation is removed? | Controllers / `app/Http/Resources` / services | Invalid status or bad data would reach the DB; tests `ShipmentLifecycleRulesTest` and `ShipmentApiQualityTest` would fail. |
| How is the API token handled? | `app/Http/Middleware/ApiTokenMiddleware.php`, `ApiAuthController` | Bearer token, only the SHA-256 hash is stored. Sanctum would be the production-grade alternative (see README, Future work). |

## 2. Live-change recipes (be ready to do them in ~2 minutes)

**Change the delay threshold for the group scenario (12 / 18 / 24 h)**

1. Edit `.env`: `CARGOTRACE_DELAY_THRESHOLD_HOURS=18`.
2. `php artisan config:clear`.
3. New shipments get 18 h. Existing ones keep their own value; change it on the shipment page
   ("Ambang Keterlambatan") or `PATCH /api/shipments/{id}` with `delay_threshold_hours`.

**Change the severity bands** (e.g. LOW ≤ 4 h, MEDIUM ≤ 12 h): set
`CARGOTRACE_SEVERITY_LOW_MAX_HOURS=4` and `CARGOTRACE_SEVERITY_MEDIUM_MAX_HOURS=12`, then
`php artisan config:clear`. `EtaServiceTest` has a test that changes the bands.

**Add an exception type** (e.g. `STRIKE`): add it to `ExceptionService::TYPES` and a label in
`app/Support/Label.php::jenisKendala()`. Validation (`Rule::in`) already reads the constant.

**Allow one more status transition**: edit `ShipmentLifecycleService::TRANSITIONS`
(e.g. `'picked_up' => ['in_transit', 'booked']`) and update `ShipmentLifecycleRulesTest`.

**Run only one test class**: `php artisan test --filter=EtaServiceTest`.

## 3. Likely questions and short answers

- *Why a service layer?* Controllers only handle HTTP; rules are reusable by web and API and unit-testable.
- *How do you stop customer A reading customer B's shipment?* Query scoped to `customer_id` (web) and policy/ownership check returning 404 (API); covered by tests.
- *What prevents SQL injection / mass assignment / XSS?* Eloquent bindings, `$fillable`, Blade `{{ }}` escaping, CSRF on web forms.
- *Why are tracking events not updated in place?* They are history; a new status adds a row.
- *Why is weather not used for delay prediction?* Brief slide 9: weather is context only.

## 4. Honest limitations to mention

Own bearer tokens instead of Sanctum; custom CSS/Blade instead of Tailwind; no live GPS; demo data is synthetic. See README → Known limitations.
