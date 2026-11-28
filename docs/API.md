# CargoTrace REST API

Base URL: `http://127.0.0.1:8000/api`

All endpoints except `POST /register` and `POST /login` require `Authorization: Bearer <token>`. Requests and responses use JSON. The login endpoint returns `access_token` and `token_type`; the current implementation stores one hashed token per user, so a new login replaces the previous token for that user.

## Authentication

| Method | Endpoint | Description |
|---|---|---|
| POST | `/register` | Register a Customer account. |
| POST | `/login` | Authenticate and issue a bearer token. |
| POST | `/logout` | Revoke the current bearer token. |
| GET | `/user` | Return the authenticated user. |

Login body:

```json
{"email":"operator@cargotrace.test","password":"<CARGOTRACE_DEMO_PASSWORD from local .env>"}
```

## Shipments

| Method | Endpoint | Access |
|---|---|---|
| GET | `/shipments` | All roles; Customer sees only owned shipments. |
| POST | `/shipments` | Administrator, Operator. |
| GET | `/shipments/{id}` | Admin/Operator; owning Customer only. |
| PUT/PATCH | `/shipments/{id}` | Administrator, Operator. |
| DELETE | `/shipments/{id}` | Administrator (soft-archives the shipment). |
| GET | `/shipments/{id}/items` | Admin/Operator; owning Customer. |
| POST | `/shipments/{id}/items` | Administrator, Operator. |
| GET | `/shipments/{id}/tracking` | Admin/Operator; owning Customer. |
| POST | `/shipments/{id}/tracking` | Administrator, Operator. |
| GET | `/shipments/{id}/exceptions` | Admin/Operator; owning Customer. |
| POST | `/shipments/{id}/exceptions` | Administrator, Operator. |
| PATCH | `/exceptions/{id}` | Administrator, Operator. |

### Create shipment

`POST /shipments` requires:

```json
{
  "nomor_resi": "CT-API-2026-001",
  "nama_pengirim": "CargoTrace Sender",
  "telepon_pengirim": "+62210000001",
  "alamat_pengirim": "Jl. Merdeka 1",
  "nama_penerima": "CargoTrace Receiver",
  "telepon_penerima": "+62210000002",
  "alamat_penerima": "Jl. Pelabuhan 2",
  "kota_asal": "Jakarta",
  "negara_asal": "Indonesia",
  "kota_tujuan": "Singapore",
  "negara_tujuan": "Singapore",
  "deskripsi_paket": "Demonstration shipment",
  "berat": 3.5,
  "jenis_layanan": "International Standard",
  "biaya_pengiriman": 150000,
  "customer_id": 3,
  "perusahaan_pengiriman_id": 1,
  "lokasi_asal_id": 1,
  "lokasi_tujuan_id": 2,
  "delay_threshold_hours": 12
}
```

Optional fields include `jenis_barang`, `volume`, `estimasi_keberangkatan`, `perkiraan_tiba`, and `estimated_arrival`.

### Update shipment

`PUT/PATCH /shipments/{id}` accepts partial operational updates, including `perkiraan_tiba`, `estimated_arrival`, `delay_threshold_hours`, `estimasi_keberangkatan`, `catatan`, `perusahaan_pengiriman_id`, `lokasi_asal_id`, and `lokasi_tujuan_id`.

### Add shipment item

`POST /shipments/{id}/items`:

```json
{"nama_barang":"Electronic components","deskripsi":"Protected demo item","kuantitas":2,"berat":1.25,"volume":0.01}
```

### Add tracking event

`POST /shipments/{id}/tracking`:

```json
{
  "status": "booked",
  "lokasi": "Jakarta, Indonesia",
  "keterangan": "Shipment booked at origin facility",
  "waktu_kejadian": "2026-11-25T09:00:00",
  "latitude": -6.2088,
  "longitude": 106.8456
}
```

Accepted event statuses: `created`, `booked`, `picked_up`, `in_transit`, `delivered`. A status event must be the next allowed lifecycle state; same-state duplicates, skipped states, and backward transitions are rejected. Event time must follow the shipment's latest valid event time.

## Related resources

Carrier and location endpoints use dedicated JSON Resources. Carrier fields are returned as `id`, `name`, `code`, `email`, `phone`, `address`, `city`, `country`, `website`, `status`, and optional `shipments_count`. Location fields are returned as `id`, `name`, `type`, `city`, `country`, `address`, `latitude`, `longitude`, and `description`. Tracking resources expose `id`, `shipment_id`, `status`, `event_type`, `location`, `description`, `happened_at`, coordinates and actor. Exception resources expose `id`, `shipment_id`, `type`, `severity`, `status`, `description`, detection/resolution timestamps and actors. Shipment-item resources expose `id`, `shipment_id`, `name`, `description`, `quantity`, `weight`, and `volume`.

| Method | Endpoint | Access |
|---|---|---|
| GET | `/carriers` | Authenticated users. |
| POST | `/carriers` | Administrator. |
| GET | `/locations` | Authenticated users. |
| POST | `/locations` | Administrator. |
| GET | `/geocode?q=Jakarta%2C%20Indonesia` | Authenticated users. |
| GET | `/notifications` | Authenticated user. |
| GET | `/audit-logs` | Administrator. |

Carrier create body example:

```json
{"nama_perusahaan":"Demo Global Logistics","kode_perusahaan":"DGL-01","email":"ops@example.com","telepon":"+62219990000","kota":"Jakarta","negara":"Indonesia","website":"https://example.com"}
```

Location create body example:

```json
{"nama_lokasi":"Jakarta Hub","jenis_lokasi":"WAREHOUSE","kota":"Jakarta","negara":"Indonesia","alamat":"Jl. Pelabuhan 1","latitude":-6.2088,"longitude":106.8456}
```

## Exception workflow

Exception types: `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, `DOCUMENTATION_ISSUE`.

Severity values: `LOW`, `MEDIUM`, `HIGH`. Status values: `OPEN`, `INVESTIGATING`, `RESOLVED`.

`POST /shipments/{id}/exceptions` creates an exception in `OPEN` status. `PATCH /exceptions/{id}` may advance it only through `OPEN → INVESTIGATING → RESOLVED`; skipped, repeated, and reverse transitions return `422`.

## Pagination and filters

Shipment listing supports `search`, `status`, `carrier`, `origin`, `destination`, `date_from`, `date_to`, `delayed`, `sort`, `direction`, and `per_page`. `per_page` is capped at 100. Results are paginated by the server.

## HTTP status conventions and sample errors

- `200` successful read/update.
- `201` resource created.
- `401` missing or invalid authentication token.
- `403` authenticated user lacks the required role/permission.
- `404` resource not found, or a Customer requests a shipment not owned by them.
- `422` request validation or invalid business-rule transition.
- `503` external geocoding service unavailable.

`401` example:

```json
{"message":"Unauthenticated."}
```

`403` example:

```json
{"message":"This action is unauthorized."}
```

`404` example:

```json
{"message":"Not Found"}
```

`422` example (field errors vary with the invalid request):

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "nomor_resi": ["The nomor resi field is required."],
    "berat": ["The berat field must be at least 0.01."]
  }
}
```

The exact Laravel error message text may vary by locale/framework version; clients should rely on the HTTP status and `errors` object rather than parsing the message. Production must use `APP_DEBUG=false` so validation/runtime failures do not expose stack traces.

## Postman

Import `postman/CargoTrace.postman_collection.json`. Set the collection variable `demoPassword` to the local `.env` `CARGOTRACE_DEMO_PASSWORD`. Run the Administrator login request to populate `token`; run the Customer login request to populate `customerToken` for the ownership/role tests. Set `shipmentId`, `foreignShipmentId`, `customerId`, `carrierId`, `locationId`, and `exceptionId` to existing local records before running resource-specific examples.
