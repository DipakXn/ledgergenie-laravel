# LedgerGenie deployment guide (Staging and Production)

This file is only a guide. It does not change the website by itself.

When you are ready, create the files below by hand. Copy each code block exactly. Do not create them from this chat automatically.

The two deploy files that live in git (`.cpanel.yml` and `deploy.sh`) are the same on the `staging` branch and the `main` branch. Paths that differ between Staging and Production live in a settings file that stays on the server and is never committed.

---

## What this guide is based on

Checked in the local project before writing this guide:

| Item | What is true today |
| --- | --- |
| Laravel | **12** (`laravel/framework` v12.64.0). PHP **8.2 or newer** is required. |
| `.gitignore` | See the list in [section 2d](#2d-gitignore-additions). It ignores `vendor` and `node_modules`. It does **not** ignore `.env`. It does **not** ignore `public/build`. |
| `.env` | **Tracked by git right now.** The live server copy must never be replaced by the git copy. Section 2d explains how to stop tracking it without deleting your local file. |
| `public/index.php` | **Custom, and committed.** It loads `bootstrap-path.php`, then starts Laravel from the folder that file returns. |
| `public/.htaccess` | **Custom, and committed.** It has the bot rules, the IP allow-list, trailing-slash redirects, caching, and the rewrite to `index.php`. |
| `public/bootstrap-path.php` | **Custom, and committed.** It picks the app folder from the website address: localhost, `stg.ledgergenie.ai`, or `ledgergenie.ai` / `www.ledgergenie.ai`. |
| `public/htaccess-staging` | A second Apache file in the repo. The deploy script does not rename it and does not copy it over the live `.htaccess`. |
| `public/build/` | **Committed (9 files, including `manifest.json`). Not ignored.** Keep it that way. The server will not run `npm`. You build on your computer and commit `public/build`. |
| `public/uploads/` | **Committed for local dev only.** On staging/production, live uploads live under the website folder (below), not under `ledgergenie-*/public/uploads`. The deploy script never copies git `public/uploads` into the app tree. |

Server folders this guide uses:

| Job | Staging | Production |
| --- | --- | --- |
| Laravel app (code, `.env`, `vendor`) | `/home/ledgergenie/ledgergenie-staging/` | `/home/ledgergenie/ledgergenie-production/` |
| Website folder (what visitors hit) | `/home/ledgergenie/public_html/stg/` | `/home/ledgergenie/public_html/` |
| **Live media uploads** (Spatie `media` disk, `MEDIA_ROOT`) | `/home/ledgergenie/public_html/stg/uploads/` | `/home/ledgergenie/public_html/uploads/` |
| **`PUBLIC_PATH`** in app `.env` (must match website folder) | `/home/ledgergenie/public_html/stg` | `/home/ledgergenie/public_html` |
| cPanel git checkout | `/home/ledgergenie/repos/laravel-staging/` | `/home/ledgergenie/repos/laravel-production/` |
| Git branch | `staging` | `main` |
| Server-only settings | `/home/ledgergenie/deploy-configs/staging/deploy-config.sh` | `/home/ledgergenie/deploy-configs/production/deploy-config.sh` |

Both cPanel repositories should point at the **same GitHub project**, each locked to its own branch.

---

## 1. Overview

You write code on your computer. GitHub stores it. cPanel copies it onto the server. A small script then updates the website **without** touching the private settings, the Apache rules, or uploaded pictures.

One GitHub project. Two branches:

- `staging` updates the test site (`stg.ledgergenie.ai`).
- `main` updates the live site (`ledgergenie.ai`).

What happens when you click **Deploy HEAD Commit** in cPanel:

1. cPanel downloads the latest commit into that environment’s repo folder (`/home/ledgergenie/repos/...`).
2. cPanel reads `.cpanel.yml` from that commit and runs `deploy.sh`.
3. `deploy.sh` looks at which repo folder it is sitting in, then reads the matching `deploy-config.sh` from `/home/ledgergenie/deploy-configs/`. That settings file is not in git.
4. The script activates Laravel maintenance mode with `php artisan down --retry=15`. Visitors receive a 503 "Service Unavailable" page during the deploy, preventing them from seeing errors while files are being replaced.
5. It saves a backup of the current code.
6. It copies application code into the app folder, and compiled CSS/JS into the website folder.
7. It runs Composer so PHP libraries in `vendor` stay in step with `composer.lock`. It does not delete `vendor` first.
8. It clears Laravel’s cache and rebuilds it.
9. It runs `php artisan up` from an EXIT trap to bring the site back online after success or a normal deploy failure. A hard kill or a failure of `artisan up` itself can still require manual recovery.
10. It does **not** change the database. You run migrations yourself, only when a release needs them. See [section 4](#4-database-migrations).

If the script fails halfway and its EXIT trap runs, it puts the previous code back and runs `artisan up`. See [section 3.5](#35-maintenance-mode-during-deploy) for cases that need manual recovery.

You build CSS and JavaScript on your computer (`npm run build`) and commit the `public/build` folder. The shared server does not need Node.js.

```text
Your PC  -->  GitHub (staging or main)  -->  cPanel "Update from Remote"
        -->  cPanel "Deploy HEAD Commit"  -->  deploy.sh  -->  app folder + website folder
```

---

## 2. Files to create

Create these yourself. Commit the ones marked **commit**. Never commit the real server settings file.

| File | Where it lives | Commit it? |
| --- | --- | --- |
| `.cpanel.yml` | Project root, both branches | Yes |
| `deploy.sh` | Project root, both branches | Yes |
| `deploy-config.sh.example` | Project root, both branches | Yes |
| `deploy-config.sh` | On the server only, outside the git repos | **No** |
| `.gitignore` lines | Existing `.gitignore` | Yes |
| `routes/deploy-migrations.php` | Only if you choose the web migration page | Optional |
| Four lines in `routes/web.php` | Only with that migration page | Optional |

Save `deploy.sh` with **Unix line endings** (LF, not Windows CRLF). The `.cpanel.yml` tasks also strip stray Windows line endings before the script runs, so a Windows save is less likely to break the server.

---

### 2a. `.cpanel.yml`

**Where:** the root of the project, next to `artisan`. Same file on `staging` and on `main`.

**What it does:** cPanel reads this file when you click Deploy. It does not contain Staging or Production paths. It only starts `deploy.sh`. The script then decides which site it is updating.

**Full file:**

```yaml
---
deployment:
  tasks:
    - /bin/sed -i 's/\r$//' $PWD/deploy.sh
    - /bin/bash $PWD/deploy.sh
```

`$PWD` is the repo folder cPanel is deploying. That is why this file can be identical on both branches.

---

### 2b. `deploy.sh`

**Where:** the root of the project, next to `artisan`. Same file on `staging` and on `main`.

**What it does:** This is the deploy. It copies code, refreshes PHP libraries, and refreshes caches. It never copies `.env`, `vendor`, uploads, logs, `index.php`, `.htaccess`, or `bootstrap-path.php`.

It resolves `UPLOADS_DIR` from `deploy-config.sh` (default `${PUBLIC_DIR}/uploads`), creates that folder if needed, and after `config:cache` warns when Laravel’s `media` disk root does not match `UPLOADS_DIR` or when `public_html/.../build/manifest.json` exists but `PUBLIC_PATH` is not set (Vite still looks under `ledgergenie-*/public/`). Application code uses `App\Support\Media\MediaStoragePaths` so staging/production write under `public_html` even when `.env` still has `MEDIA_ROOT=public/uploads`. `AppServiceProvider` applies `PUBLIC_PATH` from `.env` so `public_path()` matches the website folder.

Before it changes anything, it checks that the app folder, the website folder, `.env`, and the three public files already exist. If something is missing, it stops and leaves the site as it is.

The canonical script is **`deploy.sh` in the project root**. Commit and merge that file on both branches. The long bash block below is a **reference snapshot** and may lag behind the repo; if they differ, use **`deploy.sh` in git** (it includes `UPLOADS_DIR`, website `uploads/` setup, legacy `{APP_DIR}/public/uploads` warnings, and a post–`config:cache` media root check).

**Reference snapshot (may be outdated — prefer repo `deploy.sh`):**

```bash
#!/bin/bash
#
# LedgerGenie deploy script.
# This file is the same on the staging branch and the main branch.
# Site-specific folders live in deploy-config.sh on the server, not in git.
#
set -euo pipefail

BACKUP_READY=0
WE_HOLD_LOCK=0
APP_DIR=""
PUBLIC_DIR=""
PHP_BIN=""
COMPOSER_BIN=""
BACKUP_DIR=""
RSYNC="/usr/bin/rsync"

export HOME="/home/ledgergenie"
export COMPOSER_HOME="/home/ledgergenie/.composer"
export COMPOSER_MEMORY_LIMIT="-1"

LOCK_FILE="/home/ledgergenie/deploy-logs/deploy.lock"
LOG_FILE="/home/ledgergenie/deploy-logs/deploy-starting.log"

log() {
  printf '%s\n' "$1"
  printf '%s\n' "$1" >> "$LOG_FILE"
}

run_composer() {
  if [[ "$COMPOSER_BIN" == *.phar ]]; then
    "$PHP_BIN" "$COMPOSER_BIN" install --no-dev --prefer-dist --optimize-autoloader --no-interaction
  else
    "$COMPOSER_BIN" install --no-dev --prefer-dist --optimize-autoloader --no-interaction
  fi
}

restore_backup() {
  log "Putting the previous code back from $BACKUP_DIR"

  local dir
  for dir in app bootstrap config database resources routes; do
    mkdir -p "$APP_DIR/$dir"
    "$RSYNC" -a --delete "$BACKUP_DIR/$dir/" "$APP_DIR/$dir/" || return 1
  done

  local file
  for file in artisan composer.json composer.lock; do
    if [[ -f "$BACKUP_DIR/$file" ]]; then
      /bin/cp -f "$BACKUP_DIR/$file" "$APP_DIR/$file" || return 1
    fi
  done

  if [[ -d "$BACKUP_DIR/public-build" ]]; then
    mkdir -p "$PUBLIC_DIR/build"
    "$RSYNC" -a --delete "$BACKUP_DIR/public-build/" "$PUBLIC_DIR/build/" || return 1
  fi

  if [[ -d "$BACKUP_DIR/public-css" ]]; then
    mkdir -p "$PUBLIC_DIR/css"
    "$RSYNC" -a "$BACKUP_DIR/public-css/" "$PUBLIC_DIR/css/" || return 1
  fi

  if [[ -d "$BACKUP_DIR/public-js" ]]; then
    mkdir -p "$PUBLIC_DIR/js"
    "$RSYNC" -a "$BACKUP_DIR/public-js/" "$PUBLIC_DIR/js/" || return 1
  fi

  if [[ -d "$BACKUP_DIR/public-fonts" ]]; then
    mkdir -p "$PUBLIC_DIR/fonts"
    "$RSYNC" -a "$BACKUP_DIR/public-fonts/" "$PUBLIC_DIR/fonts/" || return 1
  fi

  log "Installing the previous PHP libraries again."
  ( cd "$APP_DIR" && run_composer ) || return 1
  log "Previous code is back."
}

finish() {
  local status=$?
  trap - EXIT
  set +e

  if [[ "$status" -ne 0 && "$BACKUP_READY" -eq 1 ]]; then
    log "Deploy failed. Restoring the previous release."
    restore_backup || log "Automatic restore failed. Follow the Rollback section in DEPLOYMENT-GitHub-GUIDE.md."
  fi

  if [[ -n "$APP_DIR" && -n "$PHP_BIN" && -f "$APP_DIR/artisan" ]]; then
    ( cd "$APP_DIR" && "$PHP_BIN" artisan up ) || true
  fi

  if [[ "$WE_HOLD_LOCK" -eq 1 ]]; then
    rm -f "$LOCK_FILE"
  fi

  if [[ "$status" -ne 0 ]]; then
    log "Deploy failed. The website has been turned back on. Log: $LOG_FILE"
  else
    log "Deploy finished. Database was not changed. Log: $LOG_FILE"
  fi

  exit "$status"
}

trap finish EXIT

mkdir -p /home/ledgergenie/deploy-logs /home/ledgergenie/deploy-backups "$COMPOSER_HOME"

REPO_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

case "$REPO_DIR" in
  */laravel-staging)
    CONFIG_FILE="/home/ledgergenie/deploy-configs/staging/deploy-config.sh"
    SITE_NAME="staging"
    ;;
  */laravel-production)
    CONFIG_FILE="/home/ledgergenie/deploy-configs/production/deploy-config.sh"
    SITE_NAME="production"
    ;;
  *)
    echo "This script must run from the staging or production cPanel repo."
    echo "It was started in: $REPO_DIR"
    exit 1
    ;;
esac

LOG_FILE="/home/ledgergenie/deploy-logs/${SITE_NAME}-$(date +%Y%m%d-%H%M%S).log"
touch "$LOG_FILE"

log "Deploy started."
log "Repo: $REPO_DIR"

if [[ ! -f "$CONFIG_FILE" ]]; then
  log "Missing settings file: $CONFIG_FILE"
  log "Create it from deploy-config.sh.example. Do not commit the real file."
  exit 1
fi

# The settings file is written on the server. Strip a Windows line ending if one slipped in.
/bin/sed -i 's/\r$//' "$CONFIG_FILE"
# shellcheck disable=SC1090
source "$CONFIG_FILE"

if [[ -z "${APP_DIR:-}" || -z "${PUBLIC_DIR:-}" || -z "${PHP_BIN:-}" || -z "${COMPOSER_BIN:-}" ]]; then
  log "deploy-config.sh must set APP_DIR, PUBLIC_DIR, PHP_BIN, and COMPOSER_BIN."
  exit 1
fi

log "App folder: $APP_DIR"
log "Website folder: $PUBLIC_DIR"

case "$APP_DIR" in
  /home/ledgergenie/ledgergenie-staging|/home/ledgergenie/ledgergenie-production) ;;
  *)
    log "APP_DIR is not an allowed folder: $APP_DIR"
    exit 1
    ;;
esac

case "$PUBLIC_DIR" in
  /home/ledgergenie/public_html|/home/ledgergenie/public_html/stg) ;;
  *)
    log "PUBLIC_DIR is not an allowed folder: $PUBLIC_DIR"
    exit 1
    ;;
esac

if [[ "$APP_DIR" == "$PUBLIC_DIR" || "$APP_DIR" == "$REPO_DIR" || "$PUBLIC_DIR" == "$REPO_DIR" ]]; then
  log "The app folder, website folder, and git folder must be three different folders."
  exit 1
fi

if [[ ! -x "$RSYNC" ]]; then
  RSYNC="$(command -v rsync || true)"
fi

if [[ -z "$RSYNC" || ! -x "$RSYNC" ]]; then
  log "rsync was not found. Ask the host to enable it, then deploy again."
  exit 1
fi

if [[ ! -x "$PHP_BIN" ]]; then
  log "PHP was not found at: $PHP_BIN"
  exit 1
fi

if [[ ! -f "$COMPOSER_BIN" ]]; then
  log "Composer was not found at: $COMPOSER_BIN"
  exit 1
fi

if [[ ! -d "$APP_DIR" ]]; then
  log "App folder does not exist yet: $APP_DIR"
  log "Create it in File Manager and put .env in it before the first deploy."
  exit 1
fi

if [[ ! -d "$PUBLIC_DIR" ]]; then
  log "Website folder does not exist yet: $PUBLIC_DIR"
  exit 1
fi

if [[ ! -f "$REPO_DIR/public/build/manifest.json" ]]; then
  log "public/build is missing from this commit."
  log "On your computer run: npm run build"
  log "Then commit the public/build folder, push, update cPanel from GitHub, and deploy again."
  exit 1
fi

missing=0
for required in \
  "$APP_DIR/.env" \
  "$PUBLIC_DIR/index.php" \
  "$PUBLIC_DIR/bootstrap-path.php" \
  "$PUBLIC_DIR/.htaccess"
do
  if [[ ! -f "$required" ]]; then
    log "Required file is missing: $required"
    missing=1
  fi
done

if [[ "$missing" -eq 1 ]]; then
  log "Create the missing files once by hand. This script will not invent them."
  exit 1
fi

if [[ -f "$LOCK_FILE" ]]; then
  now=$(date +%s)
  then=$(stat -c %Y "$LOCK_FILE")
  age=$(( now - then ))
  if [[ "$age" -lt 1800 ]]; then
    log "A deploy is already running, or one started in the last 30 minutes."
    log "If that is a mistake, delete this file in File Manager and try again:"
    log "$LOCK_FILE"
    exit 1
  fi
fi

printf '%s\n' "$$" > "$LOCK_FILE"
WE_HOLD_LOCK=1

PATH="$(dirname "$PHP_BIN"):$PATH"
export PATH

log "Saving a backup of the current code."
STAMP="$(date +%Y%m%d-%H%M%S)"
BACKUP_DIR="/home/ledgergenie/deploy-backups/${SITE_NAME}-${STAMP}"
mkdir -p "$BACKUP_DIR"

for dir in app bootstrap config database resources routes; do
  if [[ -d "$APP_DIR/$dir" ]]; then
    mkdir -p "$BACKUP_DIR/$dir"
    "$RSYNC" -a "$APP_DIR/$dir/" "$BACKUP_DIR/$dir/"
  else
    mkdir -p "$BACKUP_DIR/$dir"
  fi
done

for file in artisan composer.json composer.lock; do
  if [[ -f "$APP_DIR/$file" ]]; then
    /bin/cp -f "$APP_DIR/$file" "$BACKUP_DIR/$file"
  fi
done

if [[ -d "$PUBLIC_DIR/build" ]]; then
  mkdir -p "$BACKUP_DIR/public-build"
  "$RSYNC" -a "$PUBLIC_DIR/build/" "$BACKUP_DIR/public-build/"
fi

if [[ -d "$PUBLIC_DIR/css" ]]; then
  mkdir -p "$BACKUP_DIR/public-css"
  "$RSYNC" -a "$PUBLIC_DIR/css/" "$BACKUP_DIR/public-css/"
fi

if [[ -d "$PUBLIC_DIR/js" ]]; then
  mkdir -p "$BACKUP_DIR/public-js"
  "$RSYNC" -a "$PUBLIC_DIR/js/" "$BACKUP_DIR/public-js/"
fi

if [[ -d "$PUBLIC_DIR/fonts" ]]; then
  mkdir -p "$BACKUP_DIR/public-fonts"
  "$RSYNC" -a "$PUBLIC_DIR/fonts/" "$BACKUP_DIR/public-fonts/"
fi

BACKUP_READY=1

# Keep the 3 newest backups for this site. Delete older ones.
count=0
for old in $(ls -1dt /home/ledgergenie/deploy-backups/${SITE_NAME}-* 2>/dev/null || true); do
  count=$(( count + 1 ))
  if [[ "$count" -gt 3 ]]; then
    case "$old" in
      /home/ledgergenie/deploy-backups/${SITE_NAME}-*)
        rm -rf "$old"
        ;;
    esac
  fi
done

log "Turning the site off while files are copied."
( cd "$APP_DIR" && "$PHP_BIN" artisan down --retry=15 ) || log "Could not show the maintenance page. Continuing."

log "Copying application code."
for dir in app bootstrap config resources routes; do
  mkdir -p "$APP_DIR/$dir"
  "$RSYNC" -a --delete --exclude 'node_modules' "$REPO_DIR/$dir/" "$APP_DIR/$dir/"
done

mkdir -p "$APP_DIR/database"
"$RSYNC" -a --delete \
  --exclude 'node_modules' \
  --exclude '*.sqlite' \
  --exclude '*.sqlite-journal' \
  "$REPO_DIR/database/" "$APP_DIR/database/"

for file in artisan composer.json composer.lock; do
  /bin/cp -f "$REPO_DIR/$file" "$APP_DIR/$file"
done

log "Copying compiled website files. Uploads and Apache files are left alone."
mkdir -p "$PUBLIC_DIR/build"
"$RSYNC" -a --delete "$REPO_DIR/public/build/" "$PUBLIC_DIR/build/"

for dir in css js fonts; do
  if [[ -d "$REPO_DIR/public/$dir" ]]; then
    mkdir -p "$PUBLIC_DIR/$dir"
    "$RSYNC" -a --exclude 'node_modules' "$REPO_DIR/public/$dir/" "$PUBLIC_DIR/$dir/"
  fi
done

for file in robots.txt favicon.ico favicon.svg favicon-16.png favicon-32.png favicon-96x96.png site.webmanifest; do
  if [[ -f "$REPO_DIR/public/$file" ]]; then
    /bin/cp -f "$REPO_DIR/public/$file" "$PUBLIC_DIR/$file"
  fi
done

if [[ -d "$REPO_DIR/public/images" ]]; then
  mkdir -p "$PUBLIC_DIR/images"
  "$RSYNC" -a "$REPO_DIR/public/images/" "$PUBLIC_DIR/images/"
fi

mkdir -p \
  "$APP_DIR/storage/app/public" \
  "$APP_DIR/storage/framework/cache/data" \
  "$APP_DIR/storage/framework/sessions" \
  "$APP_DIR/storage/framework/views" \
  "$APP_DIR/storage/logs" \
  "$APP_DIR/bootstrap/cache"

log "Updating PHP libraries. The vendor folder is updated in place, not deleted first."
( cd "$APP_DIR" && run_composer )

log "Copying admin panel assets into the website folder."
for dir in css js fonts; do
  if [[ -d "$APP_DIR/public/$dir" ]]; then
    mkdir -p "$PUBLIC_DIR/$dir"
    "$RSYNC" -a --exclude 'node_modules' "$APP_DIR/public/$dir/" "$PUBLIC_DIR/$dir/"
  fi
done

log "Refreshing Laravel caches. The database is not touched."
(
  cd "$APP_DIR"
  "$PHP_BIN" artisan optimize:clear
  "$PHP_BIN" artisan config:cache
  "$PHP_BIN" artisan view:cache
  "$PHP_BIN" artisan route:clear
  "$PHP_BIN" artisan filament:upgrade
)

find "$APP_DIR/storage" "$APP_DIR/bootstrap/cache" -type d -exec chmod 775 {} \;
find "$APP_DIR/storage" "$APP_DIR/bootstrap/cache" -type f -exec chmod 664 {} \;

still_missing=0
for required in \
  "$APP_DIR/.env" \
  "$PUBLIC_DIR/index.php" \
  "$PUBLIC_DIR/bootstrap-path.php" \
  "$PUBLIC_DIR/.htaccess"
do
  if [[ ! -f "$required" ]]; then
    log "Protected file is missing after copy: $required"
    still_missing=1
  fi
done

if [[ "$still_missing" -eq 1 ]]; then
  exit 1
fi

log "Code copy finished. Open the site and use the verification checklist."
```

There is no line in this script that copies or deletes `.env`, `vendor` as a whole, the website **`UPLOADS_DIR`**, git `public/uploads` into `{APP_DIR}/public/uploads`, `storage/logs`, `storage/app`, `index.php`, `.htaccess`, or `bootstrap-path.php`.

The script does not run migrations. There is no `migrate:fresh`, `migrate:refresh`, `db:wipe`, or `db:seed`.

---

### 2c. `deploy-config.sh.example`

**Where to commit the example:** the root of the project, next to `deploy.sh`. Same on both branches.

**Where the real file goes (server only, create in cPanel File Manager):**

- Staging: `/home/ledgergenie/deploy-configs/staging/deploy-config.sh`
- Production: `/home/ledgergenie/deploy-configs/production/deploy-config.sh`

**What it does:** It tells the shared script which folders belong to this one site, and which PHP and Composer programs to use. Because it is outside the git repos, merging `staging` into `main` cannot overwrite it.

Do not upload this from Windows if you can avoid it. Create it with cPanel’s file editor so the line endings stay right for Linux. The script also strips Windows line endings when it loads the file.

**Full example file to commit:**

```bash
# Copy this example on the server. Then fill in the four values.
# Do not commit the filled-in file.
#
# Staging file:
#   /home/ledgergenie/deploy-configs/staging/deploy-config.sh
#
# Production file:
#   /home/ledgergenie/deploy-configs/production/deploy-config.sh
#
# Staging values:
#   APP_DIR="/home/ledgergenie/ledgergenie-staging"
#   PUBLIC_DIR="/home/ledgergenie/public_html/stg"
#   UPLOADS_DIR="/home/ledgergenie/public_html/stg/uploads"   # optional; default ${PUBLIC_DIR}/uploads
#
# Production values:
#   APP_DIR="/home/ledgergenie/ledgergenie-production"
#   PUBLIC_DIR="/home/ledgergenie/public_html"
#   UPLOADS_DIR="/home/ledgergenie/public_html/uploads"
#
# Match .env on each server: PUBLIC_PATH (same as PUBLIC_DIR), MEDIA_*, APP_ENV (see deploy-config.sh.example).
#
# Find PHP and Composer in cPanel Terminal with:
#   which php
#   php -v
#   which composer
#
# The website PHP (MultiPHP Manager) and PHP_BIN should both be 8.2 or newer.
# If "php -v" is older than 8.2, set PHP_BIN to the matching EasyApache path, for example:
#   /opt/cpanel/ea-php82/root/usr/bin/php
#   /opt/cpanel/ea-php83/root/usr/bin/php
#
# If Composer is a composer.phar file, set COMPOSER_BIN to that file's full path.
# The script will run it with PHP_BIN.

APP_DIR=""
PUBLIC_DIR=""
UPLOADS_DIR=""
PHP_BIN=""
COMPOSER_BIN=""
```

**Staging real file** (`/home/ledgergenie/deploy-configs/staging/deploy-config.sh`), after you replace the PHP and Composer paths:

```bash
APP_DIR="/home/ledgergenie/ledgergenie-staging"
PUBLIC_DIR="/home/ledgergenie/public_html/stg"
UPLOADS_DIR="/home/ledgergenie/public_html/stg/uploads"
PHP_BIN="/usr/local/bin/php"
COMPOSER_BIN="/usr/local/bin/composer"
```

**Production real file** (`/home/ledgergenie/deploy-configs/production/deploy-config.sh`):

```bash
APP_DIR="/home/ledgergenie/ledgergenie-production"
PUBLIC_DIR="/home/ledgergenie/public_html"
UPLOADS_DIR="/home/ledgergenie/public_html/uploads"
PHP_BIN="/usr/local/bin/php"
COMPOSER_BIN="/usr/local/bin/composer"
```

In each app `.env`, align `PUBLIC_PATH` (same as `PUBLIC_DIR` above), `APP_ENV`, `MEDIA_ROOT`, and `MEDIA_URL` with **PRODUCTION_DEPLOYMENT.md** (Media path configuration).

If Terminal says `which composer` found nothing, install Composer once into the home folder. In cPanel Terminal, using the same PHP 8.2+ binary you put in `PHP_BIN`:

```bash
cd /home/ledgergenie
/usr/local/bin/php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
/usr/local/bin/php composer-setup.php --install-dir=/home/ledgergenie --filename=composer.phar
rm -f composer-setup.php
```

Then set:

```bash
COMPOSER_BIN="/home/ledgergenie/composer.phar"
```

Replace `/usr/local/bin/php` in those commands with your real `PHP_BIN` if it is different.

---

### 2d. `.gitignore` additions

**Where:** the existing `.gitignore` in the project root. Add lines. Do not remove the ones already there.

**What is already ignored:**

```text
/.phpunit.cache
/database/*.sqlite
/database/*.sqlite-journal
/node_modules
/storage/*.key
/storage/pail
/vendor
.phpunit.result.cache
Homestead.json
Homestead.yaml
npm-debug.log
yarn-error.log
/auth.json
/.fleet
/.idea
/.nova
/.vscode
/.zed
```

**What this means:**

- `vendor` is ignored, so the server keeps its own copy and Composer updates it.
- `public/build` is **not** ignored. Leave it that way so deploys can copy the compiled CSS and JavaScript.
- `.env` is **not** ignored, and git is currently tracking it. That file holds the database password and other secrets. It should not be in git.

**Lines to add** at the bottom of `.gitignore`:

```gitignore
.env
.env.*
!.env.example
/public/hot
/public/hot.bak
deploy-config.sh
```

Adding those lines does not remove `.env` from git history by itself. On your computer, run this once. It stops tracking `.env`. It does not delete the file from your computer, and it does not delete the server `.env`.

```bash
git rm --cached .env
```

Then commit that change together with the `.gitignore` update, and push it.

If this project is already on GitHub, treat the passwords that were inside `.env` as shared: change the database password and any mail or API passwords, and update the `.env` **on the server** to the new values. Do not copy the git `.env` onto the server over the live one.

Do not add `/public/build` to `.gitignore`.

---

### 2e. Optional: `routes/deploy-migrations.php`

You do not need this file for a normal deploy. Prefer cPanel Terminal for migrations ([section 4](#4-database-migrations)).

Use this file only if Terminal is unavailable and you still need to update the database. It adds a secret web address that runs **only** `php artisan migrate --force`. It cannot wipe the database. A wrong or missing token looks like a normal “page not found”.

The route reads `.env` from disk, so it still works after the deploy script caches config.

**Where:** `routes/deploy-migrations.php`

**Also add these lines to the existing `routes/web.php`**, immediately **above** the catch-all `/{slug}/` route. If they go below that route, the CMS page route will swallow this address.

```php
if (is_file(__DIR__.'/deploy-migrations.php')) {
    require __DIR__.'/deploy-migrations.php';
}
```

**Full file** `routes/deploy-migrations.php`:

```php
<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:3,1')->get('/deploy/migrate/{token}/', function (string $token) {
    $configured = '';
    $envPath = base_path('.env');

    if (is_file($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES);
        if (is_array($lines)) {
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                if (str_starts_with($line, 'DEPLOY_MIGRATE_TOKEN=')) {
                    $configured = trim(substr($line, strlen('DEPLOY_MIGRATE_TOKEN=')), " \t\"'");
                    break;
                }
            }
        }
    }

    if ($configured === '' || ! hash_equals($configured, $token)) {
        abort(404);
    }

    try {
        Artisan::call('migrate', ['--force' => true]);
        $output = Artisan::output();
    } catch (Throwable $e) {
        return response(
            "Migration failed.\n".$e->getMessage(),
            500,
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );
    }

    $message = "Migrations finished.\n\n"
        .$output
        ."\nRemove DEPLOY_MIGRATE_TOKEN from the server .env file now.\n"
        ."If you do not want to keep this page, delete routes/deploy-migrations.php and the require lines in routes/web.php, then deploy again.\n";

    return response($message, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->where('token', '[A-Za-z0-9]{40,80}');
```

On the server `.env` only (never in git), add a long random token of 40 to 80 letters and numbers:

```text
DEPLOY_MIGRATE_TOKEN=paste-a-long-random-password-here
```

Open this address once, then delete that `.env` line:

```text
https://stg.ledgergenie.ai/deploy/migrate/paste-a-long-random-password-here/
https://ledgergenie.ai/deploy/migrate/paste-a-long-random-password-here/
```

Use the staging address for the staging database. Use the production address for the production database. The token will show up in the server access log, so remove it from `.env` as soon as the page says migrations finished.

This route is not cached by the deploy script (`route:clear` runs on purpose), so a closure route will not break the next deploy.

---

## 3. Deploy script rules

**Never replaced** (left exactly as they are on the server):

- `.env` — database password, app key, mail settings
- `public/.htaccess` — Apache rules. Staging and Production are allowed to differ. `public/htaccess-staging` in git is not copied over the live file.
- `public/index.php` — the front door that loads `bootstrap-path.php`
- `public/bootstrap-path.php` — decides which app folder matches the domain
- `vendor/` — not in git. Composer updates libraries inside the existing folder. The folder is not deleted and replaced.
- **Website uploads folder** (`UPLOADS_DIR`, usually `${PUBLIC_DIR}/uploads`) — logos, page images, and other media served at `MEDIA_URL` (typically `/uploads`). The script does not delete or rsync from git `public/uploads` into `APP_DIR/public/uploads`. Files that exist only in git under `public/uploads` do not appear on the live site until you upload them in admin or copy them into `UPLOADS_DIR` once.
- `storage/logs/` — old error logs stay
- `storage/app/` — private uploaded files stay

**Replaced** (the server copy is updated from the commit):

- `app/`, `routes/`, `config/`, `database/` (migration files, not the live database), `resources/`, `bootstrap/`
- `artisan`, `composer.json`, `composer.lock`
- `public/build/` — compiled CSS and JavaScript. Old hashed files in that folder are removed so stale assets do not pile up.
- `public/css/`, `public/js/`, `public/fonts/` — updated and added. Extra files already in those folders are not deleted.
- `robots.txt` and the favicon files, if they are in the commit

**Left for you, on purpose:**

- The database. Deploy never runs migrations.

**Why `.cpanel.yml` and `deploy.sh` stay identical**

You will merge `staging` into `main` often. If those two files differed, every merge would fight over paths. They do not contain paths. Each server repo folder has a fixed name (`laravel-staging` or `laravel-production`). The script sees that name and loads the matching file under `/home/ledgergenie/deploy-configs/`. Those settings files are not in the merge at all.

Change deploy behaviour in one place (`deploy.sh`), commit it to `staging`, test it, then merge to `main`. Do not keep a “production version” of the script.

---

## 3.5 Maintenance mode during deploy

Before copying files, the script runs this command from the app folder:

```bash
( cd "$APP_DIR" && "$PHP_BIN" artisan down --retry=15 ) || log "Could not show the maintenance page. Continuing."
```

Laravel returns **503 Service Unavailable** responses while the site is in maintenance mode, with a `Retry-After: 15` header. If `resources/views/errors/503.blade.php` exists, Laravel uses it for the maintenance page; otherwise, visitors see Laravel's standard page. If the `artisan down` command fails, the script logs that message and continues the deploy.

When the deploy script exits, its EXIT trap runs this command:

```bash
( cd "$APP_DIR" && "$PHP_BIN" artisan up ) || true
```

The trap makes a normal deploy exit resilient:

- **Success:** the EXIT trap runs `artisan up` after the deploy finishes.
- **Failure:** the EXIT trap attempts to restore the previous code, then runs `artisan up`.
- **Mid-way termination:** if the shell exits in a way that lets its EXIT trap run, the trap attempts recovery and runs `artisan up`. A hard kill such as `SIGKILL` or a server shutdown can bypass the trap.
- **`artisan up` fails:** the trap still runs, but the command failure is ignored (`|| true`), so it cannot guarantee maintenance mode was cleared. Use the manual recovery command below.

If the site remains in maintenance mode, run the following in cPanel Terminal. Use the matching app folder:

Staging:

```bash
cd /home/ledgergenie/ledgergenie-staging
/usr/local/bin/ea-php84 artisan up
```

Production:

```bash
cd /home/ledgergenie/ledgergenie-production
/usr/local/bin/ea-php84 artisan up
```

Maintenance usually lasts **30–60 seconds**. The time depends mostly on how quickly files copy, Composer installs dependencies, and Laravel refreshes its caches; server load also affects it.

To test it manually, keep the site open in a browser tab, trigger a deploy, and refresh the page while files are being copied. You should see the 503 maintenance page, then be able to reload successfully after the deploy finishes.

To customize that page, add `resources/views/errors/503.blade.php` and commit it like any other view.

---

## 4. Database migrations

Deploy copies new migration files. It does not run them.

Run migrations only when this release added or changed a migration file. Take a database backup first.

**Backup first (both sites, the database that belongs to that site):**

1. cPanel → **phpMyAdmin**
2. Click the database used by that site’s `.env`
3. **Export** → **Go**
4. Save the `.sql` file on your computer

Restoring that file later puts the database back to that moment. Only do that if you mean to undo everything that happened after the export.

**Never run these.** They delete or replace data:

- `php artisan migrate:fresh`
- `php artisan migrate:refresh`
- `php artisan migrate:reset`
- `php artisan db:wipe`
- `php artisan db:seed`

The folder you run the command in chooses the database. Staging’s `.env` points at the staging database. Production’s `.env` points at the production database.

### Way 1 — cPanel Terminal (use this one)

Staging:

```bash
cd /home/ledgergenie/ledgergenie-staging
/usr/local/bin/php artisan migrate --force
```

Production:

```bash
cd /home/ledgergenie/ledgergenie-production
/usr/local/bin/php artisan migrate --force
```

Use your real `PHP_BIN` if it is not `/usr/local/bin/php`.

`--force` is required because the live `.env` has `APP_ENV=production` (or staging treated as production). It does not mean “wipe”. It only means “run the normal migrate command”.

Read the output. It should list the new migrations, or say nothing is pending.

### Way 2 — temporary secret web page

Use this only when Terminal will not open. Full code is in [section 2e](#2e-optional-routesdeploy-migrationsphp).

1. Add `DEPLOY_MIGRATE_TOKEN=...` to the **server** `.env` for that one site.
2. Make sure `routes/deploy-migrations.php` and the `web.php` lines are in the commit you just deployed.
3. Open the `https://.../deploy/migrate/YOURTOKEN/` address for that site.
4. When the page says migrations finished, delete the token line from `.env`.
5. Remove the route file when you no longer need it, and deploy again.

### Way 3 — one-time cron job

cPanel → **Cron Jobs**. Create a cron a few minutes in the future. Use a real minute and hour. This example is 15:30 server time. Change it.

Staging command:

```bash
/usr/local/bin/php /home/ledgergenie/ledgergenie-staging/artisan migrate --force >> /home/ledgergenie/deploy-logs/migrate-staging.log 2>&1
```

Production command:

```bash
/usr/local/bin/php /home/ledgergenie/ledgergenie-production/artisan migrate --force >> /home/ledgergenie/deploy-logs/migrate-production.log 2>&1
```

Cron will repeat on that minute every day until you delete it. After the clock passes and the log file shows the migrate output, **delete the cron job**. Do not leave it in place.

---

## 5. Setup checklist

Do this once in cPanel File Manager and Git Version Control. Do Staging all the way through, including a test deploy, before trusting Production.

1. Confirm the four folders already exist:
   - `/home/ledgergenie/ledgergenie-staging/`
   - `/home/ledgergenie/ledgergenie-production/`
   - `/home/ledgergenie/public_html/stg/`
   - `/home/ledgergenie/public_html/`
2. Confirm each **website** folder already has its own `index.php`, `bootstrap-path.php`, and `.htaccess`. If Staging’s `.htaccess` is missing, copy it once from `public/htaccess-staging` in the project and save it as `/home/ledgergenie/public_html/stg/.htaccess`. Do not copy the production `.htaccess` over staging, or the staging file over production.
3. Confirm each **app** folder already has its own `.env`. Staging `.env` must point at the staging database and `APP_URL=https://stg.ledgergenie.ai`, and include `PUBLIC_PATH=/home/ledgergenie/public_html/stg`. Production `.env` must point at the production database and `APP_URL=https://ledgergenie.ai`, and include `PUBLIC_PATH=/home/ledgergenie/public_html`. Do not reuse one `.env` for both.
4. In each app folder, confirm these folders exist (create any that are missing):
   - `storage/app/public`
   - `storage/framework/cache/data`
   - `storage/framework/sessions`
   - `storage/framework/views`
   - `storage/logs`
   - `bootstrap/cache`
5. cPanel → **MultiPHP Manager**. Set both domains to PHP 8.2 or newer.
6. In cPanel Terminal run `php -v`, `which php`, and `which composer`. Write down the paths. If `php -v` is older than 8.2, use the EasyApache 8.2 or 8.3 path from section 2c.
7. Create folders:
   - `/home/ledgergenie/deploy-configs/staging/`
   - `/home/ledgergenie/deploy-configs/production/`
   - `/home/ledgergenie/deploy-logs/`
   - `/home/ledgergenie/deploy-backups/`
8. Create the two real `deploy-config.sh` files from section 2c. They live in `deploy-configs`, not inside the git repos.
9. On your computer, add `.cpanel.yml`, `deploy.sh`, and `deploy-config.sh.example` to the project. Add the `.gitignore` lines. Run `git rm --cached .env` once. Commit. Push to `staging`. Merge the same commit to `main` so the two deploy files match, and push `main`.
10. cPanel → **Git Version Control**.
    - The staging repo `/home/ledgergenie/repos/laravel-staging/` tracks branch `staging`.
    - The production repo `/home/ledgergenie/repos/laravel-production/` tracks branch `main`.
    - Both remotes are the same GitHub repository.
11. Open the staging repo → **Update from Remote**. Then **Deploy HEAD Commit**.
12. Open `/home/ledgergenie/deploy-logs/` and read the newest `staging-*.log`. It should end with “Deploy finished. Database was not changed.”
13. Follow the [verification checklist](#7-verification-checklist) on `https://stg.ledgergenie.ai`.
14. Repeat steps 11–13 for the production repo only after staging looks right. Production deploy does not copy staging’s `.env` or uploads.

If the first deploy says Composer or PHP was not found, fix `deploy-config.sh` and deploy again. The script will not have switched the site over if it stopped during the checks at the start.

Domain document roots stay where they are:

- `stg.ledgergenie.ai` → `/home/ledgergenie/public_html/stg`
- `ledgergenie.ai` → `/home/ledgergenie/public_html`

Do not point a domain at `ledgergenie-staging` or `ledgergenie-production`. Those folders are not the public website. `bootstrap-path.php` joins the public folder to the app folder.

---

## 6. Daily workflow

### Put a change on Staging

1. On your computer, make the code change.
2. If you changed CSS, JavaScript, or Tailwind classes, run:

   ```bash
   npm run build
   ```

3. Commit the code **and** the updated `public/build` folder.
4. Push the `staging` branch to GitHub.
5. cPanel → **Git Version Control** → `laravel-staging` → **Update from Remote**.
6. Click **Deploy HEAD Commit**.
7. Read the newest file in `/home/ledgergenie/deploy-logs/` starting with `staging-`.
8. If this release added a migration file, back up the staging database and run the staging migrate command from section 4.
9. Check `https://stg.ledgergenie.ai` with the verification checklist. Use a private browser window so you are not looking at an old stylesheet.

### Put that same change on Production

Do this only after Staging looks right.

1. Merge `staging` into `main` and push `main`. On your computer that is:

   ```bash
   git checkout main
   git pull origin main
   git merge staging
   git push origin main
   ```

   You can use GitHub’s merge button instead of those commands. The result should be the same: `main` contains the commit you already tested.
2. cPanel → **Git Version Control** → `laravel-production` → **Update from Remote**.
3. Click **Deploy HEAD Commit**.
4. Read the newest `production-*.log`.
5. If you ran a migration on Staging for this release, back up the **production** database, then run the production migrate command. Do not skip the backup.
6. Check `https://ledgergenie.ai` with the verification checklist.

`.cpanel.yml` and `deploy.sh` should merge with no conflict because they are the same file on both branches. If git ever reports a conflict in those two files, keep one copy and make sure both branches still match before you deploy.

---

## 7. Verification checklist

Do this after every Staging deploy and every Production deploy.

- The deploy log ends with “Deploy finished. Database was not changed.” Unless you then ran migrations on purpose.
- The homepage loads, with styles, not as plain unstyled text.
- A sample image from an existing page still loads (uploads were not wiped).
- Open one CSS or JS file under `/build/` and confirm it is the new release, not a missing-file error.
- The admin login page loads.
- If visitors were on the site during the deploy, they saw the standard Laravel maintenance page (503) and were able to reload successfully after the deploy finished.
- Send a test through one form you changed, or confirm an unchanged form still submits.
- `storage/logs/laravel.log` in that app folder has no new error from the pages you just opened.
- `.env` in that app folder still has that site’s database name. Do not paste `.env` into chat or into git.
- `index.php`, `.htaccess`, and `bootstrap-path.php` in the website folder were not replaced. A quick check: staging `.htaccess` still matches the staging rules you had before; production still has its own rules.
- If you ran migrations, the log or Terminal output lists only the new migrations you expected.

While the deploy is running, a visitor may see a short maintenance page. That should clear as soon as the log says the deploy finished. If the maintenance page stays, use the rollback section’s “turn the site on” command.

### CSS broken after deploy / Vite manifest not found

**Symptoms:** Homepage or admin loads without styles; log may show `Vite manifest not found`; manually copying `build/` into `ledgergenie-*/public` fixes it temporarily.

**Fix:**

1. Confirm `public_html/stg/build/manifest.json` (staging) or `public_html/build/manifest.json` (production) exists after deploy.
2. Set `PUBLIC_PATH` in that site’s app `.env` to the **same** path as `PUBLIC_DIR` in `deploy-config.sh`.
3. Run `php artisan config:cache` in the app folder (or deploy again).
4. `php artisan tinker --execute="echo public_path('build/manifest.json');"` — output must be under `public_html`, not `ledgergenie-*/public`.

See **PRODUCTION_DEPLOYMENT.md** → Issue 1 for the full write-up.

---

## 8. Rollback plan

The script keeps the last three code backups in `/home/ledgergenie/deploy-backups/`. Names look like `staging-20260930-125000` and `production-20260930-125000`.

Backups contain code and compiled assets. They do not contain `.env`, uploads, or a database dump. Those were not changed by the deploy.

### A. The deploy failed by itself

The script should already have put the previous code back and turned the site on. Read the log in `/home/ledgergenie/deploy-logs/`. Fix the problem, push a new commit, and deploy that. Do not keep clicking Deploy on a commit you know is broken.

### B. The deploy succeeded but the site is wrong

Put the previous code back from the newest backup **before** this deploy. In cPanel Terminal, for Staging (change the backup folder name):

```bash
BACKUP="/home/ledgergenie/deploy-backups/staging-YYYYMMDD-HHMMSS"
APP="/home/ledgergenie/ledgergenie-staging"
WEB="/home/ledgergenie/public_html/stg"
PHP="/usr/local/bin/php"

cd "$APP"
"$PHP" artisan down --retry=15 || true

for dir in app bootstrap config database resources routes; do
  /usr/bin/rsync -a --delete "$BACKUP/$dir/" "$APP/$dir/"
done

cp -f "$BACKUP/artisan" "$BACKUP/composer.json" "$BACKUP/composer.lock" "$APP/"
/usr/bin/rsync -a --delete "$BACKUP/public-build/" "$WEB/build/"

cd "$APP"
"$PHP" /home/ledgergenie/composer.phar install --no-dev --prefer-dist --optimize-autoloader --no-interaction
"$PHP" artisan optimize:clear
"$PHP" artisan config:cache
"$PHP" artisan view:cache
"$PHP" artisan up
```

For Production, use the production backup path, `APP="/home/ledgergenie/ledgergenie-production"`, and `WEB="/home/ledgergenie/public_html"`. Use the same `PHP_BIN` and Composer path as in that site’s `deploy-config.sh`. If Composer is `/usr/local/bin/composer` and not a `.phar` file, call that program instead of `php composer.phar`.

This restore does not touch `.env`, `.htaccess`, `index.php`, `bootstrap-path.php`, `uploads`, `storage/app`, or `storage/logs`.

### C. You need the previous GitHub commit instead

On your computer, find the last good commit, push it to the branch you deployed, then in cPanel click **Update from Remote** and **Deploy HEAD Commit** again. Prefer this when the backup folder is missing. Test that commit on Staging before you put it on Production.

### D. The maintenance page will not go away

Staging:

```bash
cd /home/ledgergenie/ledgergenie-staging
/usr/local/bin/php artisan up
```

Production:

```bash
cd /home/ledgergenie/ledgergenie-production
/usr/local/bin/php artisan up
```

### E. A migration broke the site

Code rollback does not undo a migration that already ran. Import the `.sql` backup you took before the migration (phpMyAdmin → the correct database → **Import**). That replaces the database with the saved copy. Use the staging backup for staging and the production backup for production.

### F. “A deploy is already running” but nothing is running

In File Manager, delete `/home/ledgergenie/deploy-logs/deploy.lock`, then deploy again. Only delete it when you are sure a deploy is not still copying files.

---

## 9. Preserved vs overwritten files

| Left alone on the server | Updated from the git commit |
| --- | --- |
| `.env` | `app/` |
| `vendor/` (Composer updates it in place; git does not contain it) | `routes/` |
| `public/.htaccess` | `config/` |
| `public/index.php` | `database/` migration files (the database itself is not changed) |
| `public/bootstrap-path.php` | `resources/` |
| `${PUBLIC_DIR}/uploads` (live media; not in the Laravel app tree) | `bootstrap/` |
| `storage/logs/` | `artisan` |
| `storage/app/` | `composer.json` and `composer.lock` |
| Server settings in `/home/ledgergenie/deploy-configs/` | `public/build/` |
| The git checkouts in `/home/ledgergenie/repos/` (cPanel updates those; the script reads them) | `public/css/`, `public/js/`, `public/fonts/` |
| | `robots.txt` and favicon files |

The script also runs `php artisan down` before copying and `php artisan up` after. These commands do not modify application files; they only create and remove `storage/framework/down`. Nothing in `storage/framework/` needs to be preserved across deploys.

Caches in `storage/framework` and `bootstrap/cache` are cleared and rebuilt on purpose. That does not remove uploads or logs.
