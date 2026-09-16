<div align="center">

# LedgerGenie — Laravel Marketing Platform

**Intelligent Bookkeeping Automation for CPA Firms & SMBs**

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-v5-F59E0B?style=for-the-badge&logo=filament&logoColor=white)](https://filamentphp.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-Proprietary-lightgrey.svg?style=for-the-badge)](#license)

</div>

---

## Table of Contents

- [Project Overview](#project-overview)
- [Tech Stack](#tech-stack)
- [Features](#features)
- [Installation](#installation)
- [Configuration](#configuration)
- [Project Structure](#project-structure)
- [Dashboard Overview](#dashboard-overview)
- [Testing](#testing)
- [Database Safeguard](#database-safeguard)
- [Performance](#performance)
- [Development Guidelines](#development-guidelines)
- [Future Scalability](#future-scalability)
- [Contributing](#contributing)
- [Deployment](#deployment)
- [License](#license)

---

## Project Overview

LedgerGenie is a production-ready Laravel marketing website and admin platform for an AI-powered bookkeeping SaaS. It serves as the public-facing marketing site and an internal admin control panel for managing leads, CMS pages, SEO, and website settings.

The application runs on **Laravel 12** with a **Filament v5** admin panel and a modular layout designed to grow into a fuller CMS (Blog, Case Studies, Newsletter, Knowledge Base).

### Purpose

- Convert visitors into qualified leads (Contact, Sign In, and Book Demo flows)
- Give administrators a dashboard for analytics, lead management, and site configuration
- Deliver strong SEO via a 3-tier meta system, Open Graph tags, JSON-LD schema, and a dynamic sitemap
- Support Core Web Vitals through optimized assets, font preloading, media handling, and HTTP cache headers

### Live Environments

| Environment | Host | Notes |
|---|---|---|
| Production | `ledgergenie.ai` / `www.ledgergenie.ai` | Path resolved via `public/bootstrap-path.php` |
| Staging | `stg.ledgergenie.ai` | Same bootstrap resolver |
| Local | `localhost` / `127.0.0.1` | Standard Laravel root |

---

## Tech Stack

### Backend
| Package | Version | Purpose |
|---|---|---|
| [Laravel](https://laravel.com) | `^12.0` | Application framework |
| [Filament](https://filamentphp.com) | `5.0` | Admin panel & resource management |
| [filament/spatie-laravel-media-library-plugin](https://filamentphp.com/plugins/filament-spatie-media-library) | `^5.0` | Media uploads in Filament forms |
| [spatie/laravel-medialibrary](https://spatie.be/docs/laravel-medialibrary) | `^11.23` | Media management with conversions |
| [spatie/laravel-sitemap](https://github.com/spatie/laravel-sitemap) | `^8.0` | Dynamic XML sitemap generation |
| [leandrocfe/filament-apex-charts](https://github.com/leandrocfe/filament-apex-charts) | `^5.1` | ApexCharts widgets on the dashboard |
| [giggsey/libphonenumber-for-php](https://github.com/giggsey/libphonenumber-for-php) | `^9.0` | E.164 phone validation |
| [laravel/tinker](https://github.com/laravel/tinker) | `^2.10.1` | REPL for development |

### Frontend
| Package | Version | Purpose |
|---|---|---|
| [Tailwind CSS](https://tailwindcss.com) | `^4.0` | Utility-first CSS |
| [@tailwindcss/forms](https://github.com/tailwindlabs/tailwindcss-forms) | `^0.5.11` | Form element base styles |
| [@tailwindcss/typography](https://github.com/tailwindlabs/tailwindcss-typography) | `^0.5.20` | Prose / long-form content styles |
| [Alpine.js](https://alpinejs.dev) | `^3.14.9` | Lightweight frontend reactivity |
| [@alpinejs/collapse](https://alpinejs.dev/plugins/collapse) | `^3.14.9` | Accordion / collapse transitions |
| [@alpinejs/focus](https://alpinejs.dev/plugins/focus) | `^3.14.9` | Focus trapping for modals |
| [intl-tel-input](https://intl-tel-input.com) | `^29.1.2` | International phone input with flags |
| [Vite](https://vitejs.dev) | `^6.0.11` | Asset bundler & HMR |
| [laravel-vite-plugin](https://github.com/laravel/vite-plugin) | `^1.2.0` | Laravel ↔ Vite integration |
| [ApexCharts](https://apexcharts.com) | via Filament plugin | Dashboard analytics charts |

### Database & Infrastructure
- **MySQL** — Primary relational database (MariaDB 10.6+ also supported)
- **Laravel Queues** — Database-backed async jobs (email notifications)
- **Laravel Cache** — Database-backed cache for settings and dashboard stats
- **Dedicated media disk** — Spatie Media Library writes to `public/uploads` (configurable via `MEDIA_*` env vars)
- **Google reCAPTCHA v2** — Bot protection on all public forms
- **Cloudflare-compatible** — Visitor geo via `CF-IPCountry` header when present

---

## Features

### Website (Public Pages)

| Page | Route | Description |
|---|---|---|
| Home | `/` | Hero, product overview, features, testimonials, CTAs |
| Pricing | `/pricing/` | CPA Partner & Business plans with billing toggle |
| Why Us | `/why-us/` | Value proposition, stats, confidence pillars, trust features |
| Contact Us | `/contact-us/` | Contact form with company info panel |
| Privacy Policy | `/privacy-policy/` | Legal privacy policy |
| Terms & Conditions | `/terms-and-conditions/` | Legal terms |
| Dynamic CMS pages | `/{slug}/` | Catch-all for published Filament CMS pages |
| Custom 404 | auto | Branded 404 matching the site design |
| Health check | `/up` | Laravel application health endpoint |
| Sitemap | `/sitemap.xml` | Dynamic XML sitemap |

All marketing pages share `layouts/app.blade.php` with global Header, Mobile Menu, Sign In Modal, Book Demo Modal, and Footer.

> **Hybrid page resolution:** Core routes are registered in `routes/web.php`. `PageController` loads the matching published `Page` record and maps known slugs to Blade views (`pages.home`, `pages.pricing`, etc.). Unknown published slugs fall through the `/{slug}/` catch-all.

### Lead Capture Popups

- **Sign In Modal** — Alpine.js multi-step form (region, user type, plan, preferred date, name, email, optional company/phone/message, consent). Submits to `POST /sign-in/` (rate-limited). Sends admin email on success.
- **Book Demo Modal** — Alpine.js qualified lead form (region, user type, plan, preferred date/time, name, email, optional company/phone/message, consent). Submits to `POST /book-demo/` (rate-limited). Sends admin email on success.

Both modals include:
- Google reCAPTCHA v2 verification
- Optional E.164 phone validation via `libphonenumber`
- International phone input with country flags (`intl-tel-input`)
- Client-side Alpine.js state management
- Server-side `throttle:5,1` rate limiting
- Required Terms & Privacy consent checkbox

### Admin Panel

Filament v5 panel is served at **`/lg-admin`** (custom path for security through obscurity).

| Module | Navigation Group | Description |
|---|---|---|
| Dashboard | — | KPI stat cards + 4 ApexCharts widgets |
| Contact Leads | CRM | CRUD, filters by status/source/date |
| Sign In Requests | CRM | Sign-in submission management |
| Book Demo Requests | CRM | Demo requests with CSV export |
| Pages | CMS | Page CMS with SEO, media, slug, and status |
| Website Settings | Administration | General, SEO, Social, Analytics, Branding; **Clear Cache** and **Clear Compiled Views** maintenance actions |
| System Logs | Administration | Log viewer with search/filters/download/clear (**super admin only**) |
| Users | Administration | Admin user management with roles |

**Roles**

| Role | Access |
|---|---|
| `super_admin` | Full panel access, including System Logs |
| `admin` | Panel access; System Logs restricted |

Only users with `super_admin` or `admin` roles can access the Filament panel (`User::canAccessPanel()`).

### Admin — Cache Maintenance (Website Settings)

Two **separate** header actions on **Administration → Website Settings**. Each requires confirmation and is audited on success.

| Action | Who can use it | What it clears | What it does **not** clear |
|---|---|---|---|
| **Clear Cache** | `admin`, `super_admin` | Application cache (`cache` DB table via `Cache::flush()`) | Sessions, jobs, `cache_locks`, CMS data, route/config/view caches |
| **Clear Compiled Views** | `admin`, `super_admin` (when paths are writable) | Compiled Blade files (`view:clear` → `storage/framework/views/`) | Application cache, routes, config, events, Filament caches |

**Audit trail:** After a successful clear, the app attempts to record the action in `maintenance_action_logs` (user, email, action, environment, IP, timestamp).

**Prerequisite migration:** The audit table is created by `2026_09_16_000001_create_maintenance_action_logs_table.php`. Run `php artisan migrate` on each environment (local, staging, production) before using these buttons. Verify with `php artisan migrate:status`.

**Resilient behaviour:** Cache and view clears succeed even if the audit table is missing or the audit insert fails. A warning is written to `storage/logs/laravel.log` instead; the admin still sees a success notification for the clear itself.

**Filesystem guard:** **Clear Compiled Views** is hidden unless the web user can write to `storage/framework/views/` and `bootstrap/cache/` (common cPanel requirement).

**CLI / ops only (not in admin UI):** Route cache (`route:clear`), configuration cache (`config:clear`), and compiled services/packages are handled via Artisan during deploy or cron — see [Laravel_Cron_Jobs.md](doc/Laravel_Cron_Jobs.md). Config, route, and services clears are **super-admin ops tasks** when run manually on the server.

> The `cache` table must be dedicated to this application. `Cache::flush()` removes all rows in the configured default cache store; `CACHE_PREFIX` does not limit flush scope.

### CMS — Page Management

`PageResource` provides:

- **General** — Title, auto-slug from title, status (`draft` / `published` / `scheduled`), `published_at`
- **SEO** — Meta title/description, canonical URL, robots meta, Open Graph image (Spatie Media Library), JSON-LD schema
- **Media** — Featured image upload
- **Published scope** — Includes `status = published` and `status = scheduled` where `published_at <= now()`

### CMS — SEO System

3-tier hierarchical SEO fallback:

```
Priority 1: Page-level overrides (Page model / custom overrides)
     ↓
Priority 2: Website Settings (global SEO defaults)
     ↓
Priority 3: Framework defaults (LedgerGenie fallbacks)
```

`SeoService` builds a `SeoData` object consumed by `<x-seo-head>`, which renders:

- `<title>` (site name appended intelligently)
- Meta description & robots
- Canonical link
- Open Graph tags (`og:title`, `og:description`, `og:image`, `og:type`, `og:url`, `og:site_name`)
- Twitter Card tags
- JSON-LD structured data
- Favicon / Apple Touch Icon
- Charset & viewport

Global SEO defaults live in Website Settings and are cached for **1 hour** via the `setting()` helper.

### Analytics Dashboard

| Widget | Type | Description |
|---|---|---|
| `AnalyticsOverviewWidget` | Stats (8 cards) | Contact / Sign In / Book Demo / Combined leads; Total & Today visitors; Published & Draft pages |
| `LeadsOverviewChart` | ApexCharts (Bar) | Monthly Contact, Sign In, Book Demo leads (6 months) |
| `DailyVisitorsChart` | ApexCharts (Area) | Daily unique page visits (30 days) |
| `LeadSourcesChart` | ApexCharts (Donut) | Lead distribution by source page |
| `MonthlyConversionsChart` | ApexCharts (Line) | Monthly conversion trend (12 months) |

Dashboard stats are cached for **5 minutes**.

### Visitor Tracking

`TrackVisitor` middleware runs in `terminate()` (after the response is sent):

- Tracks successful GET requests only (skips admin, Livewire, Filament, assets)
- Deduplicates same IP + path within a **15-minute** cache window
- Records `visited_page`, `ip_address`, `country` (Cloudflare `CF-IPCountry` or `X-Country`), `user_agent`, `referrer`
- Swallows exceptions so tracking never affects visitors

### Forms & Notifications

| Form | Endpoint | Request Class | Email Notification |
|---|---|---|---|
| Contact Form | `POST /contact-us/` | `ContactFormRequest` | `ContactLeadNotification` |
| Sign In Request | `POST /sign-in/` | `StoreSignInRequest` | `SignInRequestNotification` |
| Book Demo | `POST /book-demo/` | `StoreBookDemoRequest` | `BookDemoRequestNotification` |

**Validation highlights**

- Contact: name, email, message (min 10), consent; company/phone optional
- Sign In: region, user type (`CPA`/`Business`), plan, preferred date, name, email, consent; company/phone/message optional
- Book Demo: same as Sign In plus required preferred time; company/phone/message optional
- E.164 phone rule (`ValidE164Phone`) when phone is provided
- reCAPTCHA v2 (`Recaptcha` rule + `RecaptchaService`)
- `throttle:5,1` on all form POSTs

Responsive HTML email templates live under `resources/views/emails/` with a shared `emails/layout.blade.php`.

### Security

- Custom admin path: `/lg-admin`
- Role-based panel access (`super_admin` / `admin`)
- CSRF protection on web routes
- Rate limiting on public form endpoints
- Encrypted cookies middleware on the Filament panel
- reCAPTCHA v2 on Contact, Sign In, and Book Demo
- Trailing-slash enforcement via `EnsureTrailingSlash` for consistent canonical URLs
- Database-backed sessions (`SESSION_DRIVER=database`; encryption optional via `SESSION_ENCRYPT`)

### Sitemap & Robots

- **Dynamic XML sitemap** at `/sitemap.xml` — static marketing routes plus published CMS `Page` records, with `changefreq` and `priority`
- **Trailing slash URL generator** — `TrailingSlashUrlGenerator` keeps sitemap, canonical, and redirects consistent
- **`public/robots.txt`** — present in the repo; review and update before production launch (the checked-in file currently disallows crawlers site-wide while referencing the production sitemap URL)

### Media Storage

Uploads use a dedicated `media` filesystem disk (not the default `public` disk):

| Env var | Default | Purpose |
|---|---|---|
| `MEDIA_DISK` | `media` | Spatie Media Library disk name |
| `MEDIA_ROOT` | `public/uploads` | Absolute or project-relative storage root |
| `MEDIA_URL` | `/uploads` | Public URL prefix |

`ModulePathGenerator` organizes files by model/collection (e.g. `logos/website`, `pages/{slug}/seo`). Use `php artisan media:migrate-storage` (see `MigrateMediaStorage`) when moving legacy files onto this disk.

---

## Installation

### Requirements

- PHP **8.2+** with: `mbstring`, `openssl`, `pdo_mysql`, `pdo_sqlite` (required for PHPUnit), `gd` or `imagick`, `intl`, `xml`, `curl`, `bcmath`, `fileinfo`, `zip`
- Composer **2.x**
- Node.js **18+** & npm
- MySQL **8.0+** (or MariaDB 10.6+)
- SMTP account for lead notification emails

### Step-by-Step Setup

**1. Clone the repository**
```bash
git clone https://github.com/DipakXn/ledgergenie-laravel.git
cd ledgergenie-laravel
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install Node dependencies**
```bash
npm install
```

**4. Set up environment**
```bash
cp .env.example .env
php artisan key:generate
```

**5. Configure `.env`** — see [Configuration](#configuration)

**6. Run migrations** *(additive only — never `migrate:fresh` / `migrate:refresh` / `db:wipe`)*
```bash
php artisan migrate
```

> [!CAUTION]
> Local, staging, and production data is **protected**. Do not reset, wipe, truncate, or drop it. See [Database Safeguard](#database-safeguard).

**7. Create the storage symlink** *(for Laravel’s `public` disk; Spatie media uses `public/uploads` separately)*
```bash
php artisan storage:link
```

**8. Ensure the media uploads directory exists and is writable**
```bash
mkdir -p public/uploads
```

**9. Build frontend assets**
```bash
npm run build
```

**10. Create the first admin user**
```bash
php artisan make:filament-user
```

> After creating the user, set `role` to `super_admin` or `admin` in the database (or via Users in the panel once an admin exists). The users migration defaults new rows to `admin`.

**11. Start the development stack**
```bash
composer dev
```

This runs four concurrent processes via `concurrently`:

| Process | Command | Purpose |
|---|---|---|
| server | `php artisan serve` | Laravel HTTP server |
| queue | `php artisan queue:listen --tries=1` | Async email dispatch |
| logs | `php artisan pail --timeout=0` | Live log tail |
| vite | `npm run dev` | Vite HMR |

---

## Configuration

Copy `.env.example` and set the values below.

### Application
```env
APP_NAME="LedgerGenie"
APP_ENV=local               # local | staging | production
APP_KEY=                    # php artisan key:generate
APP_DEBUG=true              # false in production
APP_URL=http://localhost
```

### Database
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ledgergenie
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Mail (SMTP)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_FROM_ADDRESS="hello@ledgergenie.ai"
MAIL_FROM_NAME="LedgerGenie"
MAIL_ADMIN_ADDRESS="admin@ledgergenie.ai"
```

> [!IMPORTANT]
> `MAIL_ADMIN_ADDRESS` is a custom app variable used by form notification mailables. Lead emails will not reach an inbox without it.

### Google reCAPTCHA v2
```env
RECAPTCHA_SITE_KEY=your_recaptcha_site_key
RECAPTCHA_SECRET_KEY=your_recaptcha_secret_key
```

> [!NOTE]
> If `RECAPTCHA_SECRET_KEY` is blank, verification is bypassed for local development. Forms still work.

### Session, Cache & Queue
```env
SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=database
QUEUE_FAILED_DRIVER=database-uuids
QUEUE_MONITOR_MAX=100
```

These defaults work for Local, Staging, and Production. Required tables (`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`) are created by the Laravel 12 migrations already in `database/migrations/`.

`QUEUE_MONITOR_MAX` is the threshold for `php artisan queue:monitor` (scheduled every minute). If the database queue exceeds this many waiting jobs, Laravel dispatches a `QueueBusy` event.

> [!TIP]
> Redis may replace `CACHE_STORE` / `QUEUE_CONNECTION` later if it is available. Keep `SESSION_DRIVER=database` unless you intentionally move sessions.

### Media & Filesystem
```env
FILESYSTEM_DISK=local
MEDIA_DISK=media
MEDIA_ROOT=public/uploads
MEDIA_URL=/uploads
```

For S3-backed media, configure `AWS_*` and point the media disk / `MEDIA_DISK` accordingly.

---

## Project Structure

```
ledgergenie-laravel/
├── app/
│   ├── Console/Commands/
│   │   └── MigrateMediaStorage.php     # Legacy → media disk migration
│   ├── Filament/
│   │   ├── Components/
│   │   │   └── MediaUpload.php         # Shared Filament media upload helper
│   │   ├── Pages/
│   │   │   ├── LogViewer.php           # System logs (super admin)
│   │   │   └── ManageWebsiteSettings.php  # Website settings + cache maintenance actions
│   │   ├── Resources/
│   │   │   ├── BookDemoRequestResource.php
│   │   │   ├── ContactLeadResource.php
│   │   │   ├── PageResource.php
│   │   │   ├── SignInRequestResource.php
│   │   │   └── UserResource.php
│   │   └── Widgets/
│   │       ├── AnalyticsOverviewWidget.php
│   │       ├── DailyVisitorsChart.php
│   │       ├── LeadSourcesChart.php
│   │       ├── LeadsOverviewChart.php
│   │       └── MonthlyConversionsChart.php
│   ├── Helpers/
│   │   └── settings.php                # Cached setting() helper
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── BookDemoController.php
│   │   │   ├── ContactController.php
│   │   │   ├── PageController.php
│   │   │   ├── SignInController.php
│   │   │   └── SitemapController.php
│   │   ├── Middleware/
│   │   │   ├── EnsureTrailingSlash.php
│   │   │   ├── SetPerformanceCacheHeaders.php
│   │   │   └── TrackVisitor.php
│   │   └── Requests/
│   │       ├── ContactFormRequest.php
│   │       ├── StoreBookDemoRequest.php
│   │       └── StoreSignInRequest.php
│   ├── Mail/
│   │   ├── BookDemoRequestNotification.php
│   │   ├── ContactLeadNotification.php
│   │   └── SignInRequestNotification.php
│   ├── Models/
│   │   ├── BookDemoRequest.php
│   │   ├── ContactLead.php
│   │   ├── Page.php
│   │   ├── PageVisit.php
│   │   ├── SignInRequest.php
│   │   ├── MaintenanceActionLog.php    # Audit log for admin cache maintenance
│   │   ├── User.php
│   │   └── WebsiteSetting.php
│   ├── Modules/                        # Future feature modules (scaffolded)
│   │   ├── Blog/
│   │   ├── CaseStudies/
│   │   ├── Common/Contracts/           # Publishable, Categorizable, Taggable
│   │   ├── KnowledgeBase/
│   │   └── Newsletter/
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   └── Filament/AdminPanelProvider.php
│   ├── Rules/
│   │   ├── Recaptcha.php
│   │   └── ValidE164Phone.php
│   ├── Services/
│   │   ├── ApplicationCacheService.php
│   │   ├── Maintenance/
│   │   │   ├── CompiledViewsService.php
│   │   │   ├── MaintenanceAuditLogger.php
│   │   │   └── MaintenancePathGuard.php
│   │   ├── LogParserService.php
│   │   ├── MediaHelper.php
│   │   ├── ModulePathGenerator.php     # Spatie path layout by module/collection
│   │   ├── RecaptchaService.php
│   │   ├── TrailingSlashUrlGenerator.php
│   │   └── Seo/
│   │       ├── Contracts/SeoableInterface.php
│   │       ├── Traits/HasSeo.php
│   │       ├── SeoData.php
│   │       └── SeoService.php
│   ├── Traits/
│   │   └── HasStandardMediaConversions.php
│   └── View/Components/
│       └── SeoHead.php
│
├── config/
│   ├── pricing.php                     # Plan data for pricing page
│   ├── media-library.php
│   └── services.php                    # reCAPTCHA keys
│
├── database/migrations/                # Users, cache, jobs, leads, pages, media, visits, settings, maintenance_action_logs
├── public/
│   ├── bootstrap-path.php              # Local / staging / production base path resolver
│   ├── uploads/                        # Media disk root (gitignored contents)
│   └── robots.txt
│
├── resources/
│   ├── css/
│   │   ├── app.css
│   │   └── filament/admin/theme.css
│   ├── js/app.js
│   └── views/
│       ├── components/                 # layout, ui, home, pricing, why-us, contact, seo-head
│       ├── emails/
│       ├── errors/404.blade.php
│       ├── layouts/app.blade.php
│       └── pages/
│
├── routes/web.php
├── tests/
│   ├── Feature/                        # Forms, emails, sitemap, trailing slash, logs, SEO-related
│   └── Unit/                           # SeoService unit tests
├── vite.config.js
├── PRODUCTION_DEPLOYMENT.md            # cPanel production & staging guide
├── package.json
└── composer.json
```

---

## Dashboard Overview

Admin panel: **`/lg-admin`** — navigation groups **CRM**, **CMS**, and **Administration**.

### Default Dashboard

**KPI cards (`AnalyticsOverviewWidget`)** — Contact Leads, Sign In Requests, Book Demo Requests, Combined Leads, Total Visitors, Visitors Today, Published Pages, Draft Pages.

**Charts**

- Leads Overview (stacked bar, 6 months)
- Daily Visitors (area, 30 days)
- Lead Sources (donut)
- Monthly Conversions (line, 12 months)

### CRM Group
| Resource | Key fields |
|---|---|
| Contact Leads | Name, email, company, phone, message, source, IP, status, date |
| Sign In Requests | Region, user type, plan, preferred date, name, email, company, phone, message, status |
| Book Demo Requests | Region, user type, plan, preferred date/time, name, email, company, phone, message, status (+ CSV export) |

### CMS Group
| Resource | Features |
|---|---|
| Pages | Title, slug, draft/published/scheduled, SEO tab, featured image |

### Administration Group
| Page | Description |
|---|---|
| Website Settings | General, SEO defaults, social links, analytics IDs, branding assets; **Clear Cache** / **Clear Compiled Views** |
| System Logs | Searchable log viewer (super admin only) |
| Users | Name, email, password, role (`super_admin` / `admin`) |

---

## Testing

PHPUnit feature and unit tests cover core behaviours. Tests are **hard-locked** to an isolated in-memory SQLite database (`sqlite_testing`) and must never use local, staging, or production MySQL. See [Database Safeguard](#database-safeguard).

```bash
php artisan test
```

| Area | Examples |
|---|---|
| Forms | `FormSubmissionTest` — validation for Contact, Sign In, Book Demo |
| Emails | `EmailTemplatesTest` |
| SEO | `SeoServiceTest` |
| Sitemap | `SitemapTest` |
| URLs | `TrailingSlashTest` |
| Errors | `NotFoundTest` |
| Admin | `LogViewerTest`, `SocialMediaSettingsTest`, `LogoUploadTest`, `ClearApplicationCacheTest`, `ClearCompiledViewsTest` |

Before opening a PR, also format with Pint:

```bash
./vendor/bin/pint
```

---

## Database Safeguard

Existing **local**, **staging**, and **production** database data is treated as protected and must never be deleted, truncated, reset, dropped, or overwritten by agents, scripts, or “recommended” package commands.

### Rules

1. **Never** run destructive Artisan or SQL commands against application databases, including:
   - `php artisan migrate:fresh`
   - `php artisan migrate:refresh`
   - `php artisan migrate:reset`
   - `php artisan db:wipe`
   - `php artisan db:seed` (or `--seed`) when it may overwrite existing rows
   - `TRUNCATE`, `DROP TABLE`, `DROP DATABASE`, or equivalent
2. **Never** point PHPUnit / Feature tests at the application database, staging, or production.
3. Tests **must** use the isolated `sqlite_testing` connection (`:memory:`, configured in `phpunit.xml`) or a dedicated `*_test` / `*_testing` database on localhost.
4. **Never** change `.env` database credentials automatically (`DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_URL`).
5. Additive `php artisan migrate` still requires **explicit approval** before an agent runs it, because it changes schema.
6. Laravel, Filament, Spatie, or other package docs that suggest `migrate:fresh` / seeders do **not** override this policy. Stop and ask first.
7. Prefer read-only verification: `php artisan migrate:status`, `php artisan db:show`, `php artisan db:table`, `SELECT`.

### How tests stay isolated

| Layer | What it does |
|---|---|
| `phpunit.xml` | Forces `APP_ENV=testing`, `DB_CONNECTION=sqlite_testing`, `DB_DATABASE=:memory:`, empty `DB_URL` (`force="true"` so shell/.env cannot leak) |
| `config/database.php` → `sqlite_testing` | Hardcoded `:memory:` SQLite; ignores `.env` `DB_DATABASE` / `DB_URL` |
| `tests/bootstrap.php` | Aborts PHPUnit before Laravel boots if the process env is not an isolated test DB |
| `tests/TestCase.php` | Aborts **before** `RefreshDatabase` if the resolved connection is not isolated |
| `.cursor/rules/database-safeguard.mdc` | Persistent Cursor agent rule (always apply) |

`RefreshDatabase` in Feature tests is safe **only** because it runs against the in-memory test database, not MySQL.

### Forbidden vs allowed

| Forbidden | Allowed (read-only or isolated) |
|---|---|
| `migrate:fresh`, `migrate:refresh`, `db:wipe` | `php artisan migrate:status` |
| Seeding production/staging/local app data | `php artisan test` / `vendor/bin/phpunit` (uses `sqlite_testing`) |
| Tests using `.env` MySQL (`ledgergenie`) | Isolated `*_test` database on `127.0.0.1` only, if explicitly configured |

If a required operation could modify or delete existing data, **stop and get explicit approval** before running it.

---

## Performance

### Asset Delivery
- Vite `manualChunks` splits `alpinejs`, `intl-tel-input`, and remaining vendor code
- ESBuild minify with `target: 'esnext'`, drops `console`/`debugger`, no legal comments
- CSS code splitting enabled

### Font Optimization
- Inter self-hosted as WOFF2 under `public/fonts/inter/`
- Weights `400`, `600`, `700` preloaded

### Image / Media
- `HasStandardMediaConversions` for shared Spatie conversions
- `ModulePathGenerator` for CDN-friendly, module-based paths
- Hero logo preload with `fetchpriority="high"` where applicable

### HTTP Caching
`SetPerformanceCacheHeaders` applies:

- Static assets: `Cache-Control: public, max-age=31536000, immutable`
- Public Blade pages: `public, max-age=3600, s-maxage=86400, must-revalidate`

### Database Efficiency
- Dashboard stats cached **5 minutes**
- Settings cached **1 hour** via `setting()`
- Visitor dedupe cache **15 minutes** per IP + path
- Visitor tracking post-response — no TTFB impact
- Admins can invalidate application cache and compiled views from **Website Settings** (see [Admin — Cache Maintenance](#admin--cache-maintenance-website-settings))

### Accessibility
- Skip-to-content link
- `scroll-smooth` and `<main id="main-content">`
- Typography plugin for long-form legal pages

---

## Development Guidelines

### Coding Standards
- PSR-4 / PSR-12 via **Laravel Pint**
- Validate in Form Request classes, not controllers
- Custom rules in `app/Rules/` implementing `ValidationRule`
- Follow the [Database Safeguard](#database-safeguard): never wipe local/staging/production data; tests stay on isolated SQLite

### Architecture Notes
- **Single responsibility** — `SeoService`, `RecaptchaService`, `LogParserService`, `MediaHelper`
- **Open/closed** — `SeoableInterface` lets models supply SEO without changing `SeoService`
- **Focused contracts** — `PublishableInterface`, `SeoableInterface`, `CategorizableInterface`, `TaggableInterface`
- **DRY** — `HasSeo`, `HasStandardMediaConversions`, `setting()` helper, `<x-seo-head>`, shared UI components

### Blade Component Namespaces
- `<x-layout.*>` — header, footer, modals, navigation
- `<x-ui.*>` — button, badge, card, container, CTA, phone, pricing-card, section-heading
- `<x-home.*>` / `<x-pricing.*>` / `<x-why-us.*>` / `<x-contact.*>` — page sections
- `<x-seo-head>` — head meta renderer

### Pricing Data
Plan names, prices, features, and billing copy live in `config/pricing.php` so marketing updates do not require Blade edits.

---

## Future Scalability

`app/Modules/` holds scaffolding and shared contracts:

| Module | Status | Description |
|---|---|---|
| **Blog** | Scaffolded | Articles, categories, tags, authors |
| **Case Studies** | Scaffolded | Client success stories |
| **Newsletter** | Scaffolded | Subscribers / mailing integrations |
| **Knowledge Base** | Scaffolded | Help docs / FAQ |
| **White Papers** | Planned | Gated downloads |
| **Landing Pages** | Planned | Campaign-specific pages |

Polymorphic contracts in `app/Modules/Common/Contracts/` are intended for shared category/tag systems without rewriting existing tables. See `app/Modules/README.md` for more detail.

---

## Contributing

1. Branch from `main` (or the active integration branch):
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. Format and test (tests use isolated SQLite; never `migrate:fresh` against app databases):
   ```bash
   ./vendor/bin/pint
   php artisan test
   ```

3. Commit with a clear message and open a pull request describing **what** changed and **why**.

---

## Deployment

> [!IMPORTANT]
> For full **cPanel** production and staging steps (folder layout, `.env`, database, permissions, cron, queues, troubleshooting, and checklists), see **[PRODUCTION_DEPLOYMENT.md](PRODUCTION_DEPLOYMENT.md)**.

### Multi-environment path bootstrap

`public/bootstrap-path.php` resolves the Laravel base path from `HTTP_HOST` for local, `stg.ledgergenie.ai`, and `ledgergenie.ai` / `www.ledgergenie.ai`. Update that file if server absolute paths change.

### Quick production commands

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan storage:link
php artisan queue:work database --sleep=3 --tries=3
```

Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`.

### Queue worker (Supervisor example)

```ini
[program:ledgergenie-queue]
command=php /path/to/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
directory=/path/to/ledgergenie-laravel
autostart=true
autorestart=true
user=www-data
numprocs=2
```

On shared cPanel hosts without Supervisor, use the cron/queue patterns documented in [PRODUCTION_DEPLOYMENT.md](PRODUCTION_DEPLOYMENT.md).

### Recommended server stack
- PHP 8.2+ with OPcache
- MySQL 8.0+
- Apache (`mod_rewrite`) or Nginx + PHP-FPM
- Redis for cache/queue when available
- Cloudflare (compatible with visitor country header)
- HTTPS required — `APP_URL` must use `https://` in production

---

## License

This project is **proprietary software**. All rights reserved by LedgerGenie.

The Laravel framework and other open-source dependencies retain their respective licenses (Laravel is [MIT](https://opensource.org/licenses/MIT)).

---

<div align="center">

Built with Laravel · Filament · Tailwind CSS

</div>
