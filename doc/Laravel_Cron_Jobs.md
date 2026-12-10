# Laravel Server Commands & Cron Jobs

This document contains important Laravel commands for the LedgerGenie project, including server maintenance, cache management, queues, scheduling, and deployment.

> **Project paths (Laravel app, not `public_html`)**
>
> Staging: `/home/ledgergenie/ledgergenie-staging`  
> Production: `/home/ledgergenie/ledgergenie-production`  
>
> **Live media (`MEDIA_ROOT`):** `/home/ledgergenie/public_html/stg/uploads` (staging) or `/home/ledgergenie/public_html/uploads` (production). See [PRODUCTION_DEPLOYMENT.md](PRODUCTION_DEPLOYMENT.md) and [DEPLOYMENT-GitHub-GUIDE.md](DEPLOYMENT-GitHub-GUIDE.md).

Scheduled tasks in `routes/console.php`: `queue:monitor` (every minute), website-health scheduler heartbeat (every minute), `website-health:run` (every five minutes), and `website-health:prune` (daily). Sitemap, robots, and scheduled page visibility are resolved on each request. Calendly imports happen during `POST /book-demo/calendly/` and do not need their own cron.

The database queue delivers Contact, Sign In, Free Trial, Enterprise sales, Book Demo, and newsletter notification emails (via `SendOutboundMailJob`). A worker must be running or those messages stay in `jobs`. Dynamic SMTP, when enabled in the admin panel, is applied when each queued job starts.

**Administration → Queue monitor** (`/lg-admin`) shows backlog, failed jobs, retry/forget/flush/clear actions, and matches the scheduled `queue:monitor` health check. Optional `QUEUE_MONITOR_ALERT_MAIL=true` sends a throttled ops email when the busy threshold is exceeded.

**Administration → Website health** records read-only snapshots (site, database, storage, scheduler, queue, SSL, environment, recent errors). Manual checks run from the panel; history builds automatically when cron runs `schedule:run`.

---

## Server PHP Binary

This server uses:

```bash
/usr/local/bin/ea-php84
```

Before running any Artisan command, move into the Laravel project directory:

```bash
cd /home/ledgergenie/ledgergenie-staging
```

---

# Admin Panel vs CLI Cache Maintenance

LedgerGenie exposes cache maintenance in **Administration → Cache Management** (`admin.website_settings_maintenance`):

| Admin action | Artisan equivalent | Available in admin? |
|---|---|---|
| Clear Sitemap Cache | (cache forget for sitemap keys) | Yes (`admin`, `super_admin`) |
| Clear Application Cache | `cache:clear` | Yes (`admin`, `super_admin`) |
| Clear View Cache | `view:clear` | Yes (`admin`, `super_admin`; requires writable `storage/framework/views/` and `bootstrap/cache/`) |
| Clear Route Cache | `route:clear` | Yes (`admin`, `super_admin`; requires writable `bootstrap/cache/`) |
| Clear Configuration Cache | `config:clear` | Yes (`admin`, `super_admin`; requires writable `bootstrap/cache/`) |
| Clear All Application Cache | config + route + view + application (fixed order) | Yes when all path guards pass |

Each admin action:

- Requires its own confirmation dialog (clear-all is one confirmed sequence, not six separate audits)
- Clears its target first, then attempts to write an audit row to `maintenance_action_logs` (user, email, action, environment, IP)
- Shows a generic error message only if the **clear itself** fails; details go to `storage/logs/laravel.log`

### Audit table prerequisite

The `maintenance_action_logs` table must exist on each environment. It is created by:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan migrate --force
```

Or run only the maintenance migration:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan migrate --path=database/migrations/2026_09_16_000001_create_maintenance_action_logs_table.php --force
```

Check status:

```bash
php artisan migrate:status | grep maintenance_action_logs
```

If the table is missing, clears still work but audit rows are skipped and a warning is logged (`Maintenance audit log skipped: maintenance_action_logs table is missing`).

**CLI / deploy (broader than admin clear-all):**

| Task | Command | Typical operator |
|---|---|---|
| Clear events cache | `event:clear` | Deploy / ops |
| Clear all optimization caches | `optimize:clear` | Deploy / cron |
| Rebuild optimization caches | `optimize` / `config:cache` / `route:cache` / `view:cache` | Deploy / ops |

Admins can run individual `route:clear` and `config:clear` from **Cache Management**; deploy scripts and cron still use `optimize:clear` for events and compiled bootstrap metadata.

Do **not** use deprecated `clear-compiled` in admin workflows. Laravel 12 clears compiled services/packages metadata via `optimize:clear` when needed during deployment.

> **Important:** `optimize:clear` also runs `cache:clear`, so the staging cron job clears application cache in addition to config, routes, views, events, and compiled bootstrap files. That is broader than the admin **Clear Application Cache** action alone.

---

# 1. Clear All Laravel Caches

## Recommended command

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan optimize:clear
```

This clears Laravel's generated optimization caches.

---

# 2. Clear Application Cache

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan cache:clear
```

Clears rows in the dedicated `cache` database table only. Does not affect `sessions`, `jobs`, `failed_jobs`, `cache_locks`, or CMS content.

Admins can also run this from **Cache Management → Clear Application Cache** in `/lg-admin` (audited in `maintenance_action_logs`).

---

# 3. Clear Configuration Cache

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan config:clear
```

Admins can also run this from **Cache Management → Clear Configuration Cache** in `/lg-admin` when `bootstrap/cache/` is writable. After clearing on production, rebuild with `config:cache` during deploy.

---

# 4. Cache Configuration

Use this after confirming the `.env` configuration is correct:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan config:cache
```

---

# 5. Clear Route Cache

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan route:clear
```

Admins can also run this from **Cache Management → Clear Route Cache** in `/lg-admin` when `bootstrap/cache/` is writable. Rebuild with `route:cache` after deploy.

---

# 6. Cache Routes

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan route:cache
```

Only use this if all application routes are compatible with route caching.

---

# 7. Clear Compiled Views

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan view:clear
```

Useful after Blade template changes. Removes compiled files from `storage/framework/views/` only.

Admins can also run this from **Cache Management → Clear View Cache** in `/lg-admin` when the web user can write to the required directories (audited in `maintenance_action_logs`).

---

# 8. Cache Events

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan event:cache
```

Clear event cache:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan event:clear
```

---

# 9. Laravel Optimization

Generate Laravel optimization caches:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan optimize
```

Clear all optimization caches:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan optimize:clear
```

---

# 10. Run Laravel Scheduler

For scheduled tasks, Laravel recommends running:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan schedule:run
```

## Recommended Cron Job

Run every minute:

```cron
* * * * * cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan schedule:run >> /dev/null 2>&1
```

Laravel will internally determine which scheduled tasks need to run. Today that is `queue:monitor` once per minute.

---

# 11. Queue Worker

If the application uses database queues or other queue drivers:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan queue:work
```

For shared hosting/cPanel environments, a persistent queue worker may require special configuration or a process manager.

Restart queue workers after deployment:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan queue:restart
```

---

# 12. Check Failed Queue Jobs

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan queue:failed
```

> Do not delete failed jobs automatically without reviewing the cause.

---

# 13. Run Database Migrations

Check migration status:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan migrate:status
```

Run pending migrations:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan migrate --force
```

> **Important:** Always back up the database and review migrations before running them on production.

---

# 14. Check Laravel Environment

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan about
```

This provides useful information about the Laravel application and server environment.

---

# 15. Check Application Routes

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan route:list
```

Useful for debugging route-related issues.

---

# 16. Check Laravel Logs

Laravel logs are usually located at:

```bash
storage/logs/laravel.log
```

View recent log entries:

```bash
tail -n 100 /home/ledgergenie/ledgergenie-staging/storage/logs/laravel.log
```

Monitor the log in real time:

```bash
tail -f /home/ledgergenie/ledgergenie-staging/storage/logs/laravel.log
```

---

# 17. Recommended Deployment Commands

After deploying code changes:

```bash
cd /home/ledgergenie/ledgergenie-staging
/usr/local/bin/ea-php84 artisan optimize:clear
/usr/local/bin/ea-php84 artisan migrate --force
/usr/local/bin/ea-php84 artisan optimize
/usr/local/bin/ea-php84 artisan queue:restart
```

Run these commands only after reviewing the deployment changes.

---

# 18. Existing Cache Clear Cron Job

The following command clears Laravel optimization caches and stores output/errors in a log file:

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan optimize:clear > /home/ledgergenie/laravel-cache-clear.log 2>&1
```

### Command Breakdown

- Moves to the Laravel project root.
- Runs `optimize:clear` using PHP 8.4.
- Clears generated Laravel caches.
- Saves output and errors to:

```text
/home/ledgergenie/laravel-cache-clear.log
```

---

# Important Safety Rules

- Always confirm the correct environment before running server commands.
- Take a database backup before production migrations.
- Do **not** use destructive commands such as `migrate:fresh`, `db:wipe`, or database reset commands on staging/production unless explicitly approved.
- Do not run PHPUnit or automated tests against a production database.
- Use a separate testing database for automated tests.
- Review `.env` values before running `config:cache`.
- After frontend/Vite changes, ensure production assets are rebuilt before deployment.
- Check Laravel logs after deployments if unexpected issues occur.
- Update the project path when using these commands for production.
