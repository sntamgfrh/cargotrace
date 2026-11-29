# 03 — Unique Group Scenario (slides 20 and 23)

> Template. Copy the values your lecturer gave your group. The lecturer may change them during the interview, so know where each one lives in the code.

| Item | Value given to our group | Where it is configured |
|---|---|---|
| Group | `<A/B/C/...>` | — |
| Main route | `<e.g. Southeast Asia → Europe>` | seed data (`database/seeders/DatabaseSeeder.php`) |
| Delay threshold | `<12 / 18 / 24>` hours | `.env` → `CARGOTRACE_DELAY_THRESHOLD_HOURS`; per shipment `delay_threshold_hours` |
| Severity boundaries | LOW ≤ `<6>` h, MEDIUM ≤ `<24>` h, HIGH above | `.env` → `CARGOTRACE_SEVERITY_LOW_MAX_HOURS`, `CARGOTRACE_SEVERITY_MEDIUM_MAX_HOURS` |
| Main exception type | `<CUSTOMS_HOLD / WEATHER_DELAY / DOCUMENTATION_ISSUE / ...>` | `ExceptionService`, exception form |
| KPI | `<on-time delivery rate / average delay duration / exception resolution time>` | `DashboardController` |
| Carriers | `<names>` | seeder |
| Extra requirement | `<anything the lecturer added>` | `<file>` |

## How to change each value live (practice this)

1. Edit `.env`.
2. Run `php artisan config:clear`.
3. Reload the page and show the new result.

## Consistency check

- [ ] Seed data uses the route and carriers above.
- [ ] README and demo script mention the same threshold.
- [ ] A test exists for the threshold value (`EtaServiceTest`).
