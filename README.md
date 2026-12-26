# NRN Connect: Remote Property Management System

A web application for non-resident Nepali property owners to manage properties, tenancies, rent and maintenance from abroad.

![PHP](https://img.shields.io/badge/PHP-8.4.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Redis](https://img.shields.io/badge/Redis-optional-DC382D?style=for-the-badge&logo=redis&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-vanilla-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Three.js](https://img.shields.io/badge/Three.js-0.169-000000?style=for-the-badge&logo=threedotjs&logoColor=white)
![GSAP](https://img.shields.io/badge/GSAP-3-88CE02?style=for-the-badge&logo=greensock&logoColor=white)
![Pest](https://img.shields.io/badge/Pest-5-F26B3D?style=for-the-badge)
![Stripe](https://img.shields.io/badge/Stripe-planned-635BFF?style=for-the-badge&logo=stripe&logoColor=white)
![OpenStreetMap](https://img.shields.io/badge/OpenStreetMap-planned-7EBC6F?style=for-the-badge&logo=openstreetmap&logoColor=white)
![WhatsApp](https://img.shields.io/badge/WhatsApp-planned-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)

## Overview

NRN Connect is a web application for non-resident Nepali property owners who manage
their properties from abroad. It is designed to support multiple user roles, property and tenancy
records, rent tracking, maintenance requests and document handling.

This repository is the coursework submission for **6CS056 Advanced Full Stack Development**.
The public website is built; the property management features are planned.

## Features

| Area | Highlights | Status |
|---|---|---|
| Public website | Home, features, pricing with monthly/yearly prices, per-unit pricing above the included units and a unit slider, FAQs with search, contact form (the support phone is hidden when the `support_phone` setting is empty), announcements, legal pages, sitemap, light and dark mode | Built |
| Accounts and roles | Registration, login, Google sign-in, email verification, password reset, invitations, identity verification, audit log | Planned |
| Super Administrator portal | Users, verifications, plans, support tickets, content and SEO management, exports | Planned |
| Properties | Standalone houses or multi-unit buildings with floors, units, common areas, photos, optional managers with per-property permissions | Planned |
| Tenancies | Tenant invitations, tenancies for a whole property or a unit, rental agreements and renewal requests | Planned |
| Rent and finances | Rent schedule, payment instructions (bank/QR), proof upload, verification, partial payments, outstanding balance, receipts, expenses, reports | Planned |
| Operations | Maintenance requests, inspections with photos and location, private document vault, messages, notifications, reminders | Planned |
| Billing and integrations | Owner subscriptions, email, WhatsApp, maps, address search, weather | Planned |

Tenant rent is paid outside the platform; the platform records and verifies payment proof.
Card billing applies only to owner subscriptions.

## Supported Roles

| Role | Description |
|------|-------------|
| Guest Visitor | Browses the public website, pricing and FAQs, and contacts the team. |
| Property Owner | Owns one or more properties and oversees tenancies, rent and maintenance. |
| Property Manager | Optional delegate acting for an owner on day-to-day property operations. |
| Tenant | Occupies a property or unit, views obligations and submits payment evidence. |
| Super Administrator | Manages platform accounts, configuration and oversight. |

## Technology Stack

| Layer | Technology | Status |
|---|---|---|
| Backend | ![PHP](https://img.shields.io/badge/PHP-8.4.1%2B-777BB4?style=flat-square&logo=php&logoColor=white) ![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white) Eloquent ORM, form requests | Built |
| Database | ![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?style=flat-square&logo=mysql&logoColor=white) | Built |
| Caching | ![Redis](https://img.shields.io/badge/Redis-optional-DC382D?style=flat-square&logo=redis&logoColor=white) through `predis/predis`, with a file-store fallback | Built |
| Frontend | Blade components, ![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white) ![Vite](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white), ![JavaScript](https://img.shields.io/badge/JavaScript-vanilla-F7DF1E?style=flat-square&logo=javascript&logoColor=black) with Fetch | Built |
| 3D and motion | ![Three.js](https://img.shields.io/badge/Three.js-0.169-000000?style=flat-square&logo=threedotjs&logoColor=white) ![GSAP](https://img.shields.io/badge/GSAP-3-88CE02?style=flat-square&logo=greensock&logoColor=white), Lenis smooth scrolling, Rapier physics (`@dimforge/rapier3d-compat`) | Built |
| Typography | Self-hosted Fontsource font packages | Built |
| Testing and quality | ![Pest](https://img.shields.io/badge/Pest-5-F26B3D?style=flat-square) for automated tests, Laravel Pint for code style | Built |
| Authentication and subscriptions | Laravel Passport (API tokens), Socialite (Google sign-in), Cashier (subscriptions) | Planned |
| Background work | Queues and the task scheduler | Planned |
| API reference | OpenAPI 3.1 with Scalar reference | Planned |

## External Services and Browser APIs

### External Services

| Service | Used for | Status |
|---|---|---|
| Stripe (via Laravel Cashier) | Owner subscription billing and billing portal; never tenant rent | Planned |
| Google OAuth | Sign-in | Planned |
| Resend | Verification, password reset, invitations, rent and agreement reminders | Planned |
| Meta WhatsApp Cloud API | Optional opt-in rent and maintenance notices | Planned |
| OpenStreetMap with Leaflet | Property maps and location picking, with attribution | Planned |
| Nominatim | Address search and geocoding, cached, at most 1 request per second | Planned |
| Open-Meteo | Weather on property pages, cached | Planned |

An outage of any optional service never blocks core property management.

### Browser APIs

| API | Used for | Status |
|---|---|---|
| Local Storage, Session Storage | Theme and layout preferences, non-sensitive form drafts | Built |
| Fetch | FAQ search, contact form, legal tabs | Built |
| Geolocation | Inspection location, property location | Planned |
| Camera (`getUserMedia`) | Maintenance and inspection photos | Planned |
| File API | Proofs, agreements, documents, photos | Planned |

## Project Structure

Laravel MVC layout. Models hold data, controllers handle requests, Blade views render
the pages, and routes map URLs to controllers. Only files present in the repository are listed.

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Controller.php              # Base controller
│   │   └── PublicSiteController.php    # Public pages, FAQ search, contact form, legal pages
│   └── Requests/
│       └── ContactEnquiryRequest.php   # Validation rules for the contact form
├── Models/
│   ├── Announcement.php                # Public announcement
│   ├── Faq.php                         # FAQ entry
│   ├── SubscriptionPlan.php            # Pricing plan
│   ├── SupportTicket.php               # Support ticket
│   ├── SystemSetting.php               # Key/value system setting
│   └── User.php                        # Application user
├── Providers/
│   └── AppServiceProvider.php          # Service registration and bootstrapping
└── Support/
    └── SafeCache.php                   # Cache wrapper with a fallback store
bootstrap/                              # Framework bootstrap and cache directory
config/                                 # Configuration (app, auth, cache, database, mail, queue, ...)
database/
├── factories/
│   ├── AnnouncementFactory.php         # Fake announcements for tests and seeding
│   ├── FaqFactory.php                  # Fake FAQ entries
│   ├── SubscriptionPlanFactory.php     # Fake subscription plans
│   ├── SupportTicketFactory.php        # Fake support tickets
│   └── UserFactory.php                 # Fake users
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php            # Users, password resets, sessions
│   ├── 0001_01_01_000001_create_cache_table.php            # Database cache table
│   ├── 0001_01_01_000002_create_jobs_table.php             # Queue jobs tables
│   ├── 2026_12_26_000001_create_subscription_plans_table.php
│   ├── 2026_12_26_000002_create_faqs_table.php
│   ├── 2026_12_26_000003_create_announcements_table.php
│   ├── 2026_12_26_000004_create_support_tickets_table.php
│   └── 2026_12_26_000005_create_system_settings_table.php
└── seeders/
    ├── DatabaseSeeder.php              # Entry point that runs the other seeders
    └── PublicSiteSeeder.php            # Public website content (plans, FAQs, announcements)
public/
├── images/                             # Landing page images (WebP)
├── favicon.ico                         # Site icon
├── index.php                           # Web entry point
└── .htaccess                           # Apache rewrite rules
resources/
├── css/
│   ├── app.css                         # Application styles (Tailwind CSS source)
│   └── landing.css                     # Public landing page styles
├── js/
│   ├── app.js                          # Application JavaScript entry point
│   ├── device-apis.js                  # Browser storage helpers for theme, sidebar and form drafts
│   ├── landing.js                      # Landing page behaviour
│   ├── public.js                       # Public website behaviour (FAQ search, contact form)
│   └── ria.js                          # Fetch helper for JSON endpoints and form posts
└── views/
    ├── components/                     # Reusable Blade components
    │   ├── layouts/
    │   │   ├── app.blade.php           # Application layout
    │   │   └── public.blade.php        # Public website layout
    │   ├── alert.blade.php             # Alert message
    │   ├── badge.blade.php             # Status badge
    │   ├── brand-logo.blade.php        # Brand logo
    │   ├── button.blade.php            # Button
    │   ├── card.blade.php              # Card container
    │   ├── form-input.blade.php        # Text input field
    │   ├── form-select.blade.php       # Select field
    │   ├── form-textarea.blade.php     # Textarea field
    │   ├── modal.blade.php             # Modal dialog
    │   ├── table.blade.php             # Data table
    │   └── tabs.blade.php              # Tabs
    ├── public/                         # Public website pages
    │   ├── partials/
    │   │   ├── contact-form.blade.php  # Contact form partial
    │   │   ├── faq-list.blade.php      # FAQ list partial
    │   │   └── pricing-cards.blade.php # Pricing cards partial
    │   ├── about.blade.php             # About page
    │   ├── announcements.blade.php     # Announcements page
    │   ├── contact.blade.php           # Contact page
    │   ├── faqs.blade.php              # FAQs page
    │   ├── features.blade.php          # Features page
    │   ├── home.blade.php              # Home page
    │   ├── legal.blade.php             # Legal pages
    │   ├── pricing.blade.php           # Pricing page
    │   └── sitemap.blade.php           # XML sitemap served at /sitemap.xml
    └── welcome.blade.php               # Welcome page markup, uses the public layout
routes/
├── console.php                         # Artisan console commands
└── web.php                             # Web routes for public pages, FAQ search, contact form, /sitemap.xml and /robots.txt (crawler rules with the sitemap URL)
storage/                                # Logs, compiled views, sessions and private uploads
tests/
├── Feature/
│   ├── FoundationSmokeTest.php         # Foundation smoke tests
│   ├── PublicDataModelsTest.php        # Public data models
│   ├── PublicHardeningTest.php         # Public website hardening checks
│   └── PublicSiteTest.php              # Public website pages and contact form
├── Pest.php                            # Pest setup; feature tests use the shared TestCase
└── TestCase.php                        # Base test case; guards the test database
```

## Local Setup

### Prerequisites

- PHP 8.4.1+ with the `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`,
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

`TRUSTED_PROXIES` is optional and empty by default. Set it to the proxy addresses only when the application runs behind a reverse proxy.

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

### Production Deployment

Production must run with `APP_ENV=production`, and `APP_URL` must include the scheme, for example `APP_URL=https://nrn.example.com`. Without the scheme, generated links and asset URLs are broken and the trusted host check silently does not apply.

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
