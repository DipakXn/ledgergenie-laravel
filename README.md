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
- [Calendly (Book a Demo)](#calendly-book-a-demo)
- [Sign In & LedgerGenie API](#sign-in--ledgergenie-api)
- [Mail, SMTP & Email Logs](#mail-smtp--email-logs)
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

- Convert visitors into qualified leads (Contact, Sign In / checkout, Free Trial, Enterprise sales, and Book Demo flows)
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
| [spatie/laravel-sitemap](https://github.com/spatie/laravel-sitemap) | `^8.0` | Installed; sitemap output uses custom `SitemapService` (Blade XML) |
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
- **Dedicated media disk** — Spatie Media Library + admin Media Library write to the `media` disk (`MEDIA_ROOT` / `MEDIA_URL`). Local: `public/uploads`. Staging/production: `public_html/stg/uploads` and `public_html/uploads` via `App\Support\Media\MediaStoragePaths`.
- **Google reCAPTCHA v2** — Bot protection on Contact, Enterprise sales, and the legacy Book Demo form (loaded only when a widget is near the viewport)
- **LedgerGenie public API** — Plan lookup and signup/checkout for Sign In and Free Trial (`us.ledgergenie.ai`)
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
| Sitemap index | `/sitemap.xml` | Dynamic sitemap index |
| Page sitemap | `/page-sitemap.xml` | Core pages + CMS pages |
| Post sitemap | `/post-sitemap.xml` | Published blog posts |
| Custom sitemap | `/custom-sitemap.xml` | Admin-defined URLs |

All marketing pages share `layouts/app.blade.php` with global Header, Mobile Menu, Sign In Modal, Free Trial Modal, Enterprise Sales Modal, Book Demo Modal, Footer, and public-only analytics scripts.

> **Hybrid page resolution:** Core routes are registered in `routes/web.php`. `PageController` loads the matching published `Page` record. `PageTemplates` renders the Blade view for that record. The six marketing pages use `config/page-templates.php` and `resources/css/app.css`. A page created in the CMS stores its slug as the template key once, then renders `resources/views/pages/{template}.blade.php` and can load `resources/css/pages/{template}.css`. If no template is stored, the previous slug-to-view mapping is used. Unknown published slugs fall through the `/{slug}/` catch-all and 404 when no view exists.

### Lead Capture Popups

- **Sign In Modal** — Alpine.js form (region, user type, plan loaded from the LedgerGenie API, name, email, required company, optional phone, consent). Submits to `POST /sign-in/`. On success the browser is redirected to a Stripe checkout URL returned by the LedgerGenie signup API. A hidden `website` honeypot is rejected. There is no reCAPTCHA on this modal.
- **Free Trial Modal** — Same `POST /sign-in/` endpoint with `start_trial=true`. Trial is allowed only for the configured CPA Monthly (`cpa_monthly`) and Business Starter (`biz_starter`) plan codes. Business trials require a preferred start date; CPA trials must not send one.
- **Enterprise Sales Modal** — Opened from the Enterprise pricing card. Submits to `POST /sign-in/enterprise/` (name, email, required company, optional phone, message, consent, reCAPTCHA). Stored as a Sign In Request with plan `biz_enterprise` and does **not** call the LedgerGenie signup API.
- **Book Demo Modal** — Opens directly onto an inline Calendly widget. The meeting URL and API token come from Website Settings. After a visitor books a time, Laravel fetches the booking from the Calendly API and saves a Book Demo Request. See [Calendly (Book a Demo)](#calendly-book-a-demo).

### Admin Panel

Filament v5 panel is served at **`/lg-admin`** (custom path for security through obscurity).

| Module | Navigation Group | Description |
|---|---|---|
| Dashboard | — | KPI stat cards + 4 ApexCharts widgets |
| Contact Leads | CRM | CRUD, filters by status/source/date |
| Sign In Requests | CRM | Sign-in submission management |
| Book Demo Requests | CRM | Demo requests with CSV export; **Source** is Calendly or Website form |
| Pages | CMS | Page CMS with template, SEO, media, slug, and status |
| Website Settings | Administration | General, SEO, Open Graph, robots & custom crawler files, analytics, branding, **Book a Demo** (Calendly URL and API token) |
| Cache Management | Administration | Read-only cache status; clear sitemap, application, view, route, config, or all application caches (`admin.website_settings_maintenance`) |
| Maintenance Mode | Administration | Public website maintenance toggle (`admin.website_settings_maintenance`) |
| Queue monitor | Administration | Database queue backlog, failed jobs, maintenance actions, `queue:monitor` health (`admin.queue_monitor`) |
| Website health | Administration | Read-only snapshots of site, database, storage, scheduler, queue, SSL, and recent errors (`admin.website_health`) |
| SMTP Settings | Administration | Cluster: SMTP configuration, per-form admin recipients, Test SMTP, Email Logs |
| System Logs | Administration | Log viewer with search/filters/download/clear (**super admin only**) |
| Users | Administration | Admin user management with roles |

**Roles**

| Role | Access |
|---|---|
| `super_admin` | Full panel access, Users module (all roles), System Logs |
| `admin` | CRM, CMS (including Pages), Website Settings, Website health, Queue monitor, Cache/Maintenance, SMTP (Users module is **super admin only**) |
| `author` | CMS content only: Blog Posts, Categories, Tags, Media Library (no Pages, CRM, Administration, or Users) |

Panel access is enforced in `User::canAccessPanel()` (active accounts only). Resource and page authorization uses `config/admin-capabilities.php` and `App\Support\Admin\AdminCapabilities` — navigation hiding is not sufficient on its own.

### Admin — Cache Management

**Administration → Cache Management** (`admin.website_settings_maintenance`) shows read-only status (cache store, configuration cache, route cache) and six confirmed clear actions. Each successful action is audited in `maintenance_action_logs`.

| Action | Who can use it | What it clears |
|---|---|---|
| **Clear Sitemap Cache** | `admin`, `super_admin` | Sitemap segment keys in the application cache store |
| **Clear Application Cache** | `admin`, `super_admin` | All entries in the configured cache store (`Cache::flush()`) |
| **Clear View Cache** | `admin`, `super_admin` (writable paths) | Compiled Blade files (`view:clear`) |
| **Clear Route Cache** | `admin`, `super_admin` (writable `bootstrap/cache/`) | Cached route file (`route:clear`) |
| **Clear Configuration Cache** | `admin`, `super_admin` (writable `bootstrap/cache/`) | Cached config file (`config:clear`) |
| **Clear All Application Cache** | `admin`, `super_admin` (all path guards) | Config, route, view, then application cache (in that order; not full `optimize:clear`) |

**Audit trail:** After a successful clear, the app attempts to record the action in `maintenance_action_logs` (user, email, action, environment, IP, timestamp). Clear-all logs one row (`clear_all_application_cache`).

**Prerequisite migration:** The audit table is created by `2026_09_16_000001_create_maintenance_action_logs_table.php`. Run `php artisan migrate` on each environment before using these actions. Verify with `php artisan migrate:status`.

**Resilient behaviour:** Clears succeed even if the audit table is missing or the audit insert fails. A warning is written to `storage/logs/laravel.log` instead; the admin still sees a success notification for the clear itself.

**Filesystem guards:** View and clear-all actions require a writable `storage/framework/views/` and `bootstrap/cache/`. Route, config, and clear-all require writable `bootstrap/cache/` (common cPanel requirement).

**CLI / deploy:** `optimize:clear`, `event:clear`, and rebuild commands (`config:cache`, `route:cache`, etc.) remain deploy/cron tasks — see [Laravel_Cron_Jobs.md](doc/Laravel_Cron_Jobs.md). Admin clear-all does not replace post-deploy optimization.

> The `cache` table must be dedicated to this application. `Cache::flush()` removes all rows in the configured default cache store; `CACHE_PREFIX` does not limit flush scope.

### Admin — Website health

**Administration → Website health** (`admin.website_health`) shows read-only snapshots of the public site, database, storage, disk space, scheduler and queue signals, SSL certificate (HTTPS URLs), environment details, and recent log errors. Use **Run check** for an on-demand snapshot (throttled). Scheduled checks run every five minutes via `website-health:run` when server cron executes `schedule:run`. History is pruned daily (`website-health:prune`) according to `WEBSITE_HEALTH_HISTORY_RETENTION_DAYS` (default 30). Optional env: `WEBSITE_HEALTH_URL` (defaults to `APP_URL`), `WEBSITE_HEALTH_CHECK_SSL=false` for local dev.

**Prerequisite migration:** `2026_12_10_000000_create_website_health_checks_table.php`. Run `php artisan migrate` on each environment before relying on history. Until migrated, the module UI loads but **Run check** will fail when saving a snapshot.

### Admin — Public maintenance mode

**Administration → Maintenance Mode** (`admin.website_settings_maintenance`) toggles Laravel’s native maintenance flag (`down` / `up`), the same flag deploy scripts use. Enabling asks for confirmation. Visitors see the branded 503 page. **`/lg-admin` (including login), Livewire (`livewire/*` and `livewire-*`), and the emergency bypass path** stay available so admins can sign in and use the panel. Users with **`admin.website_settings_maintenance`** receive a bypass cookie on enable/login and an emergency bypass URL in the success notification; use **Regenerate bypass URL** only when you need a new link (re-saving while already enabled keeps the same secret). Successful enable/disable actions are audited in `maintenance_action_logs` when that table exists.

### CMS — Page Management

`PageResource` provides:

- **General** — Title, auto-slug from title, read-only template key, Blade and CSS file status, draft / published / scheduled
- **SEO** — Meta title/description, canonical URL, robots meta, Open Graph image (Spatie Media Library), JSON-LD schema
- **Media** — Featured image for SEO, social sharing, and listings. It is not the in-page hero
- **Published scope** — Includes `status = published` and `status = scheduled` where `published_at <= now()`

**New page workflow**

1. Create the page in **CMS → Pages**. The first save writes `resources/views/pages/{template}.blade.php` and `resources/css/pages/{template}.css`. The template key is the slug at that moment.
2. Customize those files in Cursor. The starter Blade extends `layouts.app` and prints the page title. The starter CSS is a comment. Global styles still come from `resources/css/app.css`.
3. Restart `npm run dev` so Vite picks up the new CSS file, or run `npm run build` before deploy.
4. Publish the page. A new page cannot be published until both files exist. On production and staging it also needs the CSS entry in `public/build/manifest.json`.

**Template and slug**

The template key is the file name. The slug is the public URL. They start as the same value and then stay independent. Renaming a draft slug does not rename or regenerate the files. Published and scheduled slugs stay locked until the page is set back to draft.

Deleting a page does not delete its Blade or CSS files. Pages are not soft-deleted, so there is no restore step. A later page that gets the same template key reuses the files and does not overwrite them.

**Existing marketing pages**

Home, Pricing, Why Us, Contact, Privacy, and Terms keep their current Blade files and template keys (`home`, `pricing`, `why-us`, `contact`, `privacy`, `terms`). They do not get a generated page CSS file. They keep using `resources/css/app.css`. The admin shows CSS as **Missing** for those pages, with a note that the global stylesheet is enough. Saving or publishing them does not require a page CSS file.

**Missing files**

If the Blade file for a new page is missing, the public URL 404s and **View on site** is disabled. Put the file back at the original template path, or leave the page as a draft. Do not rename the files when the slug changes.

**Deployment**

Commit the generated Blade and CSS files with the app. Run `npm run build` after a new CSS file is added and deploy `public/build`. Blade is read by PHP. Clear compiled views on deploy when view cache is enabled. Creating a page on the server needs the PHP user to be able to write `resources/views/pages` and `resources/css/pages`. The intended path is to create the page locally, edit the files, build, and deploy.

Slugs may contain only lowercase letters, numbers, and hyphens. `/` remains the homepage slug. New pages cannot use slugs reserved for existing templates, marketing URLs, or system routes such as `blog`, `contact`, or `lg-admin`. An existing page can keep its current slug.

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
| Sign In / Free Trial | `POST /sign-in/` | `StoreSignInRequest` | `SignInRequestNotification` |
| Enterprise sales | `POST /sign-in/enterprise/` | `StoreEnterpriseSalesRequest` | `EnterpriseSalesRequestNotification` |
| Plan lookup | `GET /sign-in/plans/` | query `user_type` | — |
| Book Demo (legacy form) | `POST /book-demo/` | `StoreBookDemoRequest` | `BookDemoRequestNotification` |
| Book Demo (Calendly) | `POST /book-demo/calendly/` | invitee + event URIs only | `BookDemoRequestNotification` |

**Validation highlights**

- Contact: name, email, message (min 10), consent, reCAPTCHA; company/phone optional
- Sign In / Free Trial: region, user type (`CPA`/`Business`), plan code checked against the LedgerGenie API (`ValidLedgerGeniePlanCode`), name, email, **required** company, consent; phone optional. Preferred date is required only for a Business free trial. A hidden `website` field is prohibited (honeypot). No reCAPTCHA
- Enterprise sales: name, email, company, message (min 10), consent, reCAPTCHA; phone optional; honeypot `website`
- Book Demo (legacy `POST /book-demo/`): region, user type, plan, preferred date and time, name, email, consent, reCAPTCHA; company/phone/message optional. The public popup uses Calendly instead; see [Calendly (Book a Demo)](#calendly-book-a-demo)
- E.164 phone rule (`ValidE164Phone`) when phone is provided
- reCAPTCHA v2 (`Recaptcha` rule + `RecaptchaService`) on Contact, Enterprise sales, and the legacy Book Demo form
- `throttle:5,1` on form POSTs; `throttle:30,1` on plan lookup

Admin notification recipients are resolved per form (Contact, Sign In, Book Demo) with a default fallback. See [Mail, SMTP & Email Logs](#mail-smtp--email-logs).

Responsive HTML email templates live under `resources/views/emails/` with a shared `emails/layout.blade.php`.

### Security

- Custom admin path: `/lg-admin`
- Role-based panel access (`super_admin`, `admin`, `author`) via `AdminCapabilities`
- CSRF protection on web routes
- Rate limiting on public form endpoints
- Encrypted cookies middleware on the Filament panel
- reCAPTCHA v2 on Contact, Enterprise sales, and the legacy Book Demo form (Sign In, Free Trial, and the Calendly popup do not show reCAPTCHA)
- Sign In checkout redirects are accepted only for `checkout.stripe.com`, `billing.stripe.com`, and `us.ledgergenie.ai`
- Trailing-slash enforcement via `EnsureTrailingSlash` for consistent canonical URLs
- Database-backed sessions (`SESSION_DRIVER=database`; encryption optional via `SESSION_ENCRYPT`)

### Sitemap, Robots & LLMs

`/sitemap.xml`, `/page-sitemap.xml`, `/post-sitemap.xml`, `/custom-sitemap.xml`, `/robots.txt`, and `/llms.txt` are Laravel routes (`SitemapController`, `RobotsController`, `LlmsController`), not static files served first. `CrawlerFilesService` and `SitemapService` resolve content in this order:

1. Custom text saved in **Website Settings → Sitemap** (advanced `sitemap_xml` override) or **Robots & Indexing** (`robots_txt` / `llms_txt`)
2. A non-empty file at `public/sitemap.xml`, `public/robots.txt`, or `public/llms.txt`
3. Generated content

The default dynamic sitemap is a **sitemap index** at `/sitemap.xml` that references per-type urlsets. Configure generation in **Website Settings → Sitemap** (enable/disable, cache TTL, optional `lastmod` / `changefreq` / `priority`, content-type defaults, and custom URLs). Publishing or updating pages and posts invalidates sitemap cache entries.

Generated `robots.txt`:

- Non-production, or `ROBOTS_DISALLOW_ALL=true`: `Disallow: /` for all user agents; optional `Sitemap:` line when enabled in Website Settings
- Production with disallow-all unset or `false`: allow `/`, disallow `/lg-admin/`, `/livewire/`, and `/sign-in/plans/`; optional `Sitemap:` line when **Add Sitemap directive to robots.txt** is on

The checked-in `public/robots.txt` currently blocks major crawlers and points at the production sitemap. Because a non-empty public file overrides generation, clear that file (or replace it) and leave the Website Settings fields empty when you want the dynamic robots file. Set `robots_default_index=noindex` on staging.

Generated `llms.txt` is Markdown (llms.txt v2.1-style): site name, default meta description, `Base URL`, primary and CMS page links (same indexability rules as the sitemap), blog posts, and links to the sitemap and robots files. It is served even on staging when robots blocks crawlers.

`TrailingSlashUrlGenerator` keeps sitemap, canonical, and redirects consistent.

### Media Storage

Uploads use a dedicated `media` filesystem disk (not Laravel’s default `public` disk). Resolution is centralized in `App\Support\Media\MediaStoragePaths` (`config/filesystems.php`).

| Env var | Local default | Staging / production (when unset or legacy `public/uploads`) |
|---|---|---|
| `MEDIA_DISK` | `media` | `media` |
| `MEDIA_ROOT` | `public/uploads` → `{project}/public/uploads` | `staging` → `/home/ledgergenie/public_html/stg/uploads`; `production` → `/home/ledgergenie/public_html/uploads` |
| `MEDIA_URL` | `/uploads` | `/uploads` (served from the website document root, not the Laravel app tree) |

| Path | Role |
|---|---|
| `ledgergenie-staging/` / `ledgergenie-production/` | Laravel code, `.env`, `vendor`, `storage/` |
| `public_html/stg/` or `public_html/` | Visitor-facing `build/`, `index.php`, and **`uploads/`** (live media) |

On staging/production, set **`PUBLIC_PATH`** in `.env` to the same absolute path as the website folder (`PUBLIC_DIR` in `deploy-config.sh`) so `public_path()`, Vite, Filament, and sitemap use that docroot—not `{app}/public`. Uploads stay on **`MEDIA_ROOT`** / `UPLOADS_DIR` under `public_html/*/uploads`.

`ModulePathGenerator` organizes files (`logos/`, `pages/`, `blogs/`, `content-blocks/`, `media-library/`, etc.). Commands: `php artisan media:migrate-storage` (legacy `storage/app/public`), `php artisan media:index-library` (catalog). Deploy: see [doc/DEPLOYMENT-GitHub-GUIDE.md](doc/DEPLOYMENT-GitHub-GUIDE.md) (`UPLOADS_DIR`, `deploy.sh`).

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

On a brand-new database you can seed the default super admin, website settings, and the six marketing pages:

```bash
php artisan db:seed
```

The seeder uses `updateOrCreate`. Running it again resets `admin@ledgergenie.ai` to password `password` and refreshes seeded settings and pages. Do not run it against a database that already has live data. Change that password on first login at `/lg-admin`.

Alternatively, create a user without touching CMS data:

```bash
php artisan make:filament-user
```

> After `make:filament-user`, set `role` to `super_admin`, `admin`, or `author` (defaults to `admin`). Inactive users (`is_active = 0`) cannot access the panel.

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
> `MAIL_ADMIN_ADDRESS` is the fallback inbox for lead notifications. Per-form overrides in **SMTP Settings** take priority when set. See [Mail, SMTP & Email Logs](#mail-smtp--email-logs).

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

These defaults work for Local, Staging, and Production. Laravel 12 migrations in `database/migrations/` create `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, plus application tables (`contact_leads`, `sign_in_requests`, `book_demo_requests`, `pages`, `page_visits`, `website_settings`, `media`, `smtp_settings`, `notification_recipient_settings`, `email_logs`, `maintenance_action_logs`).

`QUEUE_MONITOR_MAX` is the threshold for `php artisan queue:monitor` (scheduled every minute). If the database queue exceeds this many waiting jobs, Laravel dispatches a `QueueBusy` event.

> [!TIP]
> Redis may replace `CACHE_STORE` / `QUEUE_CONNECTION` later if it is available. Keep `SESSION_DRIVER=database` unless you intentionally move sessions.

### Media & Filesystem
```env
FILESYSTEM_DISK=local
MEDIA_DISK=media
# Local:
MEDIA_ROOT=public/uploads
# Staging (recommended explicit):
# MEDIA_ROOT=/home/ledgergenie/public_html/stg/uploads
# Production (recommended explicit):
# MEDIA_ROOT=/home/ledgergenie/public_html/uploads
MEDIA_URL=/uploads
```

On staging/production, set `APP_ENV` to `staging` or `production` so relative `MEDIA_ROOT=public/uploads` is remapped to the correct `public_html` folder. Match `UPLOADS_DIR` in server `deploy-config.sh` (see **DEPLOYMENT-GitHub-GUIDE.md**).

For S3-backed media, configure `AWS_*` and point the media disk / `MEDIA_DISK` accordingly.

### Crawlers
```env
# null = block all crawlers except when APP_ENV=production
ROBOTS_DISALLOW_ALL=
```

### LedgerGenie public API (Sign In & Free Trial)

These are not admin settings. They point this marketing site at the LedgerGenie product API.

```env
LEDGERGENIE_API_BASE_URL=https://us.ledgergenie.ai/api
LEDGERGENIE_APP_BASE_URL=https://us.ledgergenie.ai
LEDGERGENIE_SIGNUP_SUCCESS_URL=https://us.ledgergenie.ai/signup/complete?session_id={CHECKOUT_SESSION_ID}
LEDGERGENIE_SIGNUP_CANCEL_URL=https://us.ledgergenie.ai/signup/canceled
LEDGERGENIE_API_TIMEOUT=30
LEDGERGENIE_API_CONNECT_TIMEOUT=10
LEDGERGENIE_PLANS_CACHE_TTL=300
```

Trial plan codes and the Enterprise plan code live in `config/ledgergenie.php` (`cpa_monthly`, `biz_starter`, `biz_enterprise`). Calendly is **not** configured here; see [Calendly (Book a Demo)](#calendly-book-a-demo).

---

## Calendly (Book a Demo)

The public Book a Demo popup embeds Calendly. Meeting URL and API token are configured in the admin panel and stored in `website_settings`. They are not set in `config/services.php` or `.env`.

| Layer | Behaviour |
|---|---|
| Public site | `resources/views/components/layout/book-demo-modal.blade.php` loads the inline widget from the saved meeting URL |
| Configuration | **Website Settings → Book a Demo** |
| Lead storage | After `calendly.event_scheduled`, the browser posts only Calendly API URIs. The server loads the booking with the API token and creates a Book Demo Request |
| Admin CRM | **Book Demo Requests**. Source is **Calendly** when `calendly_invitee_uri` is filled, otherwise **Website form** |

### Admin settings

**Path:** `/lg-admin` → **Website Settings** → **Book a Demo** → **Calendly**

| Field | Purpose |
|---|---|
| Calendly Meeting URL | Full `https://calendly.com/...` link. Used by the widget and to confirm the booked event type matches this link |
| Calendly API Token | Personal access token for server-side Calendly API calls. Stored encrypted. The saved token is shown in the field after save. Leave the field blank to keep the current token; paste a new value only to replace it |

| Setting key | Group | Storage |
|---|---|---|
| `calendly_meeting_url` | `calendly` | Plain text URL |
| `calendly_api_token` | `calendly` | `Crypt::encryptString()` ciphertext |

Access goes through `App\Services\Calendly\CalendlySettings`. The token is excluded from the public `setting()` cache (`WebsiteSetting::allCached()`).

Create a new Calendly personal access token with these scopes (scopes cannot be edited later):

- `users:read`
- `scheduled_events:read`
- `event_types:read` — required so the booked event type can be matched to the meeting URL

Without `event_types:read`, Calendly can confirm the booking while LedgerGenie fails to save it (API 403).

### Visitor flow

1. Alpine reads `calendlyUrl` from `CalendlySettings::meetingUrl()`.
2. If the URL is missing or invalid, the modal stays open and shows: “Scheduling is temporarily unavailable. Please try again later.” Calendly assets are not preloaded.
3. If a URL is set, the modal calls `Calendly.initInlineWidget`.
4. On `postMessage` from `https://calendly.com` (`calendly.event_scheduled`), the page POSTs only `invitee_uri` and `event_uri` to `POST /book-demo/calendly/` with the CSRF token.

The API token is never sent to the browser, HTML, JavaScript, logs, or API responses.

### Saving a booking

`BookDemoController::storeFromCalendly` calls `App\Services\Calendly\CalendlyBookDemoSync`. The route uses the same `throttle:5,1` limit as the other public forms.

1. Validate the two URIs (required, max 255) and accept only `https://api.calendly.com` scheduled-event and invitee paths. Redirects are disabled.
2. If `calendly_invitee_uri` already exists, return that lead. No second row and no second admin email.
3. Fetch the invitee and the event with the Website Settings token.
4. Confirm the invitee belongs to the event, then compare the event type scheduling URL with the configured meeting URL.
5. Map Calendly answers (region, user type, phone, company, and remaining answers) and the event times into `book_demo_requests`. New Calendly rows store `plan` as `''`.
6. Send `BookDemoRequestNotification` only when a new row is created.

If the save fails, the visitor sees that the demo time is reserved with Calendly but the details could not be saved. Logs record the HTTP status only.

| Cause | Response |
|---|---|
| Missing or invalid API token | 503 |
| Calendly 404 | 422 |
| Calendly 401, 403, or another API error | 502 |
| Booked event type does not match the meeting URL | 422 |

`POST /book-demo/` (`StoreBookDemoRequest`) remains for the older multi-field form. The current popup does not use that form.

`calendly_invitee_uri` is a nullable unique column on `book_demo_requests` (`2026_09_24_000000_add_calendly_invitee_uri_to_book_demo_requests_table.php`). Existing rows stay `NULL`.

| Area | Location |
|---|---|
| Settings | `app/Services/Calendly/CalendlySettings.php` |
| Import | `app/Services/Calendly/CalendlyBookDemoSync.php` |
| HTTP | `app/Http/Controllers/BookDemoController.php` |
| Admin form | `app/Filament/Pages/ManageWebsiteSettings.php` |
| CRM | `app/Filament/Resources/BookDemoRequestResource.php` |
| Popup | `resources/views/components/layout/book-demo-modal.blade.php` |

| Symptom | What to check |
|---|---|
| “Scheduling is temporarily unavailable” | Meeting URL is blank or is not an `https://calendly.com/...` link |
| Calendly confirms the time, the modal shows a save error, and no CRM row appears | Token, scopes, or a meeting URL that does not match that event type |
| Log status 403 on the event type lookup | Token is missing `event_types:read`; create a new token and save it in Website Settings |
| Code still expects `CALENDLY_API_TOKEN` | Clear a stale config cache with `php artisan config:clear`. Calendly is not read from `.env` |

---

## Sign In & LedgerGenie API

Sign In and Free Trial call the LedgerGenie product API. Enterprise sales stay local.

| Step | What happens |
|---|---|
| Plan list | The modal calls `GET /sign-in/plans/?user_type=CPA` or `Business` (`throttle:30,1`). Laravel proxies `GET {LEDGERGENIE_API_BASE_URL}/public/plans` and caches the result for `LEDGERGENIE_PLANS_CACHE_TTL` seconds (default 300). One-time plans are dropped |
| Submit | `POST /sign-in/` stores a `sign_in_requests` row, then `LedgerGenieApiService::signup()` posts to `/public/signup/{cpa\|business}` |
| Success | The JSON response includes `redirect_url` only when the host is in `config/ledgergenie.php` → `allowed_redirect_hosts` |
| Active subscription | HTTP 409 with `active_subscription` can return a billing-portal URL on the same allowlist |
| Stale plan | `plan_not_found` and similar errors set `reload_plans` and forget the plans cache |

Region names from the modal are mapped to ISO codes with `config/region_codes.php` (`RegionCodeMapper`) before they are sent as `region_code`.

The API token is not used. These endpoints are public on the product API. Timeouts are `LEDGERGENIE_API_TIMEOUT` (30s) and `LEDGERGENIE_API_CONNECT_TIMEOUT` (10s).

| Area | Location |
|---|---|
| Config | `config/ledgergenie.php` |
| HTTP client | `app/Services/LedgerGenie/LedgerGenieApiService.php` |
| Controller | `app/Http/Controllers/SignInController.php` |
| Sign In UI | `resources/views/components/layout/sign-in-modal.blade.php` |
| Free Trial UI | `resources/views/components/layout/free-trial-modal.blade.php` |
| Enterprise UI | `resources/views/components/layout/enterprise-sales-modal.blade.php` |

---

## Mail, SMTP & Email Logs

Outgoing mail uses `.env` `MAIL_*` until an admin turns on **Dynamic SMTP**. When that toggle is on, `DynamicSmtpManager` replaces the mailer for web requests and for queued jobs.

**Path:** `/lg-admin` → **Administration** → **SMTP Settings**

| Page | Purpose |
|---|---|
| Configuration | Host, port, encryption (none / SSL / TLS), authentication, encrypted password, from address and name. Enable Dynamic SMTP to stop using `.env` mail settings |
| Admin notification recipients | Default inbox, plus optional overrides for Contact, Sign In (including Enterprise sales), and Book a Demo. Blank overrides fall back to the default, then `MAIL_ADMIN_ADDRESS`, then `MAIL_FROM_ADDRESS` |
| Test SMTP | Sends immediately. It is not queued |
| Email Logs | Read-only log of outgoing messages (status, recipient, subject, body). Failed messages can be resent |

Tables: `smtp_settings`, `notification_recipient_settings`, `email_logs` (migrations dated `2026_09_13` and `2026_09_15`). Passwords are stored encrypted. `MailServiceProvider` registers the `dynamic_smtp` transport and writes email logs on send.

Lead and newsletter notifications are queued through `SendOutboundMailJob` (`QUEUE_CONNECTION=database`). A queue worker must be running or those messages stay in `jobs`. Test SMTP in the admin panel is never queued.

---

## Project Structure

```
ledgergenie-laravel/
├── app/
│   ├── Console/Commands/MigrateMediaStorage.php
│   ├── Enums/                          # NotificationKey, EmailLogStatus, SMTP enums
│   ├── Filament/
│   │   ├── Clusters/SmtpSettings/      # SMTP config, test send, email logs
│   │   ├── Pages/                      # Dashboard, Website Settings, System Logs, Login
│   │   ├── Resources/                  # CRM leads, Pages, Users, Email Logs
│   │   └── Widgets/                    # KPI cards, charts, recent sign-ins
│   ├── Http/Controllers/               # Pages, forms, sitemap, robots
│   ├── Mail/                           # Lead notifications + test SMTP
│   ├── Models/                         # Leads, pages, settings, SMTP, email logs
│   ├── Modules/                        # Scaffolded Blog, Case Studies, KB, Newsletter
│   ├── Providers/                      # App, Mail, Filament admin panel
│   ├── Services/
│   │   ├── Calendly/                   # Meeting URL, token, booking import
│   │   ├── LedgerGenie/                # Public plans + signup API
│   │   ├── Mail/                       # Dynamic SMTP, recipients, email logs
│   │   ├── Maintenance/                # Cache/view clears + audit
│   │   └── Seo/                        # 3-tier SEO
│   └── Support/                        # PageTemplates, RegionCodeMapper
├── config/
│   ├── crawler.php                     # ROBOTS_DISALLOW_ALL
│   ├── ledgergenie.php                 # Product API + trial plan codes
│   ├── page-templates.php              # CMS template → Blade view
│   ├── pricing.php                     # Pricing page copy
│   ├── product-menu.php                # Header product menu items
│   ├── region_codes.php                # Country name → ISO code
│   └── services.php                    # reCAPTCHA
├── database/migrations/                # Users, cache, jobs, leads, pages, media, visits,
│                                       # settings, SMTP, email logs, maintenance audit
├── doc/
│   ├── DEPLOYMENT-GitHub-GUIDE.md      # cPanel git deploy (deploy.sh, UPLOADS_DIR)
│   ├── PRODUCTION_DEPLOYMENT.md        # Server layout, .env, media paths, troubleshooting
│   └── Laravel_Cron_Jobs.md            # Server commands, cron, queues
├── public/
│   ├── bootstrap-path.php              # Local / staging / production Laravel base path
│   ├── fonts/inter/                    # Self-hosted Inter variable font
│   ├── uploads/                        # Local media disk root only; live staging/prod use public_html/*/uploads
│   ├── robots.txt                      # Optional override; see Sitemap, Robots & LLMs
│   └── llms.txt                        # Optional override; see Sitemap, Robots & LLMs
├── resources/views/
│   ├── components/                     # layout, ui, home, pricing, why-us, contact
│   ├── emails/
│   ├── layouts/app.blade.php
│   └── pages/                          # One Blade file per page template
├── routes/web.php
├── routes/console.php                  # queue:monitor schedule
└── tests/                              # Isolated sqlite_testing only
```

---

## Dashboard Overview

Admin panel: **`/lg-admin`** — navigation groups **CRM**, **CMS**, and **Administration**.

### Default Dashboard

**KPI cards (`AnalyticsOverviewWidget`)** — Contact Leads, Sign In Requests, Book Demo Requests, Combined Leads, Total Visitors, Visitors Today, Published Pages, Draft Pages.

**Charts**

- Leads Overview (stacked bar, 6 months)
- Daily Visitors (area, 30 days)
- Recent Sign In Requests (table of the latest onboarding rows)
- Lead Sources (donut)
- Monthly Conversions (line, 12 months)

### CRM Group
| Resource | Key fields |
|---|---|
| Contact Leads | Name, email, company, phone, message, source, IP, status, date |
| Sign In Requests | Region, user type, plan, preferred date, name, email, company, phone, status. Enterprise inquiries are stored here with plan `biz_enterprise` |
| Book Demo Requests | Region, user type, plan, preferred date/time, name, email, company, phone, message, status, Calendly source (+ CSV export) |

### CMS Group
| Resource | Features |
|---|---|
| Pages | Title, slug, template key, Blade/CSS file status, draft/published/scheduled, SEO tab, featured image |

### Administration Group
| Page | Description |
|---|---|
| Website Settings | General, SEO defaults, Open Graph, robots & custom crawler files, analytics IDs, branding, Calendly meeting URL and API token |
| Cache Management | Cache status + sitemap, application, view, route, config, and clear-all maintenance actions |
| SMTP Settings | Dynamic SMTP, notification recipients, test send, email logs |
| System Logs | Searchable log viewer (super admin only) |
| Users | Name, email, password, role (`super_admin` / `admin` / `author`), active toggle |

---

## Testing

PHPUnit feature and unit tests cover core behaviours. Tests are **hard-locked** to an isolated in-memory SQLite database (`sqlite_testing`) and must never use local, staging, or production MySQL. See [Database Safeguard](#database-safeguard).

```bash
php artisan test
```

| Area | Examples |
|---|---|
| Forms | `FormSubmissionTest`, `EnterpriseSalesRequestTest`, `BookDemoSubmissionTest` |
| Sign In API | `SignInApiIntegrationTest` |
| Calendly | `CalendlySettingsTest`, `BookDemoCalendlyImportTest`, `BookDemoCalendlyViewTest` |
| Mail | `EmailTemplatesTest`, `DynamicSmtpSettingsTest`, `QueuedDynamicSmtpTest`, `NotificationRecipientTest`, `EmailLogAndTestSmtpTest`, `SmtpAdminAuthorizationTest` |
| SEO & crawlers | `SeoServiceTest`, `SeoMetadataTest`, `SitemapTest`, `RobotsTest`, `AnalyticsScriptsTest`, `DeferredThirdPartyScriptsTest` |
| Pages | `PageTemplateTest`, `PageTemplatesTest` |
| URLs | `TrailingSlashTest`, `NotFoundTest` |
| Admin | `LogViewerTest`, `SocialMediaSettingsTest`, `LogoUploadTest`, `ClearApplicationCacheTest`, `ClearCompiledViewsTest`, `MaintenanceAuditLoggerTest`, `AdminDashboardUiTest`, `AdminLoginPageTest` |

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
- Inter is self-hosted as a single variable WOFF2: `public/fonts/inter/InterVariable-latin.woff2`
- That file is preloaded from `layouts/app.blade.php`

### Image / Media
- `HasStandardMediaConversions` for shared Spatie conversions
- `ModulePathGenerator` for CDN-friendly, module-based paths
- Homepage dashboard screenshot is preloaded as WebP on viewports `640px` and wider
- reCAPTCHA and `intl-tel-input` load from `resources/js/integrations.js` when a form needs them, not on first paint
- Calendly widget CSS/JS are preloaded only when a meeting URL is configured

### HTTP Caching
`SetPerformanceCacheHeaders` applies:

- Static assets: `Cache-Control: public, max-age=31536000, immutable`
- Public Blade pages (guests): `public, max-age=3600, s-maxage=86400, must-revalidate`
- Public Blade pages (authenticated panel users): `private, no-store` so personalized markup (frontend admin toolbar, session) is not stored at the edge
- `Vary: Accept-Encoding, Cookie` on HTML responses

**Cloudflare / CDN check:** After deploy, confirm logged-in HTML returns `Cache-Control: private, no-store` and `CF-Cache-Status` is `BYPASS` or `DYNAMIC` when the session cookie is present. Avoid cache-everything rules on HTML without bypassing on the Laravel session cookie.

### Database Efficiency
- Dashboard stats cached **5 minutes**
- Settings cached **1 hour** via `setting()`
- Visitor dedupe cache **15 minutes** per IP + path
- Visitor tracking post-response — no TTFB impact
- Admins can manage caches from **Cache Management** (see [Admin — Cache Management](#admin--cache-management))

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
- **Single responsibility** — `SeoService`, `RecaptchaService`, `LogParserService`, `MediaHelper`, `LedgerGenieApiService`, `CalendlyBookDemoSync`, `DynamicSmtpManager`
- **Open/closed** — `SeoableInterface` lets models supply SEO without changing `SeoService`
- **Focused contracts** — `PublishableInterface`, `SeoableInterface`, `CategorizableInterface`, `TaggableInterface`
- **DRY** — `HasSeo`, `HasStandardMediaConversions`, `setting()` helper, `<x-seo-head>`, shared UI components

### Blade Component Namespaces
- `<x-layout.*>` — header, footer, sign-in, free-trial, enterprise, book-demo, analytics scripts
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
> **Git deploy:** **[doc/DEPLOYMENT-GitHub-GUIDE.md](doc/DEPLOYMENT-GitHub-GUIDE.md)** (`deploy.sh`, `deploy-config.sh`, `UPLOADS_DIR`, media path checks).  
> **Server setup:** **[doc/PRODUCTION_DEPLOYMENT.md](doc/PRODUCTION_DEPLOYMENT.md)** (folder layout, `.env`, `MEDIA_ROOT`, permissions, cron, queues).  
> **Cron / CLI:** **[doc/Laravel_Cron_Jobs.md](doc/Laravel_Cron_Jobs.md)**.

### Multi-environment path bootstrap

`public/bootstrap-path.php` (copied into each website folder on the server) resolves the Laravel **application** path from `HTTP_HOST`:

| Host | App folder |
|---|---|
| Local | Project root |
| `stg.ledgergenie.ai` | `/home/ledgergenie/ledgergenie-staging` |
| `ledgergenie.ai` / `www.ledgergenie.ai` | `/home/ledgergenie/ledgergenie-production` |

**Media** paths are separate: `MediaStoragePaths` maps uploads to `public_html/stg/uploads` or `public_html/uploads`, not `ledgergenie-*/public/uploads`.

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

Set `APP_ENV=production`, `APP_DEBUG=false`, and production `MEDIA_ROOT=/home/ledgergenie/public_html/uploads` in `.env` (see **Media & Filesystem** above). `storage:link` is for Laravel’s `public` disk, not Spatie’s `media` disk.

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

On shared cPanel hosts without Supervisor, use the cron/queue patterns documented in [doc/PRODUCTION_DEPLOYMENT.md](doc/PRODUCTION_DEPLOYMENT.md).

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
