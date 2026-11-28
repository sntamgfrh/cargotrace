# CargoTrace Data Model and Data Dictionary

The logical model follows the UAS brief. Existing Indonesian table names are retained to avoid a destructive schema rename; the following table maps the implementation to the names used in slide 11.

## Logical ERD

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : customer
    USERS ||--o{ TRACKING_EVENTS : creates
    USERS ||--o{ SHIPMENT_EXCEPTIONS : reports_or_resolves
    USERS ||--o{ AUDIT_LOGS : acts
    USERS ||--o{ NOTIFICATIONS : receives
    CARRIERS ||--o{ SHIPMENTS : handles
    LOCATIONS ||--o{ SHIPMENTS : origin_or_destination
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : contains
    SHIPMENTS ||--o{ TRACKING_EVENTS : records
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : has
    SHIPMENTS ||--o{ TRANSPORT_STAGES : uses
    ARMADA ||--o{ TRANSPORT_STAGES : assigned
    LOCATIONS ||--o{ ROUTES : route_origin
    LOCATIONS ||--o{ ROUTES : route_destination

    USERS {
      bigint id PK
      string email UK
      string name
      string peran
    }
    SHIPMENTS {
      bigint id PK
      bigint customer_id FK
      bigint perusahaan_pengiriman_id FK
      bigint lokasi_asal_id FK
      bigint lokasi_tujuan_id FK
      string nomor_resi UK
      string status
      datetime perkiraan_tiba
      datetime estimated_arrival
    }
    CARRIERS {
      bigint id PK
      string kode_perusahaan UK
      string nama_perusahaan
    }
    LOCATIONS {
      bigint id PK
      string nama_lokasi
      decimal latitude
      decimal longitude
    }
    SHIPMENT_ITEMS {
      bigint id PK
      bigint shipment_id FK
      string nama_barang
      integer kuantitas
    }
    TRACKING_EVENTS {
      bigint id PK
      bigint pengiriman_id FK
      bigint user_id FK
      string status
      string jenis_event
      datetime waktu_kejadian
    }
    SHIPMENT_EXCEPTIONS {
      bigint id PK
      bigint shipment_id FK
      bigint created_by FK
      bigint resolved_by FK
      string jenis
      string severity
      string status
    }
    ARMADA {
      bigint id PK
      bigint perusahaan_pengiriman_id FK
      string kode_armada UK
      string jenis_transportasi
    }
    TRANSPORT_STAGES {
      bigint id PK
      bigint pengiriman_id FK
      bigint armada_id FK
      integer urutan
    }
    ROUTES {
      bigint id PK
      bigint lokasi_asal_id FK
      bigint lokasi_tujuan_id FK
      string kode_rute UK
    }
    NOTIFICATIONS {
      uuid id PK
      string notifiable_type
      bigint notifiable_id
      datetime read_at
    }
    AUDIT_LOGS {
      bigint id PK
      bigint user_id FK
      string aksi
      string entity_type
      bigint entity_id
    }
```

## Slide-to-database table mapping

| UAS slide 11 name | Physical table | Purpose |
|---|---|---|
| `users` | `users` | User identities, password hashes, roles, contact/profile attributes. |
| `shipments` | `shipments` | Main shipment record, current status, sender/receiver, route references, target/estimated arrival and delay threshold. |
| `shipment_items` | `shipment_items` | Item rows belonging to a shipment. |
| `carriers` | `perusahaan_pengiriman` | Logistics carrier/company master data. |
| `locations` | `lokasi` | Origin/destination hubs with optional coordinates. |
| `tracking_events` | `riwayat_pengiriman` | Append-only shipment tracking history and event type. |
| `shipment_exceptions` | `shipment_exceptions` | Exception type, severity, lifecycle status and resolution metadata. |
| `notifications` | `notifications` | Laravel database notifications addressed through polymorphic `notifiable` columns. |
| `audit_logs` | `audit_logs` | Actor, action, target entity, JSON details, IP address and timestamps. |

Additional implementation tables: `armada` stores fleet units; `tahapan_transportasi` associates a shipment with ordered transport stages/fleet units; `rute_pengiriman` stores reusable location-to-location routes; `kurir` is a legacy courier master table and is not currently part of the shipment foreign-key path.

## Data dictionary

### `users`

| Column | Type / constraint | Meaning |
|---|---|---|
| `id` | bigint PK | User identifier. |
| `name` | string | Display name. |
| `email` | string, unique | Login identity. |
| `password` | string | Password hash; never store plaintext. |
| `peran` | string | `administrator`, `operator_logistik`, or `pelanggan`. |
| `telepon`, `alamat`, `avatar_path` | nullable strings/text | Optional contact and profile data. |
| `api_token_hash` | nullable unique string(64) | SHA-256 hash for the current custom bearer token. One active API token is currently stored per user. |

### `shipments`

| Column | Type / constraint | Meaning |
|---|---|---|
| `id` | bigint PK | Shipment identifier. |
| `nomor_resi` | unique string | Public shipment/reference number. |
| `customer_id` | nullable FK → `users.id` | Customer who owns the shipment. |
| `perusahaan_pengiriman_id` | nullable FK → `perusahaan_pengiriman.id` | Carrier reference. |
| `lokasi_asal_id`, `lokasi_tujuan_id` | nullable FK → `lokasi.id` | Origin and destination. |
| Sender/receiver fields | string/text | Contact names, phone numbers and addresses. |
| Route fields | strings | Origin and destination city/country snapshots. |
| `deskripsi_paket`, `jenis_barang` | text/string | Cargo description and type. |
| `berat`, `volume`, `biaya_pengiriman` | decimal | Cargo and service measures. |
| `status` | string | Current lifecycle state. Allowed forward flow: `created` → `booked` → `picked_up` → `in_transit` → `delivered`. |
| `estimasi_keberangkatan` | nullable timestamp | Planned departure. |
| `perkiraan_tiba` | nullable timestamp | Expected arrival target. |
| `estimated_arrival` | nullable timestamp | Latest operational ETA. |
| `delay_threshold_hours` | nullable unsigned small integer | Per-shipment delay escalation threshold. |
| `waktu_dikirim`, `waktu_diterima` | nullable timestamps | Departure and delivery completion times. |
| `deleted_at` | nullable timestamp | Soft-delete marker; API archive does not hard-delete. |

### `riwayat_pengiriman` (`tracking_events`)

| Column | Type / constraint | Meaning |
|---|---|---|
| `id` | bigint PK | Event identifier. |
| `pengiriman_id` | FK → `shipments.id`, cascade delete | Parent shipment. |
| `user_id` | nullable FK → `users.id`, null on delete | User who recorded the event. |
| `status` | string | Shipment lifecycle status after event. |
| `jenis_event` | string, default `status_update` | Event discriminator; normal tracking events use `status_update`. Exception records are stored in `shipment_exceptions` and merged into the rendered timeline as `EXCEPTION` entries. |
| `waktu_kejadian` | timestamp | Event occurrence time; must not precede the last tracking event. |
| `lokasi`, `keterangan` | string/text | Location label and event description. |
| `latitude`, `longitude` | nullable decimal(10,7) | Optional map coordinates. |

### `perusahaan_pengiriman` (`carriers`)

| Column | Type / constraint | Meaning |
|---|---|---|
| `id` | bigint PK | Carrier identifier. |
| `kode_perusahaan` | unique string | Carrier code. |
| `nama_perusahaan` | string | Carrier display name. |
| `email`, `telepon`, `website` | nullable strings | Contact details. |
| `alamat`, `kota`, `negara` | nullable text/string | Registered location. |
| `status` | string, default `aktif` | Active/inactive flag. |

### `lokasi` (`locations`)

| Column | Type / constraint | Meaning |
|---|---|---|
| `id` | bigint PK | Location identifier. |
| `nama_lokasi`, `jenis_lokasi` | strings | Hub/port/airport/warehouse name and type. |
| `kota`, `negara` | strings | Location context. |
| `alamat`, `keterangan` | nullable text | Optional address and notes. |
| `latitude`, `longitude` | nullable decimal(10,7) | WGS84 coordinates used by Leaflet maps. |

### `shipment_items`

`id` is the primary key; `shipment_id` references `shipments.id` with cascade delete. The row stores `nama_barang`, optional `deskripsi`, `kuantitas`, optional `berat`, optional `volume`, and timestamps.

### `shipment_exceptions`

`id` is the primary key; `shipment_id` references `shipments.id` with cascade delete; `created_by` and `resolved_by` reference `users.id` and become null if the user is deleted. The row stores `jenis`, `severity`, `status`, `deskripsi`, `detected_at`, `resolved_at`, and timestamps. Exception status must progress `OPEN` → `INVESTIGATING` → `RESOLVED`; a resolved exception is terminal.

### Operational/support tables

| Physical table | Key columns and constraints | Meaning |
|---|---|---|
| `armada` | `id` PK; `perusahaan_pengiriman_id` nullable FK; unique `kode_armada`; `jenis_transportasi` enum (`truk`, `kapal_laut`, `pesawat`) | Carrier-owned transport fleet. |
| `tahapan_transportasi` | `id` PK; `pengiriman_id` FK; `armada_id` FK; unique (`pengiriman_id`, `urutan`) | Ordered shipment transport legs. |
| `rute_pengiriman` | `id` PK; unique `kode_rute`; origin/destination FKs to `lokasi`; `jarak_km`, `estimasi_waktu` | Reusable route definition. |
| `notifications` | UUID PK; polymorphic `notifiable_type` + `notifiable_id`; `data`; `read_at` | Laravel in-app notifications. |
| `audit_logs` | `id` PK; nullable `user_id` FK; `aksi`, `entity_type`, `entity_id`, JSON `detail`, `ip_address` | Audit history for important mutations. |
| `kurir` | `id` PK; unique email; courier identity/contact/vehicle/status fields | Legacy courier directory; it currently has no direct FK to shipment or fleet. |

## Relationship and integrity notes

Operational indexes are added by `2026_11_25_090000_add_operational_indexes_to_cargotrace_tables.php`:

| Index | Columns | Query supported |
|---|---|---|
| `shipments_status_created_at_index` | `shipments(status, created_at)` | Dashboard status counts and recent shipment filtering. |
| `shipments_customer_status_index` | `shipments(customer_id, status)` | Customer-owned shipment lists grouped/filtered by status. |
| `tracking_shipment_happened_at_index` | `riwayat_pengiriman(pengiriman_id, waktu_kejadian)` | Chronological timeline retrieval for one shipment. |
| `exceptions_shipment_detected_at_index` | `shipment_exceptions(shipment_id, detected_at)` | Exception timeline retrieval for one shipment. |

Unique constraints include user email, shipment reference number, carrier code, fleet code, route code, API token hash, and transport-stage order within a shipment. Foreign-key constraints protect shipment ownership, carrier/location references, tracking events, items, exceptions, fleet assignments, and audit actors. Laravel's polymorphic notification relation uses a composite morph index.

- A customer can own many shipments; each shipment optionally references one customer.
- A carrier can process many shipments and own multiple fleet units.
- A shipment can contain many items, tracking events, exception records, and transport stages.
- Each transport stage references one fleet unit; stage order is unique within a shipment.
- Origin and destination are separate relationships to the same `lokasi` table.
- Shipment and tracking history foreign keys preserve referential integrity; shipment records use soft deletion.
- Do not rename physical tables to English without a dedicated migration and compatibility plan. The mapping above is the presentation-level vocabulary requested by slide 11.
