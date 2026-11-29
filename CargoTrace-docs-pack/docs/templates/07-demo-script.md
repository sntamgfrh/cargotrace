# 07 — Live Demo Script (slide 19)

> Template. Rehearse with a timer. Keep a second browser profile logged in as another role so you do not waste time logging in and out.

Target length: `<10>` minutes · Presenter: `<name>` · Backup (if live site fails): local copy at `<http://127.0.0.1:8000>`

## Before you start

- [ ] Fresh seed data loaded; group scenario values set (`03-group-scenario.md`).
- [ ] Postman collection imported; tokens saved.
- [ ] Internet works (map tiles, weather); a screenshot of each map is ready in case it does not.

## Steps

| # | Step | Role | Say / show | Expected result | Done |
|---|---|---|---|---|---|
| 1 | Log in and show role-specific menu | Operator | "Each role sees different pages." | Operator menu | [ ] |
| 2 | Create a shipment (scenario route) | Operator | Fields, carrier, origin/destination | Status `CREATED`, first event | [ ] |
| 3 | Advance status step by step | Operator | `CREATED → BOOKED → PICKED_UP` | Timeline grows; old events stay | [ ] |
| 4 | Try an invalid jump (e.g. to `DELIVERED`) | Operator | "Backend rejects it." | Validation error, nothing saved | [ ] |
| 5 | Show timeline and map | Operator | Markers, popup, attribution | Current location = latest event | [ ] |
| 6 | Trigger a delay (late ETA) | Operator | Reason, hours, severity, threshold | Delayed + severity shown | [ ] |
| 7 | Create and progress an exception | Operator | `OPEN → INVESTIGATING → RESOLVED` | Timestamps stored | [ ] |
| 8 | Customer view | Customer | Own shipment only; try another id | Own data; other id → 404 | [ ] |
| 9 | Dashboard | Admin | Numbers change after steps 2–7 | Live metrics | [ ] |
| 10 | Audit log and notification | Admin | Actor, action, entity, time | Entries from this demo | [ ] |
| 11 | API in Postman | — | Login → list → add tracking → 401/403/404/422 | Correct codes | [ ] |
| 12 | Run tests | — | `php artisan test` | All pass | [ ] |

## If the lecturer changes a requirement

Likely: change delay threshold, severity boundaries, or add an exception type. Where to edit: see `03-group-scenario.md` and `docs/INTERVIEW_GUIDE.md`. Practice each change once and re-run `php artisan test`.
