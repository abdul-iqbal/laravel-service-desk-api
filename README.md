# Laravel Service Desk API

[![Tests](https://github.com/abdul-iqbal/laravel-service-desk-api/actions/workflows/tests.yml/badge.svg)](https://github.com/abdul-iqbal/laravel-service-desk-api/actions/workflows/tests.yml)

A client-safe Laravel 13 service-desk API demonstrating versioned routing, API-key authentication, controlled serialization, filtering, and explicit ticket lifecycle transitions.

**Status:** runnable engineering sample using synthetic support data.

## What it demonstrates

- Laravel 13 / PHP 8.3 application structure
- Versioned ticket endpoints with Form Requests and API Resources
- API-key authentication and request throttling
- Eloquent persistence and a database migration
- Status/priority filtering and pagination
- Controlled `open → in_progress → resolved` transitions with conflict responses
- Feature tests and CI formatting checks

## Quick start

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Send the configured `PORTFOLIO_API_KEY` as `X-API-Key`. Use `POST /api/v1/tickets` to create a ticket, `GET /api/v1/tickets?status=open&priority=high` to filter work, and `POST /api/v1/tickets/{ticket}/transition` to perform a permitted lifecycle transition.

The machine-readable API contract is available in [`docs/openapi.yaml`](docs/openapi.yaml).

## Verification

```bash
composer test
vendor/bin/pint --test
```

## Scope note

This repository is an original, client-safe technical sample. It contains no client source code, credentials, or proprietary architecture. A production service desk would normally use scoped identity tokens, per-tenant authorization policies, immutable audit events, assignment/escalation rules, and notification delivery.

## License and security

The sample code is available under the [MIT License](LICENSE). Please report suspected vulnerabilities using the [security policy](SECURITY.md).
