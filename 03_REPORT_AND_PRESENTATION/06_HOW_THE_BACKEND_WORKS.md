# JSON API

All routes use 02_WEBSITE_FILES/04_PHP_DATABASE_CONNECTION_AND_CRUD.php. Responses are JSON. The frontend and API must share an origin.

## Resources

`customers`, `sections`, `employees`, `bottles`, `reservations`, and `reservation_bottles` each support GET, POST, PUT, and DELETE. `roles` and `dashboard` support GET only.

| Method | Example URL | Action |
| --- | --- | --- |
| GET | api.php?entity=customers | List records |
| POST | api.php?entity=customers | Create a record |
| PUT | api.php?entity=customers&id=4 | Replace all editable fields |
| DELETE | api.php?entity=customers&id=4 | Delete one record |

GET returns `{"data": [...], "csrf": "session token"}`. Dashboard data is one object. POST returns status 201 with a message and new ID. PUT and DELETE return status 200. Unknown records return 404. Invalid inputs return 422. Duplicate and referenced-record conflicts return 409. Database setup failures return 503.

## CSRF protection

First send a GET request and retain its session cookie. Include the returned token in the `X-CSRF-Token` header for POST, PUT, and DELETE. Send JSON with Content-Type application/json. The application uses fetch with the same-origin session automatically.

## Example request bodies

```json
{"name":"Demo Guest","phone":"334-555-0199","email":"guest@example.com"}
```

```json
{"name":"Garden Booth","capacity":6,"price":"175.00"}
```

```json
{"name":"Demo Employee","role_id":1,"phone":"334-555-0198","hourly_rate":"18.00","active":1}
```

```json
{"name":"Demo Bottle","category":"Tequila","price":"200.00"}
```

```json
{"customer_id":1,"section_id":3,"employee_id":null,"event_date":"2026-12-05","guests":4,"status":"Booked","section_price":"125.00","notes":"Birthday"}
```

```json
{"reservation_id":1,"bottle_id":2,"quantity":1,"unit_price":"225.00"}
```

IDs must refer to records in your own database. Every editable field is required in a POST or PUT object. Optional employee assignment uses null or an empty string. Empty phone is allowed for employees, and email may be empty. A customer phone is required.

Amounts allow up to six digits before the decimal point and at most two decimal places. Quantities and capacities must be positive whole numbers. Dates use YYYY-MM-DD. Reservation statuses are Booked, Checked in, or Cancelled.
