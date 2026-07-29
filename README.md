<div align="center">

# LedgerGenie — Laravel Marketing Platform

**Intelligent Bookkeeping Automation for CPA Firms & SMBs**

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-v5-F59E0B?style=for-the-badge&logo=filament&logoColor=white)](https://filamentphp.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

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
- [Performance](#performance)
- [Development Guidelines](#development-guidelines)
- [Future Scalability](#future-scalability)
- [Contributing](#contributing)
- [Deployment](#deployment)
- [License](#license)

---

## Project Overview

LedgerGenie is a production-grade Laravel marketing website and admin platform built for an AI-powered bookkeeping SaaS. It serves as the public-facing marketing site and an internal admin control panel for managing leads, page content, SEO, and website settings.

The application is built on **Laravel 12**, powered by a **Filament v5** admin panel, and driven by a modular, extensible architecture designed to scale into a full-featured CMS with Blog, Case Studies, Newsletter, and Knowledge Base modules.

### Purpose

- Convert website visitors into qualified leads (Contact, Sign In, Book Demo flows)
- Provide administrators with a full-featured dashboard for tracking analytics, managing leads, and configuring the site
- Deliver excellent SEO performance with a 3-tier hierarchical meta system, Open Graph support, JSON-LD schema markup, and dynamic sitemap generation
- Achieve top PageSpeed/Core Web Vitals scores through optimized asset delivery, font preloading, image optimization, and HTTP cache headers

---

## Tech Stack

### Backend
| Package | Version | Purpose |
|---|---|---|
| [Laravel](https://laravel.com) | `^12.0` | Core application framework |
| [Filament](https://filamentphp.com) | `5.0` | Admin panel & resource management |
| [filament/spatie-laravel-media-library-plugin](https://filamentphp.com/plugins/filament-spatie-media-library) | `^5.0` | Media uploads inside Filament forms |
| [spatie/laravel-medialibrary](https://spatie.be/docs/laravel-medialibrary) | `^11.23` | Image/file media management with conversions |
| [spatie/laravel-sitemap](https://github.com/spatie/laravel-sitemap) | `^8.0` | Dynamic XML sitemap generation |
| [leandrocfe/filament-apex-charts](https://github.com/leandrocfe/filament-apex-charts) | `^5.1` | ApexCharts widgets in Filament dashboard |
| [giggsey/libphonenumber-for-php](https://github.com/giggsey/libphonenumber-for-php) | `^9.0` | E.164 phone number validation |
| [laravel/tinker](https://github.com/laravel/tinker) | `^2.10.1` | REPL for development |

### Frontend
| Package | Version | Purpose |
|---|---|---|
| [Tailwind CSS](https://tailwindcss.com) | `^4.0` | Utility-first CSS framework |
| [@tailwindcss/forms](https://github.com/tailwindlabs/tailwindcss-forms) | `^0.5.11` | Form element base styles |
| [@tailwindcss/typography](https://github.com/tailwindlabs/tailwindcss-typography) | `^0.5.20` | Prose / long-form content styles |
| [Alpine.js](https://alpinejs.dev) | `^3.14.9` | Lightweight frontend reactivity |
| [@alpinejs/collapse](https://alpinejs.dev/plugins/collapse) | `^3.14.9` | Accordion / collapse transitions |
| [@alpinejs/focus](https://alpinejs.dev/plugins/focus) | `^3.14.9` | Focus trapping for modals |
| [intl-tel-input](https://intl-tel-input.com) | `^29.1.2` | International phone input with flag picker |
| [Vite](https://vitejs.dev) | `^6.0.11` | Asset bundler & dev server |
| [laravel-vite-plugin](https://github.com/laravel/vite-plugin) | `^1.2.0` | Laravel/Vite integration |
| [ApexCharts](https://apexcharts.com) | via Filament plugin | Dashboard analytics charts |

### Database & Infrastructure
- **MySQL** — Primary relational database
- **Laravel Queues** — Database-backed async job processing (email dispatch, log operations)
- **Laravel Cache** — Database-backed caching for settings and dashboard stats
- **Google reCAPTCHA v2** — Bot protection on all public forms

---

## Features

### Website (Public Pages)

| Page | Route | Description |
|---|---|---|
| Home | `/` | Hero, product overview, features, testimonials, CTAs |
| Pricing | `/pricing/` | CPA Partner & Business pricing plans with billing toggle |
| Why Us | `/why-us/` | Value proposition, stats, confidence pillars, trust features |
| Contact Us | `/contact-us/` | Two-column contact form with company info panel |
| Privacy Policy | `/privacy-policy/` | Full legal privacy policy content |
| Terms & Conditions | `/terms-and-conditions/` | Full legal terms content |
| Custom 404 | auto | Branded 404 error page matching the site design |

All pages share a common `layouts/app.blade.php` layout with global Header, Mobile Menu, Sign In Modal, Book Demo Modal, and Footer components.

### Authentication & Popups

- **Sign In Popup** — Full-page Alpine.js modal with multi-step onboarding form (name, email, company, phone, services, preferred time). Submits to `/sign-in/` via rate-limited POST. Sends admin email notification on success.
- **Book Demo Modal** — Alpine.js modal with a qualified lead form (name, email, company, phone, use case, preferred time). Submits to `/book-demo/` via rate-limited POST. Sends admin email notification on success.

Both modals include:
- Google reCAPTCHA v2 verification
- E.164 phone validation via `libphonenumber`
- International phone input with country flag picker (`intl-tel-input`)
- Client-side Alpine.js state management
- Server-side `throttle:5,1` rate limiting

### Admin Panel

The Filament v5 admin panel is accessible at `/lg-admin` (custom path for security).

| Module | Navigation Group | Description |
|---|---|---|
| Dashboard | — | KPI stat cards + 4 ApexCharts analytics widgets |
| Contact Leads | Leads | Full CRUD, filters by status/source/date, export |
| Sign In Requests | Leads | Multi-step sign-in submission management |
| Book Demo Requests | Leads | Demo request management with preferred time |
| Pages | CMS | Full CMS page management with SEO, media, slug, status |
| Website Settings | Administration | Grouped settings (General, SEO, Social, Analytics, Branding) |
| System Logs | Administration | Paginated log viewer with search, level filter, date filter, download, and clear actions (super admin only) |
| User Management | Administration | Filament user resource |

### CMS — Page Management

The `PageResource` provides a full content management system:

- **General Tab** — Title, slug (auto-generated from title), status (`draft` / `published` / `scheduled`), `published_at` scheduler
- **SEO Tab** — Meta title, meta description, canonical URL, robots meta (`index,follow`, `noindex,nofollow`, etc.), Open Graph image (Spatie Media Library), JSON-LD schema markup textarea
- **Media Tab** — Featured image upload (Spatie Media Library)
- **Status Logic** — `published` scope includes both `status = published` AND `status = scheduled` where `published_at <= now()`

### CMS — SEO System

A 3-tier hierarchical SEO fallback system powers all page meta tags:

```
Priority 1: Page-level overrides (Page model fields / custom overrides)
     ↓
Priority 2: Website Settings (global SEO defaults from admin)
     ↓
Priority 3: Framework defaults (hardcoded LedgerGenie fallbacks)
```

**`SeoService`** generates a `SeoData` object consumed by the `<x-seo-head>` Blade component, which renders:

- `<title>` with site name appended intelligently
- `<meta name="description">`
- `<meta name="robots">`
- `<link rel="canonical">`
- Full Open Graph tags (`og:title`, `og:description`, `og:image`, `og:type`, `og:url`, `og:site_name`)
- Twitter Card tags (`twitter:card`, `twitter:title`, `twitter:description`, `twitter:image`)
- JSON-LD structured data (`<script type="application/ld+json">`)
- Favicon, Apple Touch Icon links
- Charset, viewport meta tags

**Website Settings** (via `ManageWebsiteSettings`) include a dedicated SEO tab for managing global defaults for all these fields, stored in the `website_settings` table and cached for 1 hour.

### Analytics Dashboard

The Filament dashboard includes:

| Widget | Type | Description |
|---|---|---|
| `AnalyticsOverviewWidget` | Stats Overview (8 cards) | Total/today counts for Contact Leads, Sign In Requests, Book Demo Requests, Combined Leads, Total Visitors, Visitors Today, Published Pages, Draft Pages |
| `LeadsOverviewChart` | ApexCharts (Bar) | Monthly breakdown of Contact, Sign In, and Book Demo leads for the past 6 months |
| `DailyVisitorsChart` | ApexCharts (Area) | Daily unique page visits for the past 30 days |
| `LeadSourcesChart` | ApexCharts (Donut) | Lead distribution by source page |
| `MonthlyConversionsChart` | ApexCharts (Line) | Monthly conversion trend for the past 12 months |

Stats are cached for 5 minutes using Laravel Cache to minimize database load.

### Visitor Tracking

The `TrackVisitor` middleware runs **after** the HTTP response is sent (via `terminate()`) to avoid any impact on page load time. It:

- Tracks only successful GET requests (non-admin, non-asset routes)
- Deduplicates repeat visits from the same IP within a 15-minute cache window
- Records: `visited_page`, `ip_address`, `country` (from Cloudflare `CF-IPCountry` header), `user_agent`, `referrer`
- Silently swallows all exceptions to guarantee zero disruption to visitors

### Forms & Notifications

Three public forms with full validation pipelines:

| Form | Endpoint | Request Class | Email Notification |
|---|---|---|---|
| Contact Form | `POST /contact-us/` | `ContactFormRequest` | `ContactLeadNotification` |
| Sign In Request | `POST /sign-in/` | `StoreSignInRequest` | `SignInRequestNotification` |
| Book Demo | `POST /book-demo/` | `StoreBookDemoRequest` | `BookDemoRequestNotification` |

**Email Templates** — All three notifications use responsive, mobile-first HTML email templates (`resources/views/emails/`) with:
- Table-based layout compatible with major email clients (Gmail, Outlook, Apple Mail)
- Tested for 320px–480px mobile viewports
- Inline CSS for client compatibility
- Shared `emails/layout.blade.php` wrapper

**Validation** includes:
- Required field validation (name, email, company, phone, message)
- E.164 phone format validation via custom `ValidE164Phone` rule using `libphonenumber`
- Google reCAPTCHA v2 verification via custom `Recaptcha` rule and `RecaptchaService`
- `throttle:5,1` rate limiting on all form POST endpoints

### Security

- **Custom Admin URL** — Panel served at `/lg-admin` instead of the default `/admin`
- **Two-Factor Authentication** — Filament v5 built-in 2FA support
- **CSRF Protection** — Laravel's `VerifyCsrfToken` middleware applied globally
- **Rate Limiting** — All public form endpoints limited to 5 requests per minute per IP
- **Encrypted Cookies** — `EncryptCookies` middleware active on admin panel
- **reCAPTCHA v2** — Bot verification on Contact, Sign In, and Book Demo forms
- **Trailing Slash Enforcement** — Custom `EnsureTrailingSlash` middleware ensures consistent canonical URL structure
- **Session Encryption** — Database-backed sessions (configurable via `SESSION_DRIVER`)

### Sitemap & Robots

- **Dynamic XML Sitemap** at `/sitemap.xml` — Combines hardcoded static routes (home, pricing, why-us, contact-us, privacy-policy, terms-and-conditions) with all published CMS `Page` records, with per-URL `changefreq` and `priority` values.
- **Trailing Slash URL Generator** — Custom `TrailingSlashUrlGenerator` service ensures all generated URLs (sitemap, canonical, redirects) consistently include trailing slashes.

---

## Installation

### Requirements

- PHP **8.2+** with extensions: `mbstring`, `openssl`, `pdo_mysql`, `gd` or `imagick`, `intl`, `xml`, `curl`
- Composer **2.x**
- Node.js **18+** & npm
- MySQL **8.0+** (or MariaDB 10.6+)
- A configured SMTP mail account (Gmail, Mailgun, etc.)

### Step-by-Step Setup

**1. Clone the repository**
```bash
git clone https://github.com/your-org/ledgergenie-laravel.git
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

**5. Configure your `.env` file** *(see [Configuration](#configuration) section below)*

**6. Run database migrations**
```bash
php artisan migrate
```

**7. Create the storage symlink**
```bash
php artisan storage:link
```

**8. Build frontend assets**
```bash
npm run build
```

**9. Create the first admin user**
```bash
php artisan make:filament-user
```

**10. Start the development server**
```bash
composer dev
```

This runs four concurrent processes via `concurrently`:
- `php artisan serve` — Laravel dev server
- `php artisan queue:listen --tries=1` — Queue worker for async email dispatch
- `php artisan pail --timeout=0` — Real-time log tailing
- `npm run dev` — Vite HMR dev server

---

## Configuration

All required configuration is done via the `.env` file. Copy `.env.example` and fill in the values below.

### Application
```env
APP_NAME="LedgerGenie"
APP_ENV=local               # local | production | staging
APP_KEY=                    # Generated by: php artisan key:generate
APP_DEBUG=false             # Set false in production
APP_URL=https://yourdomain.com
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
MAIL_ADMIN_ADDRESS="admin@ledgergenie.ai"   # All form leads are sent here
```

> [!IMPORTANT]
> `MAIL_ADMIN_ADDRESS` is a custom variable used by all three form notification controllers. It must be set for email notifications to work.

### Google reCAPTCHA v2
```env
RECAPTCHA_SITE_KEY=your_recaptcha_site_key
RECAPTCHA_SECRET_KEY=your_recaptcha_secret_key
```

> [!NOTE]
> If `RECAPTCHA_SECRET_KEY` is left blank, reCAPTCHA verification is automatically bypassed — useful for local development. All forms still function normally.

### Queue & Cache
```env
QUEUE_CONNECTION=database    # Uses the jobs table — run: php artisan queue:listen
CACHE_STORE=database         # Uses the cache table
SESSION_DRIVER=database      # Uses the sessions table
```

> [!TIP]
> For production, consider switching `QUEUE_CONNECTION` to `redis` and `CACHE_STORE` to `redis` for significantly better throughput.

### Filesystem
```env
FILESYSTEM_DISK=local        # Spatie Media Library uploads stored locally
```

For production with S3, configure `AWS_*` environment variables and update `FILESYSTEM_DISK=s3`.

---

## Project Structure

```
ledgergenie-laravel/
├── app/
│   ├── Filament/
│   │   ├── Pages/
│   │   │   ├── LogViewer.php           # System log viewer (super admin only)
│   │   │   └── ManageWebsiteSettings.php  # Grouped settings form (General, SEO, Social, Branding)
│   │   ├── Resources/
│   │   │   ├── BookDemoRequestResource.php
│   │   │   ├── ContactLeadResource.php
│   │   │   ├── PageResource.php        # Full CMS with SEO & media tabs
│   │   │   ├── SignInRequestResource.php
│   │   │   └── UserResource.php
│   │   └── Widgets/
│   │       ├── AnalyticsOverviewWidget.php   # 8 KPI stat cards
│   │       ├── DailyVisitorsChart.php        # 30-day area chart
│   │       ├── LeadSourcesChart.php          # Donut chart by source
│   │       ├── LeadsOverviewChart.php        # 6-month stacked bar chart
│   │       └── MonthlyConversionsChart.php   # 12-month conversion line chart
│   ├── Helpers/
│   │   └── settings.php                # Global setting() helper function (cached, media-aware)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── BookDemoController.php
│   │   │   ├── ContactController.php
│   │   │   ├── PageController.php      # Dynamic CMS page resolver
│   │   │   ├── SignInController.php
│   │   │   └── SitemapController.php   # Dynamic XML sitemap
│   │   ├── Middleware/
│   │   │   ├── EnsureTrailingSlash.php           # Redirects to trailing-slash URLs
│   │   │   ├── SetPerformanceCacheHeaders.php     # HTTP Cache-Control headers
│   │   │   └── TrackVisitor.php                  # Post-response page visit logging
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
│   │   ├── Page.php                    # PublishableInterface, SeoableInterface, HasMedia
│   │   ├── PageVisit.php
│   │   ├── SignInRequest.php
│   │   ├── User.php
│   │   └── WebsiteSetting.php          # HasMedia for logo/favicon/og_image
│   ├── Modules/                        # Reserved for future feature modules
│   │   ├── Blog/
│   │   ├── CaseStudies/
│   │   ├── Common/                     # Shared contracts: PublishableInterface, CategorizableInterface, TaggableInterface
│   │   ├── KnowledgeBase/
│   │   └── Newsletter/
│   ├── Providers/
│   │   ├── AppServiceProvider.php      # TrailingSlashUrlGenerator binding
│   │   └── Filament/
│   │       └── AdminPanelProvider.php  # Filament panel config (path, colors, plugins, widgets)
│   ├── Rules/
│   │   ├── Recaptcha.php               # Custom reCAPTCHA v2 validation rule
│   │   └── ValidE164Phone.php          # E.164 phone validation via libphonenumber
│   ├── Services/
│   │   ├── DatePathGenerator.php       # Custom Spatie media path (by date)
│   │   ├── LogParserService.php        # Laravel log file parser for LogViewer
│   │   ├── MediaHelper.php             # Media URL resolution helper
│   │   ├── RecaptchaService.php        # Google reCAPTCHA v2 HTTP verification
│   │   ├── TrailingSlashUrlGenerator.php  # URL generator with trailing slash support
│   │   └── Seo/
│   │       ├── Contracts/
│   │       │   └── SeoableInterface.php
│   │       ├── Traits/
│   │       │   └── HasSeo.php
│   │       ├── SeoData.php             # Value object for all resolved SEO fields
│   │       └── SeoService.php          # 3-tier hierarchical SEO resolver
│   └── Traits/
│       └── HasStandardMediaConversions.php  # Shared Spatie media image conversion definitions
│
├── config/
│   ├── pricing.php                     # CPA Partner & Business plan data (prices, features, billing)
│   ├── media-library.php               # Spatie Media Library config (disk, conversions, paths)
│   └── services.php                    # reCAPTCHA keys (RECAPTCHA_SITE_KEY / RECAPTCHA_SECRET_KEY)
│
├── database/
│   ├── migrations/                     # 12 migrations covering all tables
│   └── seeders/
│
├── resources/
│   ├── css/
│   │   ├── app.css                     # Main Tailwind CSS entry point
│   │   └── filament/admin/theme.css    # Custom Filament admin theme
│   ├── js/
│   │   └── app.js                      # Alpine.js, intl-tel-input initialization
│   └── views/
│       ├── components/
│       │   ├── contact/                # hero, features, main-form-section
│       │   ├── emails/                 # Shared email layout component
│       │   ├── home/                   # 17 homepage section components
│       │   ├── layout/                 # header, footer, mobile-menu, sign-in-modal, book-demo-modal, navigation
│       │   ├── pricing/                # hero, cpa-section, business-section, billing-terms
│       │   ├── ui/                     # Reusable: badge, button, card, container, cta-banner, phone, pricing-card, section-heading
│       │   ├── why-us/                 # hero, stats-section, confidence-pillars, trust-features
│       │   ├── ledgergenie-brand.blade.php  # SVG brand logo component
│       │   └── seo-head.blade.php      # Renders full <head> SEO tags from SeoService
│       ├── emails/                     # Email notification templates
│       │   ├── layout.blade.php
│       │   ├── contact-lead.blade.php
│       │   ├── sign-in-request.blade.php
│       │   └── book-demo-request.blade.php
│       ├── errors/
│       │   └── 404.blade.php           # Branded custom 404 page
│       ├── layouts/
│       │   └── app.blade.php           # Master HTML layout with SEO head, fonts preload, modals
│       └── pages/
│           ├── home.blade.php
│           ├── contact.blade.php
│           ├── pricing.blade.php
│           ├── privacy.blade.php
│           ├── terms-and-conditions.blade.php
│           └── why-us.blade.php
│
├── routes/
│   └── web.php                         # All public routes + rate-limited form endpoints + CMS fallback
│
├── vite.config.js                      # Vite build config with manual chunks for alpine, intl-tel-input, vendor
├── package.json
└── composer.json
```

---

## Dashboard Overview

The Filament admin panel at `/lg-admin` is organized into three navigation groups.

### Default Dashboard
The default dashboard page renders two rows:

**Row 1 — KPI Stat Cards (`AnalyticsOverviewWidget`)**
Eight stat cards with live counts and trend indicators, all linking to their respective Filament resource pages:
- Total Contact Leads / Total Sign In Requests / Total Book Demo Requests / Total Leads (Combined)
- Total Visitors / Visitors Today / Published Pages / Draft Pages

**Row 2 — Analytics Charts**
- **Leads Overview** (stacked bar) — Monthly contact, sign-in, and book-demo lead counts for the past 6 months
- **Daily Visitors** (area chart) — Unique tracked page visits per day for the past 30 days
- **Lead Sources** (donut chart) — Breakdown of all leads by the source page they came from
- **Monthly Conversions** (line chart) — Total conversion trend for the past 12 months

### Leads Group
| Resource | Key Fields |
|---|---|
| Contact Leads | Name, email, company, phone, message, source page, IP, status, date |
| Sign In Requests | Name, email, company, phone, services, preferred time, status, date |
| Book Demo Requests | Name, email, company, phone, use case, preferred time, status, date |

All lead resources support: status filtering, date filtering, bulk actions, and per-record status management.

### CMS Group
| Resource | Key Features |
|---|---|
| Pages | Title, slug, status (draft/published/scheduled), published_at scheduler, SEO tab (meta title, description, canonical, robots, OG image, JSON-LD schema), featured image, auto-slug generation |

### Administration Group
| Page | Description |
|---|---|
| Website Settings | Tabbed settings form: General (site name, contact, address), SEO Defaults (title, description, OG image, Twitter image, JSON-LD), Social Links (Twitter, LinkedIn, Facebook, Instagram, YouTube), Analytics (Google Tag Manager ID, GA Measurement ID), Branding (logo, favicon, apple touch icon) |
| System Logs | Paginated log viewer with search, log level filter, date filter, download button, and clear button. Restricted to super admin users. |
| Users | Create/edit admin users with name, email, password management |

---

## Performance

The following optimizations are implemented:

### Asset Delivery
- **Vite code splitting** — `manualChunks` separates `alpinejs`, `intl-tel-input`, and third-party `vendor` into individual chunks for optimal browser caching
- **ESBuild minification** with `target: 'esnext'`, `console`/`debugger` drops, and no legal comments
- **CSS code splitting** enabled for per-page stylesheet loading

### Font Optimization
- Inter font is **self-hosted** (WOFF2 format) under `public/fonts/inter/` — eliminates external Google Fonts request
- Three font weights (`400`, `600`, `700`) are **preloaded** in `<link rel="preload">` tags for zero render-blocking

### Image Optimization
- Spatie Media Library with custom `HasStandardMediaConversions` trait applies standard image conversion definitions (WebP/AVIF support ready)
- Custom `DatePathGenerator` organizes media files by date for CDN-friendly paths
- Hero logo is **preloaded** (`fetchpriority="high"`) for LCP optimization

### HTTP Caching
`SetPerformanceCacheHeaders` middleware applies:
- Static assets (fonts, images, CSS, JS): `Cache-Control: public, max-age=31536000, immutable` (1 year)
- Public Blade pages: `Cache-Control: public, max-age=3600, s-maxage=86400, must-revalidate` (1h browser / 24h CDN)

### Database Efficiency
- Dashboard stats cached for **5 minutes** via `Cache::remember()`
- Settings cached for **1 hour** via the `setting()` helper
- Visitor tracking deduplication using **15-minute cache key** per IP+path pair
- Visitor tracking runs **post-response** (via `middleware terminate()`) — zero impact on TTFB

### Accessibility & Core Web Vitals
- **Skip to main content** link for keyboard/screen reader accessibility
- `scroll-smooth` HTML class for in-page anchor navigation
- `<main id="main-content">` landmark for ARIA compliance
- `@tailwindcss/typography` for properly styled long-form content (Privacy Policy, Terms)

---

## Development Guidelines

### Coding Standards
- PSR-4 autoloading and PSR-12 code style enforced via **Laravel Pint** (`vendor/bin/pint`)
- All controllers use **Form Request** classes for validation — never validate directly in controller methods
- Custom validation rules live in `app/Rules/` and implement `ValidationRule`

### SOLID Principles
- **Single Responsibility** — Each service class has one job: `SeoService` resolves SEO data, `RecaptchaService` verifies tokens, `LogParserService` parses log files, `MediaHelper` resolves media URLs
- **Open/Closed** — `SeoableInterface` allows any model to provide its own SEO data without modifying `SeoService`
- **Interface Segregation** — `PublishableInterface`, `SeoableInterface`, `CategorizableInterface`, `TaggableInterface` kept as minimal focused contracts
- **Dependency Inversion** — Controllers depend on Form Request interfaces; services are resolved via the service container

### DRY Architecture
- Shared `HasSeo` trait provides `getSeoTitle()`, `getSeoDescription()`, `getSeoCanonicalUrl()` on any model implementing `SeoableInterface`
- `HasStandardMediaConversions` trait centralizes Spatie image conversion registration across `Page` and `WebsiteSetting` models
- `setting()` global helper provides a unified, cached API for all website settings across all Blade views
- `<x-seo-head>` Blade component centralizes all `<head>` SEO meta rendering — no per-page duplication
- Reusable UI components in `resources/views/components/ui/` — `badge`, `button`, `card`, `container`, `cta-banner`, `phone`, `pricing-card`, `section-heading`

### Blade Components
Components are namespaced by feature area:
- `<x-layout.*>` — Global layout parts (header, footer, modals, navigation)
- `<x-ui.*>` — Generic reusable atoms (button, badge, card, etc.)
- `<x-home.*>` — Homepage section components
- `<x-pricing.*>` — Pricing page sections
- `<x-why-us.*>` — Why Us page sections
- `<x-contact.*>` — Contact page sections
- `<x-seo-head>` — SEO metadata head renderer

### Pricing Configuration
All pricing data (plan names, prices, features, billing terms, CTAs) is stored in `config/pricing.php` — allowing plan changes without touching any Blade templates.

---

## Future Scalability

The architecture is pre-structured for additional content modules. The `app/Modules/` directory contains the namespace scaffolding and common contracts ready for plug-in:

| Module | Status | Description |
|---|---|---|
| **Blog** | Scaffolded | Articles, categories, tags, authors |
| **Case Studies** | Scaffolded | Client success stories, industry categorization |
| **White Papers** | Planned | Gated downloadable content |
| **Landing Pages** | Planned | Campaign-specific CMS pages |
| **Newsletter** | Scaffolded | Subscriber management, mailing integrations |
| **Knowledge Base** | Scaffolded | Help docs, FAQ categories, search |

The polymorphic `PublishableInterface`, `CategorizableInterface`, and `TaggableInterface` contracts in `app/Modules/Common/Contracts/` allow all future models to plug into a shared category and tag system using Laravel's morph relationships — without altering existing tables.

---

## Contributing

1. Fork the repository and create your feature branch from `main`:
   ```bash
   git checkout -b feature/your-feature-name
   ```

2. Follow the coding standards — run Pint before pushing:
   ```bash
   ./vendor/bin/pint
   ```

3. Write or update tests if applicable:
   ```bash
   php artisan test
   ```

4. Commit with a clear, descriptive message:
   ```bash
   git commit -m "feat: add newsletter subscriber management module"
   ```

5. Open a pull request with a description of what changed and why.

---

## Deployment

> [!IMPORTANT]
> For full step-by-step instructions on deploying LedgerGenie to **cPanel hosting environments** (for both **Main Domain** and **Staging Subdomain**), including folder placement, `.env` setup, database setup, storage linking, permissions, cron jobs, queues, troubleshooting, and release checklists, see the dedicated [PRODUCTION_DEPLOYMENT.md](file:///c:/Users/dipak.kavathe/Documents/GitHub/ledgergenie-laravel/PRODUCTION_DEPLOYMENT.md) guide.

### Quick Production Commands

```bash
# 1. Set environment
APP_ENV=production
APP_DEBUG=false

# 2. Install production dependencies only
composer install --no-dev --optimize-autoloader

# 3. Build optimized frontend assets
npm ci && npm run build

# 4. Run migrations
php artisan migrate --force

# 5. Cache all framework configs
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 6. Link storage
php artisan storage:link

# 7. Start queue worker (use Supervisor in production)
php artisan queue:work --daemon --tries=3
```

### Queue Worker (Supervisor)

Email notifications are dispatched via the database queue. Configure Supervisor to keep the queue worker running:

```ini
[program:ledgergenie-queue]
command=php /path/to/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
directory=/path/to/ledgergenie-laravel
autostart=true
autorestart=true
user=www-data
numprocs=2
```

### Recommended Server Stack
- **Web Server**: Nginx with PHP-FPM (or Laravel Octane for high-traffic)
- **PHP**: 8.2+ with `opcache` enabled
- **Database**: MySQL 8.0+ with proper indexing
- **Cache/Queue**: Redis (recommended over database driver for production)
- **CDN**: Cloudflare (compatible — `CF-IPCountry` header used for visitor geo-tracking)
- **SSL**: Required — `APP_URL` must use `https://`

---

## License

This project is proprietary software. All rights reserved by LedgerGenie.

The underlying framework (Laravel) is open-sourced software licensed under the [MIT License](https://opensource.org/licenses/MIT).

---

<div align="center">

Built with ❤️ using [Laravel](https://laravel.com) · [Filament](https://filamentphp.com) · [Tailwind CSS](https://tailwindcss.com)

</div>

---

## Changelog — What Changed from the Previous README

### ➕ Added (New Sections)
- **Project Overview** — LedgerGenie-specific introduction, purpose, and technology context
- **Tech Stack** — Full tables for backend packages, frontend packages, and infrastructure with versions and links
- **Features** — Complete documentation of all implemented features across 7 categories (Website, Auth Popups, Admin Panel, CMS, Analytics, Forms, Security, SEO)
- **Installation** — Step-by-step with all 10 required commands
- **Configuration** — All required `.env` variables documented with context and production notes
- **Project Structure** — Full annotated directory tree covering every significant file
- **Dashboard Overview** — Detailed description of all widgets, resources, and admin pages
- **Performance** — Documents all implemented optimizations (asset splitting, font preloading, HTTP cache headers, post-response visitor tracking, stat caching)
- **Development Guidelines** — SOLID principles, DRY architecture, Blade component conventions, coding standards
- **Future Scalability** — Documents the modular architecture and scaffolded module directories
- **Contributing** — Standard GitHub contribution workflow
- **Deployment** — Production checklist, Supervisor config, recommended server stack
- **Changelog** — Summary of what changed in this README

### ✏️ Updated
- All badges updated from generic Laravel framework badges to LedgerGenie-specific technology badges

### 🗑️ Removed
- Entire generic Laravel boilerplate README content (About Laravel, Learning Laravel, Laravel Sponsors, Premium Partners list)
- Generic Laravel contribution and security vulnerability contact information
- Laravel framework license section (replaced with project-specific license note)
