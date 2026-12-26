# NRN Connect: Remote Property Management System

NRN Connect is a web application for non-resident Nepali property owners who manage
their properties from abroad. It supports multiple user roles, property and tenancy
records, rent tracking, maintenance requests and document handling.

This repository is the coursework submission for **6CS056 Advanced Full Stack Development**.

## Supported Roles

| Role | Description |
|------|-------------|
| Guest Visitor | Browses the public website and available property information without signing in. |
| Property Owner | Owns one or more properties and oversees tenancies, rent and maintenance. |
| Property Manager | Optional delegate acting for an owner on day-to-day property operations. |
| Tenant | Occupies a property or unit, views obligations and submits payment evidence. |
| Super Administrator | Manages platform accounts, configuration and oversight. |

## Architecture and Technology Stack

- **Backend:** PHP 8.4.1 or newer (developed on PHP 8.5), Laravel 13 (MVC architecture), Eloquent ORM,
  form requests, policies, middleware, events, queues and the task scheduler.
- **Database:** MySQL 8.4. The test suite uses a separate database, `nrn_connect_test`.
- **Caching:** Redis through the `predis/predis` client, with a file-store fallback so the
  application keeps working when Redis is unavailable. Rate limiting uses the file store
  and does not depend on Redis.
- **Frontend:** Blade templates and reusable components, Tailwind CSS v4 built with Vite,
  and vanilla JavaScript using the Fetch API.
- **Browser APIs:** Local and session storage for theme and sidebar preferences.
- **Testing and quality:** Pest 5 for automated tests and Laravel Pint for code style.

## Folder Structure

```
app/            Application code: models, controllers, policies, support classes
bootstrap/      Framework bootstrap and cache directory
config/         Configuration files (database, cache, session, queue, services)
database/       Migrations, factories and seeders
public/         Web root and compiled frontend assets
resources/      Blade views, Tailwind CSS source and JavaScript modules
routes/         Web route definitions
storage/        Logs, compiled views, sessions and private uploads
tests/          Pest feature and unit tests
```

## Local Setup

### Prerequisites

- PHP 8.4.1 or newer with the `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`,
  `json` and `fileinfo` extensions
- Composer 2
- Node.js 20.19+ or 22.12+ with npm
- MySQL 8.4
- Redis 7 (optional; the application falls back to the file cache without it)

### Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build
```

### Database Setup

Create both databases in MySQL. The application database is used for local development
and the test database is used only by the automated test suite.

```sql
CREATE DATABASE IF NOT EXISTS nrn_connect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS nrn_connect_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then update `DB_USERNAME` and `DB_PASSWORD` in `.env` to match your MySQL credentials. Finally, create the tables
and load the seed data:

```bash
php artisan migrate --seed
```

## Commands Reference

### Development Server and Assets

| Purpose | Command |
|---------|---------|
| Start the PHP development server | `php artisan serve --host=127.0.0.1 --port=8000` |
| Start the Vite development server with hot reload | `npm run dev` |
| Build production frontend assets | `npm run build` |
| Clear compiled Blade views | `php artisan view:clear` |
| Clear the cached configuration | `php artisan config:clear` |

### Database

| Purpose | Command |
|---------|---------|
| Run pending migrations | `php artisan migrate` |
| Roll back the last migration batch | `php artisan migrate:rollback --step=1` |
| Run the database seeders | `php artisan db:seed` |
| Migrate and seed in one step | `php artisan migrate --seed` |

### Code Style

| Purpose | Command |
|---------|---------|
| Check code style without changing files | `vendor/bin/pint --test` |
| Fix code style automatically | `vendor/bin/pint` |

### Automated Tests

| Purpose | Command |
|---------|---------|
| Run the full test suite | `php artisan test --compact` |

Tests run against the `nrn_connect_test` database only. The configuration in
`phpunit.xml` forces this database, and `tests/TestCase.php` stops the run if any
connection resolves to another database.

### Background Processing

| Purpose | Command |
|---------|---------|
| Process queued jobs | `php artisan queue:work` |
| Run scheduled tasks in the foreground | `php artisan schedule:work` |

## Testing Notes

- Run `php artisan test --compact` serially. Parallel runs would share the test database.
- Stop `npm run dev` before running the test suite. A running Vite server creates
  `public/hot`, which changes how assets are resolved during tests.

## Academic Context

This project is submitted as coursework for 6CS056 Advanced Full Stack Development.
The requirements, design guidelines and assessment criteria are set out in the module
brief and the coursework documentation.
