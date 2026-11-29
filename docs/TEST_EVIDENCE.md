# Test evidence

This file is where the group stores **real** proof that the automated suite passes
(slide 16 / slide 18: "Automated test suite dan test evidence"). Nothing here is
pre-filled: the numbers must come from your own run.

## CI status

After the repository is pushed to GitHub, replace `sntamgfrh/cargotrace` and keep the badge at
the top of `README.md`:

```markdown
[![CargoTrace CI](https://github.com/sntamgfrh/cargotrace/actions/workflows/ci.yml/badge.svg)](https://github.com/sntamgfrh/cargotrace/actions/workflows/ci.yml)
```

## How to produce the evidence

```bash
php artisan config:clear
sh scripts/run-tests-with-evidence.sh      # writes docs/test-results/latest.txt
```

Then:

1. Commit `docs/test-results/latest.txt`.
2. Take a screenshot of the green terminal output (or the green GitHub Actions run) and save it
   as `docs/test-results/green-run.png`.
3. Fill in the table below.

| Date | Where | Result | Evidence |
|---|---|---|---|
| _(fill in)_ | local / GitHub Actions | _N tests, M assertions, 0 failures_ | `docs/test-results/latest.txt`, `green-run.png` |

## What the suite covers (slide 16 mapping)

| Slide 16 requirement | Test class |
|---|---|
| Valid / invalid login, access without login | `RoleAccessTest`, `ApiTokenAccessTest` |
| Shipment CRUD + validation (422) + authorization (403) | `ShipmentApiQualityTest` |
| Customer cannot read another customer's shipment | `ShipmentApiQualityTest`, `RoleAccessTest` |
| Tracking event and invalid status transitions (`created→delivered`, `delivered→created`, duplicates) | `ShipmentLifecycleRulesTest` |
| Chronological tracking order | `UasFlowTest` |
| ETA / delay rule, severity boundaries at 6 h and 24 h, configurable thresholds | `EtaServiceTest` |
| Exception cycle `OPEN → INVESTIGATING → RESOLVED`, no skipping or reopening | `ExceptionLifecycleTest` |
| Exception events appear in the timeline as `exception` events | `ExceptionTimelineTest` |
| Carrier web CRUD (admin only) | `RoleAccessTest` |
| Demo data (land/sea/air, fleet) | `DemoTransportModesTest` |


## Screenshot

![php artisan test](evidence/screenshots/14-tests.png)
