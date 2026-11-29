# 01 — Requirements and Use Cases (P8)

> Template. Replace every `<...>`. Keep it short; one page is enough.

## 1. Project summary

- Project: CargoTrace
- Group: `<group letter/number>`
- Members: `<name (ID)>`, `<name (ID)>`

## 2. Functional requirements

| ID | Requirement | Role | Priority (Must/Should/Could) | Implemented in |
|---|---|---|---|---|
| FR-01 | Users log in and see only what their role allows | All | Must | `AuthController`, `RoleMiddleware` |
| FR-02 | Operator creates and updates shipments | Operator | Must | `<file>` |
| FR-03 | Operator adds tracking events; history is never overwritten | Operator | Must | `TrackingService` |
| FR-04 | Customer views own shipments, timeline and map | Customer | Must | `<file>` |
| FR-05 | System flags delay and severity by rule | System | Must | `EtaService` |
| FR-06 | Operator manages exceptions through OPEN/INVESTIGATING/RESOLVED | Operator | Must | `ExceptionService` |
| FR-07 | Admin manages carriers, locations, users; views audit log | Admin | Must | `<file>` |
| FR-08 | Dashboard shows live metrics | Admin/Operator | Must | `DashboardController` |
| FR-09 | `<your own>` | | | |

## 3. Non-functional requirements

| ID | Requirement | How it is met |
|---|---|---|
| NFR-01 | Authorization enforced server-side | Policies + middleware |
| NFR-02 | Secrets are not stored in the repository | `.env` ignored, `.env.example` provided |
| NFR-03 | External services fail gracefully | Timeouts and fallback messages |
| NFR-04 | Responsive UI | `<describe>` |

## 4. Use cases

### UC-01 `<Add tracking event>`

| Field | Description |
|---|---|
| Actor | Logistics Operator |
| Precondition | Operator is logged in; shipment exists and is not DELIVERED |
| Main flow | 1. Open shipment. 2. Choose next status, time, location. 3. Submit. 4. System validates transition and time order. 5. Event is saved, audit and notification created. |
| Alternative flow | Invalid transition or earlier timestamp → system returns validation error and saves nothing. |
| Postcondition | Timeline shows the new event; current status updated. |

### UC-02 `<View own shipment>` (copy the table above)

### UC-03 `<Resolve exception>` (copy the table above)

## 5. Use case diagram (optional)

Insert an image or Mermaid block:

```mermaid
flowchart LR
    Admin((Administrator)) --> M[Manage carriers, locations, users]
    Admin --> AU[View audit log]
    Op((Operator)) --> S[Create / update shipment]
    Op --> T[Add tracking event]
    Op --> E[Manage exception]
    Cu((Customer)) --> V[View own shipment, timeline, map]
```
