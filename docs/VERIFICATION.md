# Verification and Test Evidence

**Last updated:** 28 November 2026
**Important:** this document separates checks that were actually run from checks that are still pending. Nothing is claimed as passing without evidence.

## Automated test suite (PHPUnit)

| Item | Value |
|---|---|
| Date of run | 28 November 2026 |
| Environment | Local machine (Windows, Laragon), PHP ``, in-memory SQLite |
| Command | `php artisan test` |
| Result | **41 passed (266 assertions), 0 failed** |
| Evidence | `docs/test-results/latest.txt` and `docs/test-results/test-run-green.png` |

All feature and unit test classes passed: `EtaServiceTest`, `AdminNotificationTest`, `ApiTokenAccessTest`, `DemoTransportModesTest`, `ExceptionLifecycleTest`, `ExceptionTimelineTest`, `RoleAccessTest`, `ShipmentApiQualityTest`, `ShipmentLifecycleRulesTest`, `UasFlowTest` and the two default example tests.

The four `RoleAccessTest` methods that an earlier cache file recorded as failing (`test_three_login_pages_exist`, `test_administrator_pages_all_render`, `test_operator_has_own_pages_and_cannot_enter_administrator_pages`, `test_customer_pages_render_and_only_show_own_data`) now pass.

Note: the test run applies all migrations (including the additive index migration) on in-memory SQLite. It has not yet been verified against a MySQL database.

## Test scenarios covered

- Authentication: valid and invalid web login, guest redirected to login, missing and invalid Bearer token rejected, valid token reads the current user.
- Shipment invalid transitions: `CREATED → DELIVERED`, `DELIVERED → CREATED`, and a duplicate same-state tracking event.
- Tracking events cannot be older than the latest event; exception events do not block later status events.
- Shipment API create, update, archive/delete, item creation and audit logging.
- API validation failure (`422`), role denial (`403`) and a Customer reading another Customer's shipment (`404`).
- Carrier and location API creation.
- Exception lifecycle `OPEN → INVESTIGATING → RESOLVED`, plus rejection of skipped and reverse transitions.
- ETA/delay rule, severity boundaries at 6 and 24 hours, and configured boundary overrides (group scenario).
- Role-based access for Administrator, Operator and Customer pages, and ownership of customer data.

Relevant test files:

- `tests/Feature/ShipmentLifecycleRulesTest.php`
- `tests/Feature/ShipmentApiQualityTest.php`
- `tests/Feature/ExceptionLifecycleTest.php`
- `tests/Feature/ExceptionTimelineTest.php`
- `tests/Feature/ApiTokenAccessTest.php`
- `tests/Feature/RoleAccessTest.php`
- `tests/Unit/EtaServiceTest.php`

## Other checks completed (build workspace, 25 November 2026)

| Check | Result | Evidence/notes |
|---|---|---|
| PHP syntax lint | Passed | `php -l` completed successfully for PHP files under `app`, `bootstrap`, `config`, `database`, `public`, `routes`, and `tests`. |
| Laravel route registration | Passed | `php artisan route:list --except-vendor` reported 99 route entries. |
| Blade template compilation | Passed | Laravel's `BladeCompiler` compiled 52 Blade templates. |
| Login-page HTTP smoke check | Passed | `/administrator/login`, `/operator/login` and `/customer/login` each returned HTTP 200. |
| Postman collection syntax | Passed | `postman/CargoTrace.postman_collection.json` parses as JSON and contains 30 requests in 5 folders. |
| Controller action mapping | Passed | Controller actions in the route collection resolve to existing classes and methods. |
| ETA severity smoke check | Passed | LOW at 6 hours, MEDIUM at 24 hours, HIGH above 24 hours; overridden 12/18-hour scenario respected. |

## Checks still pending

| Check | Status | What is needed |
|---|---|---|
| GitHub Actions CI | Configured, not yet executed | Push to the public repository and save the URL or screenshot of a green run (for example `docs/evidence/ci-run.png`). Do not show a green badge before a real run succeeds. |
| Docker image / Compose deployment | Not run | Run `docker compose up -d --build` on a machine with Docker and record the result. |
| Live deployment | Not done | Deploy to a VPS or cloud service with HTTPS, seed demo accounts and record the live URL in `README.md`. |
| Index migration on MySQL | Not verified | Run `php artisan migrate` on the project MySQL database and check with `php artisan migrate:status`. |

## Re-run tests locally or in CI

Use PHP 8.3+ with the required extensions (`dom`, `mbstring`, `xmlwriter`, `pdo_sqlite`, `curl`, and the Laravel core extensions), then run:

```bash
composer install
php artisan test
```

To store the output as evidence:

```bash
sh scripts/run-tests-with-evidence.sh
```

On Windows PowerShell, without `sh`:

```powershell
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8
php artisan test *>&1 | Tee-Object docs\test-results\latest.txt
```

Never run the automated tests against production data.

## Packaging notes

- Exception changes are written to the timeline as `exception` events (`ExceptionService`); covered by `tests/Feature/ExceptionTimelineTest.php`.
- `.env.example` (local) and `.env.production.example` (`APP_DEBUG=false`) are provided, together with test-evidence tooling (`scripts/run-tests-with-evidence.sh`, `docs/TEST_EVIDENCE.md`), `docs/INTERVIEW_GUIDE.md` and error response examples in the Postman collection.
- The real `.env` and API keys are not part of the repository.