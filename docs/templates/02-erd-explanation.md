# 02 — ERD Explanation in Your Own Words (slide 11)

> Template. The brief says each student must be able to explain cardinality and design decisions. Write short answers in your own words; the interview will ask about them.

ERD image: `../img/erd.png` · Full dictionary: `../ERD.md`

## 1. Cardinality explained

| Relationship | Cardinality | Why this way (1–2 sentences) | Eloquent method |
|---|---|---|---|
| users → shipments | 1 : N | `<...>` | `User::shipments()` / `Pengiriman::customer()` |
| carriers → shipments | 1 : N | `<...>` | `<...>` |
| locations → shipments (origin, destination) | 1 : N ×2 | `<why two foreign keys to one table?>` | `Pengiriman::lokasiAsal()`, `lokasiTujuan()` |
| shipments → shipment_items | 1 : N | `<...>` | `<...>` |
| shipments → tracking_events | 1 : N | `<why hasMany and not hasOne?>` | `<...>` |
| shipments → shipment_exceptions | 1 : N | `<...>` | `<...>` |
| users → audit_logs | 1 : N | `<...>` | `<...>` |

## 2. Design decisions

| Decision | Alternative considered | Reason we chose it |
|---|---|---|
| Tracking events are append-only | Update one status column only | `<keeps history for the timeline>` |
| Soft delete on shipments | Hard delete | `<...>` |
| Status stored as string, rules in service | DB enum | `<...>` |
| Indonesian table names kept | Rename to English | `<avoid destructive migration>` |
| `<your decision>` | | |

## 3. Constraints and indexes

| Table | Unique | Foreign keys (on delete) | Index | Reason |
|---|---|---|---|---|
| shipments | `nomor_resi` | customer, carrier, origin, destination | `(status, created_at)`, `(customer_id, status)` | `<...>` |
| riwayat_pengiriman | — | shipment (cascade), user (set null) | `(pengiriman_id, waktu_kejadian)` | `<...>` |
| `<table>` | | | | |

## 4. Differences between the ERD and the real schema

List anything the simple ERD leaves out (for example `armada`, `tahapan_transportasi`, `rute_pengiriman`, `kurir`) and why.
