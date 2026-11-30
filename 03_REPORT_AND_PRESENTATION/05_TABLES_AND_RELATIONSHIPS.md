# Database design

## Relational schema

PK = primary key. FK = foreign key. UQ = unique constraint.

| Table | Attributes |
| --- | --- |
| roles | id PK, name UQ |
| employees | id PK, name, role_id FK, phone, hourly_rate, active |
| sections | id PK, name UQ, capacity, price |
| customers | id PK, name, phone, email |
| bottles | id PK, name UQ, category, price |
| reservations | id PK, customer_id FK, section_id FK, employee_id nullable FK, event_date, guests, status, section_price, notes |
| reservation_bottles | id PK, reservation_id FK, bottle_id FK, quantity, unit_price, UQ(reservation_id,bottle_id) |

## Relationships

- One role can describe many employees. Each employee has one role.
- One customer can make many reservations. Each reservation belongs to one customer.
- One section can appear in many reservations on different dates. Each reservation uses one section.
- One employee can be assigned to many reservations. A reservation may have no assigned employee or one assigned employee.
- Reservations and bottles have a many-to-many relationship through reservation_bottles.
- Each reservation_bottles row belongs to one reservation and one bottle.

```mermaid
erDiagram
 roles ||--o{ employees : describes
 customers ||--o{ reservations : makes
 sections ||--o{ reservations : hosts
 employees o|--o{ reservations : assigned
 reservations ||--o{ reservation_bottles : includes
 bottles ||--o{ reservation_bottles : selected
```

## Dependencies and normalization

Each table uses a single-column id primary key, and all non-key attributes describe that row. Role names are stored in roles instead of being repeated in employees. Customer contact details and section capacities are stored in their own tables instead of copied into each reservation.

The functional dependencies are id -> every non-key attribute in each table. Additional candidate-key dependencies are roles.name -> roles.id, sections.name -> sections.id, bottles.name -> bottles.id, and (reservation_id,bottle_id) -> reservation_bottles.id, quantity, unit_price.

1NF: values are atomic. A reservation's bottles use separate rows, not a comma-separated list.

2NF: non-key attributes depend on the complete candidate key. Quantity and quoted unit price describe one reservation and bottle pairing.

3NF: descriptive details depend on their table's key, rather than another non-key attribute. Employee role descriptions remain in roles. The quoted section_price and unit_price are historical agreement values, distinct from current catalog prices, so later price changes do not rewrite previous quotes. Calculated totals are not stored.

## Business rules and integrity

- Foreign keys prevent orphan records.
- Deleting a reservation cascades to its bottle selections. Other referenced records use RESTRICT.
- CHECK constraints reject negative prices and nonpositive quantities on supported MySQL versions.
- The PHP API validates inputs before writing.
- A section row lock and conflict query prevent simultaneous active bookings for the same section and date through the API. Direct SQL imports do not run application booking rules.
- The model has one reservation per section per event date, except cancelled reservations.
- A reservation's guest count cannot exceed its section capacity. A section cannot be reduced below the guest count of an existing active reservation.
