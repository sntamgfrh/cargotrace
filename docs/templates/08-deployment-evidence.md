# 08 — Deployment Evidence (slides 18, 22, 24)

> Template. Fill after the application is online.

| Item | Value |
|---|---|
| Live URL | https://cargotrace-exx1.ethiodeploy.app |
| Hosting | ethiodeploy.app (PaaS) |
| Date deployed | `<date>` |
| Deployment method | `<docker compose / platform build / manual>` |
| Database | `<MySQL version / managed service>` |
| HTTPS | `<yes/no, provider>` |
| `APP_DEBUG` | `false` |
| Demo accounts created | admin / operator / customer |

## Checks on the live site

| Check | Result | Evidence |
|---|---|---|
| Home page loads from another device/network | | screenshot |
| Login works for all three roles | | screenshot |
| Create shipment + add tracking event works | | screenshot |
| Map tiles and attribution visible | | screenshot |
| Dashboard shows data | | screenshot |
| API reachable (`POST /api/login`) | | Postman screenshot |
| Error page shows no stack trace | | screenshot |

## Commands used

```bash
# paste the real commands you ran on the server
```

## Known issues on the live instance

| Issue | Workaround |
|---|---|
| `<e.g. free tier sleeps after inactivity, first load is slow>` | |
