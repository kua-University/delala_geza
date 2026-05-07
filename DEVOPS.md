# DevOps Starter

## What is included

- `Dockerfile` for PHP + Apache
- `docker-compose.yml` for app, MariaDB, and Redis
- `database/schema.sql` for the prototype tables
- runtime-created storage for rate limiting and event logs

## Why this supports the ASRs

- **Availability**
  - containerized app and database startup
  - Redis service placeholder for caching and session fan-out

- **Security**
  - clear API boundaries and rate limiting
  - easy path to add SAST/DAST in CI

- **Performance**
  - browse endpoint isolated for search-style queries
  - Dockerized stack can later sit behind CDN and reverse proxy

- **Maintainability**
  - backend split into `core`, `repositories`, and `services`
  - schema checked in with the project

## Recommended next DevOps steps

1. Move database credentials into a real `.env`.
2. Add Nginx or Cloudflare in front of Apache for caching and routing.
3. Replace the file-based rate limiter and event log with Redis and RabbitMQ or Kafka.
4. Add a CI pipeline for linting, security scanning, and container build checks.
5. Deploy with blue-green or rolling updates.
