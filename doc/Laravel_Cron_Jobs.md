# Laravel Server Commands & Cron Jobs

This document contains important Laravel commands for the LedgerGenie project, including server maintenance, cache management, queues, scheduling, and deployment.

> **Project paths**
>
> Staging: `/home/ledgergenie/ledgergenie-staging`  
> Production: Update the commands with the correct production project path.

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

---

# 3. Clear Configuration Cache

```bash
cd /home/ledgergenie/ledgergenie-staging && /usr/local/bin/ea-php84 artisan config:clear
```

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

Useful after Blade template changes.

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

Laravel will internally determine which scheduled tasks need to run.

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
