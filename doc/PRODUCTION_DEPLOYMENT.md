# LedgerGenie — Production & Staging Deployment Guide (cPanel)

Comprehensive, step-by-step production deployment documentation for the **LedgerGenie Laravel Marketing & CMS Platform**. This guide details how to deploy, configure, secure, and maintain the application in a cPanel hosting environment for both **Main Domain** (`production`) and **Staging Subdomain** (`staging`).

---

## Table of Contents

1. [System Requirements & Architecture Overview](#1-system-requirements--architecture-overview)
2. [cPanel Deployment Architecture Options](#2-cpanel-deployment-architecture-options)
3. [Environment Configuration (`.env`)](#3-environment-configuration-env)
4. [Pre-Deployment Local Preparation](#4-pre-deployment-local-preparation)
5. [Step-by-Step Deployment Instructions](#5-step-by-step-deployment-instructions)
   - [Step 1: Database Setup in cPanel](#step-1-database-setup-in-cpanel)
   - [Step 2: File Upload & Directory Placement](#step-2-file-upload--directory-placement)
   - [Step 3: Environment Setup & Encryption Key](#step-3-environment-setup--encryption-key)
   - [Step 4: Database Migrations & Initial Seeding](#step-4-database-migrations--initial-seeding)
   - [Step 5: Storage Symlink Creation](#step-5-storage-symlink-creation)
   - [Step 6: File & Directory Permissions](#step-6-file--directory-permissions)
   - [Step 7: Framework Cache & Asset Optimization](#step-7-framework-cache--asset-optimization)
6. [Staging Environment Setup](#6-staging-environment-setup)
7. [Automating Background Tasks & Queues in cPanel](#7-automating-background-tasks--queues-in-cpanel)
   - [Laravel Scheduler (Cron Job)](#laravel-scheduler-cron-job)
   - [Queue Worker Management](#queue-worker-management)
8. [Post-Deployment Verification Protocol](#8-post-deployment-verification-protocol)
9. [Troubleshooting & Common Deployment Issues](#9-troubleshooting--common-deployment-issues)
10. [Production Deployment Checklist](#10-production-deployment-checklist)
11. [Future Updates, Maintenance & Backups](#11-future-updates-maintenance--backups)

---

## 1. System Requirements & Architecture Overview

Before deploying, ensure the target cPanel server meets the following software requirements:

### Server Requirements

| Component | Minimum Version | Recommended Version | Notes |
|---|---|---|---|
| **PHP** | `8.2.0` | `8.3.x` | Required for Laravel 12 & Filament v5 |
| **MySQL / MariaDB** | `8.0+` / `10.6+` | MySQL `8.0+` | InnoDB engine with `utf8mb4` support |
| **Web Server** | Apache `2.4+` / Nginx | Apache with `mod_rewrite` | Enabled `mod_deflate`, `mod_expires`, `mod_headers` |
| **SSL Certificate** | TLS 1.2+ | AutoSSL / Let's Encrypt | HTTPS mandatory for form security & canonical URLs |
| **Node.js** *(Local Build)* | `18.x` | `20.x+` | Assets are pre-compiled locally via Vite |
| **Composer** | `2.6+` | `2.7+` | Production dependencies installed via `--no-dev` |

### Required PHP Extensions

Ensure the following PHP extensions are enabled in cPanel (**PHP Select** or **MultiPHP Manager**):

- `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd` or `imagick` (required for Spatie Media Library image conversions), `intl` (required for phone number validation), `json`, `libxml`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `zip`.

### Core Application Characteristics

- **Framework**: Laravel 12.x
- **Admin Panel**: Filament v5 served at custom secure URL path: `/lg-admin`
- **Frontend Stack**: Vite, Tailwind CSS v4, Alpine.js, `intl-tel-input`
- **Media Management**: Spatie Media Library using dedicated `media` disk (`MEDIA_ROOT` / `MEDIA_URL`), resolved by `App\Support\Media\MediaStoragePaths` and `config/filesystems.php`. On staging/production, files live under `public_html` (or `public_html/stg/uploads`), not under `ledgergenie-*/public/uploads`. No `storage:link` dependency for public media.
- **Path Bootstrapping**: Dynamic base path resolver (`public/bootstrap-path.php`) for seamless Local, Staging, and Production deployment
- **SEO & Canonical URLs**: Trailing slash enforcement (`EnsureTrailingSlash` middleware) on all public routes
- **Asynchronous Mail**: Database queue (`QUEUE_CONNECTION=database`) for form notifications. Optional Dynamic SMTP in the admin panel replaces `.env` mail settings when enabled
- **Sign In / Free Trial**: Proxies the LedgerGenie public plans and signup API (`LEDGERGENIE_*`). Enterprise sales are stored locally and are not sent to that API
- **Book a Demo**: Calendly inline widget. Meeting URL and API token live in Website Settings, not `.env`
- **Database Caching & Sessions**: `CACHE_STORE=database` and `SESSION_DRIVER=database`

---

## 2. cPanel Deployment Architecture Options

By default, cPanel assigns `public_html` as the web root for the primary domain. Hosting a Laravel application directly inside `public_html` without separating sensitive core files creates security risks (exposing `.env`, `storage/logs`, and source code).

Choose one of the two recommended architecture options below:

### Architecture A: Secure Core Separation (RECOMMENDED)

Core application files are placed **above** `public_html` in a private directory, and only the contents of Laravel's `public/` folder are placed inside `public_html`.

```
/home/ledgergenie/
├── ledgergenie-production/       <-- Production Laravel app (NOT web-accessible; `.env`, `vendor`, `storage/`)
│   └── ...
│
├── ledgergenie-staging/          <-- Staging Laravel app (NOT web-accessible)
│   └── ...
│
├── repos/                        <-- cPanel git checkouts (optional; see DEPLOYMENT-GitHub-GUIDE.md)
│
└── public_html/                  <-- Production document root (`ledgergenie.ai`)
    ├── build/                    <-- Vite output assets
    ├── fonts/
    ├── uploads/                  <-- Production live media (`MEDIA_ROOT` on production)
    ├── .htaccess
    ├── bootstrap-path.php        <-- Boots ledgergenie-production or ledgergenie-staging from host
    ├── index.php
    └── stg/                      <-- Staging document root (`stg.ledgergenie.ai`)
        ├── build/
        ├── uploads/              <-- Staging live media (`MEDIA_ROOT` on staging)
        ├── .htaccess
        ├── bootstrap-path.php
        └── index.php
```

> [!IMPORTANT]
> **GitHub/cPanel deploy:** Use **[DEPLOYMENT-GitHub-GUIDE.md](DEPLOYMENT-GitHub-GUIDE.md)** (`deploy.sh`, `deploy-config.sh`, `UPLOADS_DIR`). The deploy copies app code into `ledgergenie-*` and assets into `public_html` / `public_html/stg`. It never rsyncs `public/uploads` from git into the Laravel app tree.

> [!TIP]
> This structure guarantees that sensitive configuration files (including `.env`) are physically located outside the web root and cannot be accessed via a web browser under any condition. With `bootstrap-path.php`, no hardcoded path modifications are required inside `index.php`.

### Architecture B: Custom Document Root (cPanel Addon / Subdomain or Domain Manager)

If your cPanel account permits changing the Document Root for the main domain or subdomain (available under **Domains** in modern cPanel installations):

1. Upload the entire Laravel codebase to `/home/ledgergenie/ledgergenie`.
2. Change the Document Root of the domain to `/home/ledgergenie/ledgergenie/public`.

---

## 3. Environment Configuration (`.env`)

Create a production `.env` file based on `.env.example`. Replace placeholders with actual production credentials.

### Production `.env` Template

```env
APP_NAME="LedgerGenie"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://ledgergenie.ai

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

# Database Configuration (cPanel MySQL)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cpaneluser_ledgergenie
DB_USERNAME=cpaneluser_lguser
DB_PASSWORD=SecureProductionPassword123!

# Session, Cache & Queue (database-backed for stability)
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_PATH=/
SESSION_DOMAIN=ledgergenie.ai

CACHE_STORE=database
QUEUE_CONNECTION=database
QUEUE_FAILED_DRIVER=database-uuids
QUEUE_MONITOR_MAX=100

FILESYSTEM_DISK=public

# Dedicated Spatie Media Library Disk Configuration
MEDIA_DISK=media
MEDIA_ROOT=/home/ledgergenie/public_html/uploads
MEDIA_URL=/uploads

# SMTP Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=mail.ledgergenie.ai
MAIL_PORT=465
MAIL_USERNAME=notifications@ledgergenie.ai
MAIL_PASSWORD=YourMailPasswordHere
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="notifications@ledgergenie.ai"
MAIL_FROM_NAME="LedgerGenie"

# CUSTOM REQUIREMENT: Fallback inbox when SMTP Settings has no recipient override
MAIL_ADMIN_ADDRESS="admin@ledgergenie.ai"

# Google reCAPTCHA v2 (Production Keys) — Contact, Enterprise sales, legacy Book Demo
RECAPTCHA_SITE_KEY=6Lxxxxxx_YOUR_PRODUCTION_SITE_KEY
RECAPTCHA_SECRET_KEY=6Lxxxxxx_YOUR_PRODUCTION_SECRET_KEY

# Dynamic robots.txt. Leave unset on production so crawlers are allowed.
# Set true to force Disallow: / (staging should also set robots meta to noindex).
ROBOTS_DISALLOW_ALL=

# LedgerGenie product API used by Sign In and Free Trial (not stored in Website Settings)
LEDGERGENIE_API_BASE_URL=https://us.ledgergenie.ai/api
LEDGERGENIE_APP_BASE_URL=https://us.ledgergenie.ai
LEDGERGENIE_SIGNUP_SUCCESS_URL=https://us.ledgergenie.ai/signup/complete?session_id={CHECKOUT_SESSION_ID}
LEDGERGENIE_SIGNUP_CANCEL_URL=https://us.ledgergenie.ai/signup/canceled
LEDGERGENIE_API_TIMEOUT=30
LEDGERGENIE_API_CONNECT_TIMEOUT=10
LEDGERGENIE_PLANS_CACHE_TTL=300

# Vite App Name
VITE_APP_NAME="${APP_NAME}"
```

Calendly meeting URL and API token are **not** environment variables. Set them in `/lg-admin` → **Website Settings** → **Book a Demo** after deploy. Outgoing SMTP can stay on the `MAIL_*` values above, or be replaced from **Administration → SMTP Settings** when Dynamic SMTP is enabled.

### Media path configuration (`.env` + application defaults)

Uploads use the `media` disk. `config/filesystems.php` calls `App\Support\Media\MediaStoragePaths`, which:

| `APP_ENV` | Default storage root when `MEDIA_ROOT` is unset |
| --- | --- |
| `local` / `testing` | `{project}/public/uploads` |
| `staging` | `/home/ledgergenie/public_html/stg/uploads` |
| `production` | `/home/ledgergenie/public_html/uploads` |

If `.env` still has the legacy relative value `MEDIA_ROOT=public/uploads` on staging or production, the app **remaps** it to the matching `public_html` uploads folder (same as setting an absolute path).

#### 1. Local development
```env
APP_ENV=local
MEDIA_DISK=media
MEDIA_ROOT=public/uploads
MEDIA_URL=/uploads
```

`MEDIA_ROOT` may also be absolute, for example `C:\xampp84\htdocs\ledgergenie-laravel\public\uploads`.

#### 2. Staging
```env
APP_ENV=staging
PUBLIC_PATH=/home/ledgergenie/public_html/stg
MEDIA_DISK=media
MEDIA_ROOT=/home/ledgergenie/public_html/stg/uploads
MEDIA_URL=/uploads
```

#### 3. Production
```env
APP_ENV=production
PUBLIC_PATH=/home/ledgergenie/public_html
MEDIA_DISK=media
MEDIA_ROOT=/home/ledgergenie/public_html/uploads
MEDIA_URL=/uploads
```

`PUBLIC_PATH` must match the Apache document root (same as `PUBLIC_DIR` in server `deploy-config.sh`). Git deploy copies compiled assets to `PUBLIC_PATH/build/`; without `PUBLIC_PATH`, Laravel still looks for `build/manifest.json` under `ledgergenie-*/public/` and front-end CSS can break after deploy.

**Deploy alignment:** In each server's `deploy-config.sh`, `UPLOADS_DIR` should match the same folder (default `${PUBLIC_DIR}/uploads`). After deploy, `deploy.sh` logs a warning if Laravel's cached `media` disk root differs from `UPLOADS_DIR`.

> [!IMPORTANT]
> `MAIL_ADMIN_ADDRESS` is the fallback inbox for lead notifications when **SMTP Settings** has no default recipient. Per-form overrides (Contact, Sign In, Book Demo) are stored in `notification_recipient_settings` and take priority. If both are empty, mail falls back to `MAIL_FROM_ADDRESS`.

> [!WARNING]
> Never set `APP_DEBUG=true` in production. Enabling debug mode exposes database passwords, API keys, and stack traces to visitors during errors.

---

## 4. Pre-Deployment Local Preparation

Compile frontend assets and prepare vendor dependencies on your local development machine or CI/CD runner before uploading.

### 1. Execute Fresh Asset Build
```bash
# Clean previous build artifacts
rm -rf public/build

# Install Node dependencies
npm ci

# Build optimized production assets
npm run build
```
*Verify that `public/build/manifest.json` and compiled assets in `public/build/assets/` are created successfully.*

### Generated page Blade and CSS

Creating a page in **CMS → Pages** writes two source files on the machine where the admin is saved:

- `resources/views/pages/{template}.blade.php`
- `resources/css/pages/{template}.css`

The template key is the slug from the moment the page was created. Later slug changes do not rename those files. Deleting the page does not delete them.

Home, Pricing, Why Us, Contact, Privacy, and Terms do not get these files. They stay on `resources/css/app.css`.

Before a new page is published on staging or production:

1. Commit both generated files. Do not gitignore `resources/views/pages` or `resources/css/pages`.
2. Run `npm run build` again so `public/build/manifest.json` contains `resources/css/pages/{template}.css`.
3. Deploy the Blade file, the CSS file, and `public/build`.
4. Clear compiled views if view cache is enabled.

`npm run dev` reads the CSS directory when it starts. Restart it after a new CSS file appears. `vite.config.js` does not need a new entry. A new page whose CSS file exists but is missing from the manifest will fail in the browser, and the CMS blocks publishing that page on production and staging until the build is deployed.

### 2. Install Production PHP Dependencies
```bash
# Install PHP packages without development tools
composer install --no-dev --optimize-autoloader
```

### 3. Create Deployment Archive
Compress the project into a `.zip` archive for upload.

**Exclude the following directories from the zip:**
- `node_modules/`
- `.git/`
- `.github/`
- `tests/`
- `.env` *(create on target server)*
- `storage/logs/*.log`

---

## 5. Step-by-Step Deployment Instructions

### Step 1: Database Setup in cPanel

1. Log into your cPanel account.
2. Navigate to **MySQL® Databases** (or **MySQL® Database Wizard**).
3. Create a new database (e.g., `cpaneluser_ledgergenie`).
4. Create a new database user (e.g., `cpaneluser_lguser`) with a strong, random password.
5. Add the user to the database and grant **ALL PRIVILEGES**.
6. Ensure the database collation is set to `utf8mb4_unicode_ci` or `utf8mb4_0900_ai_ci`.

---

### Step 2: File Upload & Directory Placement

#### 1. Upload & Extract Core Code
- Open cPanel **File Manager**.
- Navigate to your home directory (`/home/username/`).
- Upload the `ledgergenie-core.zip` archive.
- Extract the archive to `/home/username/ledgergenie-core/`.

#### 2. Move Public Assets to `public_html`
- Go inside `/home/username/ledgergenie-core/public/`.
- Select **ALL** files and folders (including hidden files like `.htaccess`).
- Move them into `/home/username/public_html/`.

#### 3. Base Path Resolver (`bootstrap-path.php`) & `index.php`

To eliminate manually editing `index.php` across different environments (Local, Staging, Production), `public/bootstrap-path.php` resolves the Laravel core directory dynamically based on the request host:

**`public/bootstrap-path.php`**:
```php
<?php

/*
|--------------------------------------------------------------------------
| Laravel Base Path Resolver
|--------------------------------------------------------------------------
|
| This file determines the Laravel application root based on the current
| environment. No changes are required to index.php.
|
*/

$host = $_SERVER['HTTP_HOST'] ?? '';

return match (true) {

    // Local Development
    str_contains($host, 'localhost'),
    str_contains($host, '127.0.0.1') =>
        dirname(__DIR__),

    // Staging
    $host === 'stg.ledgergenie.ai' =>
        '/home/ledgergenie/ledgergenie-staging',

    // Production
    $host === 'ledgergenie.ai' ||
    $host === 'www.ledgergenie.ai' =>
        '/home/ledgergenie/ledgergenie-production',

    // Fallback
    default =>
        dirname(__DIR__),
};
```

**`public/index.php`**:
```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$laravelPath = require __DIR__ . '/bootstrap-path.php';

if (file_exists($maintenance = $laravelPath . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $laravelPath . '/vendor/autoload.php';

$app = require_once $laravelPath . '/bootstrap/app.php';

$app->handleRequest(Request::capture());
```

---

### Step 3: Environment Setup & Encryption Key

1. Inside `/home/ledgergenie/ledgergenie-production/`, create a `.env` file.
2. Paste the production configuration from [Section 3](#3-environment-configuration-env).
3. Open cPanel **Terminal** (or connect via SSH) and generate a secure `APP_KEY`:
   ```bash
   cd /home/ledgergenie/ledgergenie-production
   php artisan key:generate
   ```

---

### Step 4: Database Migrations & Initial Seeding

> [!CAUTION]
> **Database safeguard:** Never run `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe`, `TRUNCATE`, or `DROP` on staging or production. Use additive `php artisan migrate --force` only. `db:seed` can overwrite existing rows — confirm the target database and take a backup before seeding. See README [Database Safeguard](../README.md#database-safeguard).

Run database migrations and seed the default admin user, settings, and CMS pages:

```bash
cd /home/ledgergenie/ledgergenie

# Run migrations in production mode (additive only — never migrate:fresh / db:wipe)
php artisan migrate --force

# Seed initial admin user, default settings, and static CMS pages
# Only on a new environment. Re-running resets admin@ledgergenie.ai to password "password"
# and refreshes seeded settings and the six marketing pages.
php artisan db:seed --force
```

Pending migrations on an existing site include SMTP (`smtp_settings`), notification recipients, email logs, the Calendly invitee column on `book_demo_requests`, page templates, and `maintenance_action_logs`. `php artisan migrate --force` applies whatever is still pending. Do not pass `--seed` on a live database.

> [!NOTE]
> Default super admin login created by seeder:
> - **Email**: `admin@ledgergenie.ai`
> - **Password**: `password` *(MUST be changed immediately upon first login at `/lg-admin`)*

---

### Step 5: Media Storage Setup & Storage Migration (`media:migrate-storage`)

Spatie Media Library and the admin Media Library write to the resolved `MEDIA_ROOT`:

- **Production:** `/home/ledgergenie/public_html/uploads`
- **Staging:** `/home/ledgergenie/public_html/stg/uploads`

Files are **not** stored under `ledgergenie-production/public/uploads` or `ledgergenie-staging/public/uploads` when paths are configured correctly.

**No symbolic links (`php artisan storage:link`) are required for public media.** The web server serves files directly from `public_html`.

#### One-time: media under the Laravel app `public/uploads` folder

If uploads were saved to `ledgergenie-staging/public/uploads` or `ledgergenie-production/public/uploads`, copy them into the matching website folder once, then set `MEDIA_ROOT` (or rely on `APP_ENV` + remapping) and run `php artisan config:cache`.

#### Migrating legacy `storage/app/public` media

```bash
cd /home/ledgergenie/ledgergenie-production   # or ledgergenie-staging

php artisan media:migrate-storage
php artisan media:index-library
```

This command copies files from `storage/app/public` into the active `MEDIA_ROOT` using `ModulePathGenerator` paths (`logos/`, `pages/`, `blogs/`, `content-blocks/`, `media-library/`, etc.) and updates the `media` table disk to `media`.

---

### Step 6: File & Directory Permissions

Incorrect file permissions will trigger `500 Internal Server Error` or prevent file uploads. Set permissions as follows:

```bash
# Directories set to 755
find /home/username/ledgergenie-core -type d -exec chmod 755 {} \;
find /home/username/public_html -type d -exec chmod 755 {} \;

# Files set to 644
find /home/username/ledgergenie-core -type f -exec chmod 644 {} \;
find /home/username/public_html -type f -exec chmod 644 {} \;

# Storage and Bootstrap Cache must be writable by web server (775 or 777 depending on hosting)
chmod -R 775 /home/username/ledgergenie-core/storage
chmod -R 775 /home/username/ledgergenie-core/bootstrap/cache
```

---

### Step 7: Framework Cache & Asset Optimization

Compile all framework configurations, routes, and Blade components into production cache files for maximum performance:

```bash
cd /home/username/ledgergenie-core

# Clear any stale development cache
php artisan optimize:clear

# Rebuild production caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Upgrade / optimize Filament v5 admin assets
php artisan filament:upgrade
php artisan filament:optimize
```

> **Admin vs deploy:** Step 7 rebuilds route, config, view, and event caches for production performance. Day-to-day admins can clear caches from **Administration → Cache Management** in `/lg-admin` without SSH. Deploy/cron `optimize:clear` and rebuild commands remain the path for full optimization — see [Laravel_Cron_Jobs.md](Laravel_Cron_Jobs.md).

---

## 6. Staging Environment Setup

Deploying a staging subdomain (e.g., `stg.ledgergenie.ai`) allows safe testing of code updates before releasing to production.

### Directory Layout for Staging

```
/home/ledgergenie/
├── ledgergenie-production/
├── ledgergenie-staging/
└── public_html/
    ├── uploads/                  <-- Production `MEDIA_ROOT`
    ├── build/
    ├── index.php
    ├── bootstrap-path.php
    └── stg/
        ├── uploads/              <-- Staging `MEDIA_ROOT`
        ├── build/
        ├── index.php
        └── bootstrap-path.php
```

### Staging Configuration Checklist

1. **Subdomain Creation**: In cPanel, navigate to **Domains** -> **Create A New Domain**. Set domain to `stg.ledgergenie.ai` and Document Root to `public_html` (or `public_html/stg`).
2. **Dedicated Staging Database**: Create a separate MySQL database (`cpaneluser_lg_staging`) and database user. Never share the production database with staging.
3. **Staging `.env` Configuration**:
   ```env
   APP_ENV=staging
   APP_DEBUG=false
   APP_URL=https://stg.ledgergenie.ai
   DB_DATABASE=cpaneluser_lg_staging

   SESSION_DRIVER=database
   SESSION_LIFETIME=120
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   QUEUE_FAILED_DRIVER=database-uuids
   QUEUE_MONITOR_MAX=100

   MEDIA_DISK=media
   MEDIA_ROOT=/home/ledgergenie/public_html/stg/uploads
   MEDIA_URL=/uploads
   ```
4. **Prevent Search Engine Indexing**:
   Ensure `robots_default_index` is set to `noindex` and `robots_default_follow` is set to `nofollow` in staging to prevent duplicate content penalties on Google.
5. **Automatic Path Bootstrapping**:
   `public/bootstrap-path.php` automatically recognizes requests with `$host === 'stg.ledgergenie.ai'` and boots the application from `/home/ledgergenie/ledgergenie-staging` without modifying `index.php`.

---

## 7. Automating Background Tasks & Queues in cPanel

LedgerGenie relies on background processes for two systems:
1. **Scheduled Tasks**: `routes/console.php` registers one task — `queue:monitor` every minute, using `QUEUE_MONITOR_MAX`. Scheduled CMS pages (`status = scheduled` and `published_at <= now()`) become public on the next request; there is no separate publish cron. Sitemap and robots are generated on request.
2. **Database Queue**: Asynchronous dispatch of lead notification emails for Contact Us, Sign In, Free Trial, Enterprise sales, and Book Demo. Calendly booking import runs inside the HTTP request and is not a scheduled job. When Dynamic SMTP is enabled, the queue worker applies those settings as each job starts.

### Laravel Scheduler (Cron Job)

Set up a system Cron Job in cPanel to invoke Laravel's schedule runner every minute.

1. Log into cPanel and click **Cron Jobs**.
2. Under **Common Settings**, select **Once Per Minute (`* * * * *`)**.
3. Set the command to:

**Production**
```bash
/usr/local/bin/php /home/ledgergenie/ledgergenie-production/artisan schedule:run >> /dev/null 2>&1
```

**Staging**
```bash
/usr/local/bin/php /home/ledgergenie/ledgergenie-staging/artisan schedule:run >> /dev/null 2>&1
```
*(Note: Replace `/usr/local/bin/php` with the explicit path to your cPanel PHP 8.2+ CLI binary if default PHP is different).*

---

### Queue Worker Management

Because standard cPanel shared hosting does not include Supervisor for daemon management, use one of the two cPanel queue execution strategies below:

#### Strategy 1: cPanel Cron Job Worker (Recommended for Shared Hosting)

Run a cron job every 5 minutes to process queued emails and exit cleanly. Use a separate command (or a second cron) for the staging core path.

**Production**
```bash
/usr/local/bin/php /home/ledgergenie/ledgergenie-production/artisan queue:work database --stop-when-empty --tries=3 --timeout=60 >> /dev/null 2>&1
```

**Staging**
```bash
/usr/local/bin/php /home/ledgergenie/ledgergenie-staging/artisan queue:work database --stop-when-empty --tries=3 --timeout=60 >> /dev/null 2>&1
```

- `--stop-when-empty`: Worker processes all active jobs in the queue and terminates immediately without consuming ongoing server memory.
- `--tries=3`: Retries failed jobs up to 3 times before placing them in `failed_jobs`.
- Failed jobs are stored with UUIDs (`QUEUE_FAILED_DRIVER=database-uuids`) in the `failed_jobs` table.
- `schedule:run` already invokes `queue:monitor database:default --max=${QUEUE_MONITOR_MAX}` every minute. Inspect backlog and failed jobs in **Administration → Queue monitor**, or use `php artisan queue:failed` on the server. Optional: set `QUEUE_MONITOR_ALERT_MAIL=true` and `QUEUE_MONITOR_ALERT_MAIL_TO` for throttled email when the busy threshold is exceeded.

#### Strategy 2: Persistent Daemon / Supervisor (For VPS / Dedicated Hosting)

If your cPanel instance runs on a VPS with SSH root access, configure Supervisor (`/etc/supervisor/conf.d/ledgergenie-worker.conf`):

**Production** (`/etc/supervisor/conf.d/ledgergenie-worker.conf`):
```ini
[program:ledgergenie-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /home/ledgergenie/ledgergenie-production/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=ledgergenie
numprocs=2
redirect_stderr=true
stdout_logfile=/home/ledgergenie/ledgergenie-production/storage/logs/worker.log
stopwaitsecs=3600
```

**Staging** (`/etc/supervisor/conf.d/ledgergenie-staging-worker.conf`):
```ini
[program:ledgergenie-staging-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /home/ledgergenie/ledgergenie-staging/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=ledgergenie
numprocs=1
redirect_stderr=true
stdout_logfile=/home/ledgergenie/ledgergenie-staging/storage/logs/worker.log
stopwaitsecs=3600
```

---

## 8. Post-Deployment Verification Protocol

Complete this verification protocol immediately following every production release:

### Public Website Checklist

- [ ] **HTTPS Redirect**: Access `http://ledgergenie.ai` and verify automatic 301 redirect to `https://ledgergenie.ai`.
- [ ] **Trailing Slash Enforcement**: Access `https://ledgergenie.ai/pricing` and verify automatic 301 redirect to `https://ledgergenie.ai/pricing/`.
- [ ] **Static Pages Load**: Verify Home (`/`), Pricing (`/pricing/`), Why Us (`/why-us/`), Contact Us (`/contact-us/`), Privacy (`/privacy-policy/`), and Terms (`/terms-and-conditions/`).
- [ ] **Custom 404 Page**: Access a non-existent URL (e.g. `/invalid-page/`) and confirm branded 404 template renders.
- [ ] **Compiled Assets**: Confirm CSS styling, Alpine.js interactions, and `intl-tel-input` country flag dropdowns function cleanly without console errors.
- [ ] **Dynamic Sitemap, Robots & LLMs**: Visit `https://ledgergenie.ai/sitemap.xml` (index), `https://ledgergenie.ai/page-sitemap.xml`, `https://ledgergenie.ai/post-sitemap.xml`, `https://ledgergenie.ai/custom-sitemap.xml`, `https://ledgergenie.ai/robots.txt`, and `https://ledgergenie.ai/llms.txt`. Confirm **Website Settings → Sitemap** options (enable, sub-sitemaps, cache TTL) unless **Sitemap → Advanced override** or `public/sitemap.xml` replaces generation. On production, robots should allow `/` unless Website Settings or `public/robots.txt` overrides generation. A non-empty `public/robots.txt` wins over the generator. `llms.txt` should return Markdown (`text/markdown`) with site summary and page links unless **Website Settings → Robots & Indexing** custom `llms_txt` or `public/llms.txt` overrides it.

### Admin Panel & CMS Checklist

- [ ] **Filament Login**: Visit `https://ledgergenie.ai/lg-admin` and verify login page displays with LedgerGenie logo and styling.
- [ ] **Dashboard Widgets**: Log in and verify that `AnalyticsOverviewWidget` stat cards, the four ApexCharts widgets, and the Recent Sign In Requests table load without error.
- [ ] **Settings Form**: Navigate to **Administration** -> **Website Settings**. Save a setting and verify image uploads (Logo, Favicon) update correctly.
- [ ] **Cache Management**: Open **Administration → Cache Management**. Confirm cache status tiles and clear actions appear for admin users (view/route/config actions require writable `storage/framework/views/` and/or `bootstrap/cache/`). Test one action and verify a row is created in `maintenance_action_logs`.
- [ ] **System Logs**: Navigate to **Administration** -> **System Logs** and ensure the log parser renders log entries.

### Forms & Async Mail Verification

- [ ] **Contact Us Form**: Submit a test message on `/contact-us/`. Confirm reCAPTCHA passes, success message displays, record appears in Filament under **CRM** → **Contact Leads**, and notification email arrives at the Contact recipient (or `MAIL_ADMIN_ADDRESS`).
- [ ] **Sign In Popup**: Open Sign In, submit, and confirm either a checkout redirect or a row in **Sign In Requests**. Confirm the admin email includes the API outcome.
- [ ] **Free Trial**: Open the free-trial modal from Pricing and confirm a `start_trial` submission.
- [ ] **Enterprise**: Open the Enterprise card and confirm a Sign In Request with plan `biz_enterprise` and no checkout redirect.
- [ ] **Book Demo Popup**: Open Book Demo, complete a Calendly booking, and verify a **Book Demo Requests** row whose source is Calendly. Confirm the meeting URL and API token are saved under **Website Settings → Book a Demo** first.
- [ ] **SMTP**: Under **Administration → SMTP Settings**, send a test message. If Dynamic SMTP is enabled, confirm queued lead mail uses that host.

---

## 9. Troubleshooting & Common Deployment Issues

### Issue 1: CSS broken after deploy / `Vite manifest not found at: .../public/build/manifest.json`

**Root Cause**: Either (a) `public/build/` was not committed or not copied to the website folder, or (b) on the split cPanel layout, deploy put `build/` under `public_html` but Laravel’s default `public_path()` still points at `ledgergenie-*/public/`, so `@vite()` cannot read `build/manifest.json`. Copying build into `ledgergenie-*/public` only masks (b); the durable fix is **`PUBLIC_PATH`**.

**Solution**:
1. On your computer: `npm run build`, commit `public/build/`, push, deploy.
2. Confirm on disk: `public_html/stg/build/manifest.json` (staging) or `public_html/build/manifest.json` (production).
3. In the app `.env`, set **`PUBLIC_PATH`** to that same website folder (must equal `PUBLIC_DIR` in `deploy-config.sh`):
   - Staging: `PUBLIC_PATH=/home/ledgergenie/public_html/stg`
   - Production: `PUBLIC_PATH=/home/ledgergenie/public_html`
4. From the app folder: `php artisan config:cache`
5. Verify: `php artisan tinker --execute="echo public_path('build/manifest.json');"` — path must be under `public_html`, not `ledgergenie-*/public`.
6. Check the deploy log for a **Vite manifest / PUBLIC_PATH** warning if step 3 was missed.

---

### Issue 2: Broken Images / Uploaded Media 404 Errors

**Root Cause**: Laravel is writing to `ledgergenie-*/public/uploads` while the site serves `/uploads` from `public_html`, `MEDIA_ROOT` / `APP_ENV` is wrong, cached config is stale, or permissions block reads.

**Solution**:
1. Set **`APP_ENV`** and **`MEDIA_ROOT`** (or use defaults via `MediaStoragePaths`):
   - **Local:** `MEDIA_ROOT=public/uploads`
   - **Staging:** `APP_ENV=staging`, `MEDIA_ROOT=/home/ledgergenie/public_html/stg/uploads`
   - **Production:** `APP_ENV=production`, `MEDIA_ROOT=/home/ledgergenie/public_html/uploads`
2. Run `php artisan config:cache` from the app folder (`ledgergenie-staging` or `ledgergenie-production`).
3. Confirm `deploy-config.sh` **`UPLOADS_DIR`** matches that folder (see **DEPLOYMENT-GitHub-GUIDE.md**). Check the deploy log for a media root mismatch warning.
4. Copy any files still in `{app}/public/uploads` into the website `uploads/` folder once.
5. `chmod 755` on the website `uploads/` directory (and subfolders as needed).
6. Legacy `storage/app/public`: `php artisan media:migrate-storage`

---

### Issue 3: `500 Internal Server Error`

**Root Cause**: Permission error, missing `.env` file, ungenerated `APP_KEY`, or PHP extension missing.

**Solution**:
1. Inspect the latest error log in `ledgergenie/storage/logs/laravel.log` or cPanel **Errors** log.
2. If log shows *Key divine/unspecified*: Run `php artisan key:generate`.
3. Verify permissions: `chmod -R 775 storage bootstrap/cache`.
4. Ensure PHP version is set to **8.2 or 8.3** in cPanel **MultiPHP Manager**.

---

### Issue 4: Filament Admin Dashboard Appears Unstyled

**Root Cause**: Filament theme CSS (`resources/css/filament/admin/theme.css`) or published vendor assets are missing from `public_html/build/`.

**Solution**:
```bash
cd /home/ledgergenie/ledgergenie-production
php artisan filament:upgrade
php artisan vendor:publish --tag=filament-assets --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:optimize
```

---

### Issue 5: Form Submissions Fail or Emails Are Not Sending

**Root Cause**: SMTP credentials incorrect, `MAIL_ADMIN_ADDRESS` missing from `.env`, or queue worker not running.

**Solution**:
1. Check `.env` and confirm `MAIL_ADMIN_ADDRESS` is defined.
2. Test queue processing manually:
   ```bash
   php artisan queue:work database --once
   ```
3. Inspect `failed_jobs` database table for detailed exception trace:
   ```bash
   php artisan queue:failed
   ```

---

### Issue 6: Cache Maintenance Fails or `maintenance_action_logs` Errors in System Logs

**Symptoms:** Log Viewer shows `SQLSTATE[42S02]: Base table or view not found: 1146 Table '...maintenance_action_logs' doesn't exist` when using **Cache Management** clear actions.

**Root Cause:** The `maintenance_action_logs` migration was not applied on that environment.

**Solution:**
1. SSH into the environment and run:
   ```bash
   cd /home/ledgergenie/ledgergenie-staging
   /usr/local/bin/ea-php84 artisan migrate --path=database/migrations/2026_09_16_000001_create_maintenance_action_logs_table.php --force
   ```
2. Confirm the table exists:
   ```bash
   /usr/local/bin/ea-php84 artisan migrate:status | grep maintenance_action_logs
   ```
3. Retry the admin action and verify a row appears in `maintenance_action_logs`.

> **Note:** Current application code clears cache/views successfully even when the audit table is missing. Older deployments may have shown a failure notification because audit logging ran in the same error handler as the clear operation.

---

### Issue 7: Trailing Slash Infinite Redirect Loop

**Root Cause**: Conflict between server `.htaccess` rules and Laravel `EnsureTrailingSlash` middleware.

**Solution**:
Ensure `/home/ledgergenie/public_html/.htaccess` uses the project's standard `.htaccess` configuration and excludes storage, uploads, media assets, static files, admin, and livewire routes:

```apache
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_METHOD} GET
RewriteCond %{REQUEST_URI} !(.*)/$
RewriteCond %{REQUEST_URI} !(.*)storage
RewriteCond %{REQUEST_URI} !(.*)uploads
RewriteCond %{REQUEST_URI} !(.*)media
RewriteCond %{REQUEST_URI} !(.*)build
RewriteCond %{REQUEST_URI} !(.*)assets
RewriteCond %{REQUEST_URI} !(.*)admin
RewriteCond %{REQUEST_URI} !(.*)lg-admin
RewriteCond %{REQUEST_URI} !(.*)livewire
RewriteCond %{REQUEST_URI} !^/sitemap\.xml$
RewriteCond %{REQUEST_URI} !^/page-sitemap\.xml$
RewriteCond %{REQUEST_URI} !^/post-sitemap\.xml$
RewriteCond %{REQUEST_URI} !^/custom-sitemap\.xml$
RewriteCond %{REQUEST_URI} !^/robots\.txt$
RewriteCond %{REQUEST_URI} !^/favicon\.ico$
RewriteCond %{REQUEST_URI} !^/up$
RewriteCond %{REQUEST_URI} !\.(.[a-zA-Z0-9]+)$
RewriteRule ^(.*)$ %{REQUEST_URI}/ [L,R=301]
```

---

## 10. Production Deployment Checklist

Use this checklist for every production release:

### Phase 1: Pre-Deployment (Local)

- [ ] All automated tests pass (`php artisan test`).
- [ ] Code formatted according to standard guidelines (`./vendor/bin/pint`).
- [ ] Fresh production asset bundle generated (`npm run build`).
- [ ] Production dependencies installed (`composer install --no-dev --optimize-autoloader`).
- [ ] Backup created of production database (`mysqldump`) and live media (`/home/ledgergenie/public_html/uploads/`, not `ledgergenie-production/public/uploads`).

### Phase 2: Deployment Execution (cPanel)

**GitHub deploy (recommended):** Follow **[DEPLOYMENT-GitHub-GUIDE.md](DEPLOYMENT-GitHub-GUIDE.md)** — cPanel **Deploy HEAD Commit** runs `deploy.sh`, which copies code to `ledgergenie-staging` / `ledgergenie-production`, assets to `public_html` (or `public_html/stg`), ensures `UPLOADS_DIR`, and rebuilds config cache.

**Manual checklist (if not using git deploy):**

- [ ] Enable maintenance mode (`php artisan down --secret="lg-deploy-2026"`) in the app folder.
- [ ] Update code under `/home/ledgergenie/ledgergenie-production/` or `ledgergenie-staging/`.
- [ ] Update `build/` under the matching `public_html` or `public_html/stg` folder.
- [ ] Execute database migrations (`php artisan migrate --force`) when a release needs schema changes.
- [ ] Execute `php artisan media:migrate-storage` only for legacy `storage/app/public` data.
- [ ] Verify permissions: `775` on `storage` and `bootstrap/cache`; `755` on website `uploads/` (`public_html/uploads` or `public_html/stg/uploads`).
- [ ] `php artisan config:cache` (and other caches per [Laravel_Cron_Jobs.md](Laravel_Cron_Jobs.md)).
- [ ] Disable maintenance mode (`php artisan up`).

### Phase 3: Post-Deployment Verification

- [ ] Verify homepage, pricing, why-us, contact pages load under HTTPS.
- [ ] Log into Filament admin panel (`/lg-admin`).
- [ ] Submit test Contact form and verify queue mail delivery.
- [ ] Confirm visitor tracking table records page views.
- [ ] Check `storage/logs/laravel.log` for any new errors or exceptions.

---

## 11. Future Updates, Maintenance & Backups

### Updating Code on Production

To deploy incremental code updates:

```bash
cd /home/username/ledgergenie-core

# 1. Put application into maintenance mode
php artisan down --secret="lg-maintenance-key"

# 2. Upload updated files / pull git changes
# git pull origin main

# 3. Run database migrations (includes maintenance_action_logs for admin cache audit)
php artisan migrate --force

# 4. Clear and rebuild framework caches
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:optimize

# 5. Bring application back online
php artisan up
```

### Automated Database Backup Strategy

Set up automated daily database backups via cPanel Cron Job to preserve data:

```bash
mysqldump -u cpaneluser_lguser -p'SecureProductionPassword123!' cpaneluser_ledgergenie | gzip > /home/username/backups/db_backup_$(date +\%Y\%m\%d_\%H\%M\%S).sql.gz
```

### Admin Cache Management

Admins (`admin`, `super_admin`) can clear caches from **Administration → Cache Management** without SSH:

| Action | Scope | Audit `action` value |
|---|---|---|
| Clear Sitemap Cache | Sitemap segment keys in cache store | `sitemap_cache` |
| Clear Application Cache | Application cache (`cache` table when `CACHE_STORE=database`) | `application_cache` |
| Clear View Cache | `storage/framework/views/` | `compiled_views` |
| Clear Route Cache | Cached routes file | `route_cache` |
| Clear Configuration Cache | Cached config file | `config_cache` |
| Clear All Application Cache | Config, route, view, then application cache | `clear_all_application_cache` |

Event cache and compiled bootstrap metadata are still cleared via deploy/cron (`event:clear`, `optimize:clear`, etc.) — see [Laravel_Cron_Jobs.md](Laravel_Cron_Jobs.md).

**Required migration:** Run `php artisan migrate --force` after deploying code that includes `2026_09_16_000001_create_maintenance_action_logs_table.php`. Without this table, clears still succeed, but audit rows are not stored (a warning is written to `laravel.log` instead).

Ensure `storage/` and `bootstrap/cache/` are `775` so view, route, config, and clear-all actions are available under the web server user.

Query recent maintenance actions:

```sql
SELECT action, user_email, environment, ip_address, created_at
FROM maintenance_action_logs
ORDER BY created_at DESC
LIMIT 20;
```

### Log Maintenance & Cleanup

To prevent `storage/logs/laravel.log` from growing excessively on cPanel:
- Use Filament **System Logs** page under **Administration** to inspect, download, or clear log files directly from the dashboard.
- Configure daily log rotation in `config/logging.php` (`LOG_CHANNEL=daily`, `LOG_DAILY_DAYS=14`).

---

<div align="center">

**LedgerGenie Deployment Documentation** · Built for Laravel 12 & Filament v5

</div>
