# Evidence Checklist — UAS Brief → Proof

Use this file as the master list. Tick each row only when the proof really exists in the repository or can be shown live. Slide numbers refer to the UAS Final Project Brief.

Status: `[ ]` not done · `[~]` partly · `[x]` done

## A. Product and repository (slide 18)

| # | Requirement | Proof to collect | Where to store | Status |
|---|---|---|---|---|
| A1 | Public GitHub repository | Repository URL; visibility set to Public | README top | [ ] |
| A2 | Meaningful commit history from every member | Screenshot of Insights → Contributors; `git shortlog -sn` output | `docs/evidence/git-contributors.png` | [ ] |
| A3 | Live deployed application | Live URL that opens from a different device | README → Live demo | [ ] |
| A4 | Demo accounts for all 3 roles | Credentials in README (demo instance only) | README | [ ] |
| A5 | English README (problem, features, setup, tests, deployment) | README.md | repo root | [x] |
| A6 | `.env.example` and seed/demo data | Files exist; `.env` is NOT tracked (`git ls-files \| grep .env`) | repo root | [~] |
| A7 | Screenshots (+ optional short demo video) | One per role + key screens | `docs/evidence/screenshots/` | [ ] |

## B. Technical documentation (slide 18)

| # | Requirement | Proof | Where | Status |
|---|---|---|---|---|
| B1 | ERD and data dictionary | ERD image + dictionary | `docs/img/erd.png`, `docs/ERD.md` | [x] |
| B2 | Cardinality and design decisions explained | README → Database design | README | [x] |
| B3 | Architecture diagram | Mermaid + SVG | README, `docs/architecture.svg` | [x] |
| B4 | Postman collection / API docs | Collection JSON + `docs/API.md` | `postman/`, `docs/` | [x] |
| B5 | Automated tests + test evidence | Green run screenshot + `latest.txt` | `docs/test-results/` | [ ] |
| B6 | Known limitations and future work | README section | README | [x] |
| B7 | Attribution for libraries, templates, external code | Filled attribution file | `docs/templates/04-...` | [ ] |

## C. Functional proof (slides 5–10, 22)

| # | Requirement | How to prove | Evidence | Status |
|---|---|---|---|---|
| C1 | All roles and access work | Login as each role; try a forbidden URL | screenshots + `RoleAccessTest` | [ ] |
| C2 | Shipment lifecycle and valid transitions | Create → advance; try an invalid jump | screenshot of the 422 + `ShipmentLifecycleRulesTest` | [ ] |
| C3 | Tracking history not overwritten | Add 2+ events; show both in timeline | timeline screenshot | [ ] |
| C4 | ETA/delay result with reason and values | Shipment with a late ETA | screenshot of delay panel + `EtaServiceTest` | [ ] |
| C5 | Exceptions OPEN → INVESTIGATING → RESOLVED | Walk one exception through all states | screenshots + `ExceptionLifecycleTest` | [ ] |
| C6 | Map with markers, popup, attribution | Shipment map screenshot | screenshot | [ ] |
| C7 | External API handles error | Disable network / bad key; page still loads | screenshot or note in `docs/EXTERNAL_SERVICES.md` | [ ] |
| C8 | Search, filter, sort, server-side pagination | Filter list; show page 2 | screenshots | [ ] |
| C9 | Dashboard from real data | Change data, dashboard changes | before/after screenshots | [ ] |
| C10 | In-app notification and audit log | Trigger event; show both | screenshots | [ ] |

## D. Security and engineering (slides 16, 22, 24)

Fill `docs/templates/06-security-and-quality-checklist.md`, then tick:

| # | Requirement | Status |
|---|---|---|
| D1 | No secret in repository (`.env`, API keys, demo password) | [ ] |
| D2 | Passwords hashed; auth middleware on every private route | [ ] |
| D3 | Authorization checked on the server (policy/middleware) | [ ] |
| D4 | Validation, CSRF, XSS, SQL-injection and mass-assignment protection | [ ] |
| D5 | `php artisan migrate --seed` works on a clean database | [ ] |
| D6 | `php artisan test` passes locally and in CI | [ ] |
| D7 | Another developer can set up the project from the README | [ ] |

## E. Presentation and ownership (slides 19–20)

| # | Requirement | Proof | Status |
|---|---|---|---|
| E1 | Unique group scenario applied | `docs/templates/03-group-scenario.md` filled | [ ] |
| E2 | Each member knows their module | `docs/templates/05-team-contribution-and-ownership.md` | [ ] |
| E3 | Demo script rehearsed | `docs/templates/07-demo-script.md` | [ ] |
| E4 | AI-assisted code verified and explainable | AI usage log in attribution file | [ ] |

## F. Milestones (slide 17)

Optional but useful if the lecturer asks for process evidence: one commit or tag per milestone P8–P15 (`docs/templates/01-requirements-and-use-cases.md` covers P8).
