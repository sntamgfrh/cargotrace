# 05 — Team Contribution and Code Ownership (slides 19–21)

> Template. Individual grades can differ from the group grade based on Git contribution and the interview.

## 1. Module ownership

| Member | Student ID | Modules / files owned | Can explain (tick when rehearsed) |
|---|---|---|---|
| `<name>` | `<id>` | `<e.g. ShipmentService, ShipmentLifecycleService, shipment migrations>` | [ ] flow [ ] validation [ ] authorization |
| `<name>` | `<id>` | `<e.g. API controllers, Resources, Postman>` | [ ] flow [ ] validation [ ] authorization |
| `<name>` | `<id>` | `<e.g. Map, external APIs, dashboard>` | [ ] flow [ ] validation [ ] authorization |

## 2. Git contribution snapshot

Run and paste the output:

```bash
git shortlog -sn --all
git log --oneline --author="<name>" | wc -l
```

| Member | Commits | Main areas of work |
|---|---|---|
| `<name>` | `<n>` | `<...>` |

Screenshot of GitHub → Insights → Contributors: `docs/evidence/git-contributors.png`

## 3. Milestone log (slide 17)

| Milestone | Planned content | Commit / tag / date | Done by |
|---|---|---|---|
| P8 | Requirement, use case, ERD, architecture, repo, setup/auth | `<hash>` | |
| P9 | Shipment, carrier, location, role/permission | | |
| P10 | Tracking events, timeline, status transition | | |
| P11 | ETA/delay, exceptions, REST API | | |
| P12 | Map + external API | | |
| P13 | Dashboard, charts, search/filter, notification | | |
| P14 | Security hardening + automated tests | | |
| P15 | Deployment, English README, API docs, final QA | | |

## 4. Interview preparation (sample questions from slide 19)

For each question write a 2–3 sentence answer and the file where you would show it.

| Question | Short answer | File to open |
|---|---|---|
| Why is `shipments → tracking_events` a `hasMany`? | | `app/Models/Pengiriman.php` |
| What happens if validation is removed? | | `<controller / request>` |
| How are invalid status transitions prevented? | | `ShipmentLifecycleService` |
| How do you change the delay threshold for a new scenario? | | `config/cargotrace.php`, `.env` |
| How is a customer stopped from reading another customer's shipment? | | `PengirimanPolicy` |
| Why is the business logic in services and not controllers? | | `app/Services/` |
