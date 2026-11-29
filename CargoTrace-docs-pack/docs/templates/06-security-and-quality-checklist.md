# 06 — Security and Quality Checklist (slides 16, 22, 24)

> Template. For each row write how you checked it and where the proof is. Do not tick a row you have not actually verified.

| # | Requirement | How verified | Proof (file / test / screenshot) | Done |
|---|---|---|---|---|
| 1 | Passwords are hashed | `<e.g. User model casts password as hashed; DB shows hash>` | | [ ] |
| 2 | Auth middleware on private routes | `php artisan route:list` | `docs/evidence/route-list.txt` | [ ] |
| 3 | Role check on the server | Open admin URL as customer → 403/redirect | `RoleAccessTest` | [ ] |
| 4 | Customer cannot read another customer's shipment | Request another id → 404 | `ShipmentApiQualityTest` | [ ] |
| 5 | Request validation on every write endpoint | Send bad payload → 422 | `ShipmentApiQualityTest` | [ ] |
| 6 | CSRF token on web forms | `@csrf` present in forms | `<grep result>` | [ ] |
| 7 | XSS: output escaped (`{{ }}`, no unescaped user data) | `grep -rn "{!!" resources/views` and review each hit | | [ ] |
| 8 | SQL injection: Eloquent / bound parameters only | `grep -rn "DB::raw\|whereRaw" app` and review | | [ ] |
| 9 | Mass assignment: `$fillable` defined on models | review `app/Models/` | | [ ] |
| 10 | `.env` and API keys not in Git | `git ls-files \| grep "^.env"` shows only the `*.example` files | | [ ] |
| 11 | No secret in Git history | `git log -p \| grep -i "password\|api_key"` reviewed | | [ ] |
| 12 | `APP_DEBUG=false` in production | live site shows no stack trace on error | | [ ] |
| 13 | Error responses do not leak stack traces | call API with invalid data | | [ ] |
| 14 | Login is rate limited | `throttle` on login routes | `routes/web.php` | [ ] |
| 15 | Migrations and seeders run on a clean DB | `php artisan migrate:fresh --seed` on a **test** database | | [ ] |
| 16 | Tests pass | `php artisan test` | `docs/test-results/latest.txt` | [ ] |
| 17 | CI is green | GitHub Actions run | `docs/test-results/green-run.png` | [ ] |

## Issues found and fixed

| Issue | Where | Fix | Commit |
|---|---|---|---|
| `<none or fill in>` | | | |
