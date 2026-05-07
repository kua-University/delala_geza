# Delala Geza Prototype

This prototype applies your ASR-driven redesign to a working HTML, CSS, JavaScript, and PHP system.

## Working modules

- **Auth module**
  - buyer login
  - seller login
  - guest session mode

- **Property module**
  - browse properties
  - seller create/update/delete
  - property details view

- **Booking module**
  - reservation request
  - payment strategy selection
  - idempotency key protection

- **Notification module**
  - reservation notifications for sellers
  - event log output in `php/storage/events.log`

## Architecture patterns shown in code

- Repository Pattern
- Strategy Pattern
- CQRS-style separation of browse reads vs listing writes
- Idempotent consumer behavior for bookings
- Throttling / rate limiting

## Run locally

1. Import `database/schema.sql` into a MySQL or MariaDB database named `delala_geza`.
2. Update `php/db.php` if your credentials differ.
3. Serve the project through PHP/Apache or run `docker compose up --build`.
4. Open `http://localhost:8080` if using Docker.

## Important note

The upgraded working copy is in:

`C:\Users\Nebiyu yonas\Desktop\1\delala_geza`

The original project path was read-only in this session, so changes were applied to this writable clone.
