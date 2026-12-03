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
UPLOADS_DIR=""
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

UPLOADS_DIR="${UPLOADS_DIR:-${PUBLIC_DIR}/uploads}"

log "App folder: $APP_DIR"
log "Website folder: $PUBLIC_DIR"
log "Uploads folder: $UPLOADS_DIR"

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

case "$UPLOADS_DIR" in
  /home/ledgergenie/public_html/uploads|/home/ledgergenie/public_html/stg/uploads) ;;
  *)
    log "UPLOADS_DIR is not an allowed folder: $UPLOADS_DIR"
    log "Use ${PUBLIC_DIR}/uploads or set UPLOADS_DIR in deploy-config.sh."
    exit 1
    ;;
esac

if [[ "$UPLOADS_DIR" != "$PUBLIC_DIR/uploads" ]]; then
  log "UPLOADS_DIR should normally be ${PUBLIC_DIR}/uploads"
  log "If this is intentional, continue; otherwise fix deploy-config.sh."
fi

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
log "Live media is never copied from git public/uploads into $APP_DIR/public/uploads."
mkdir -p "$UPLOADS_DIR"
chmod 755 "$UPLOADS_DIR" 2>/dev/null || true

legacy_uploads="${APP_DIR}/public/uploads"
if [[ -d "$legacy_uploads" ]] && [[ -n "$(ls -A "$legacy_uploads" 2>/dev/null || true)" ]]; then
  if [[ -z "$(ls -A "$UPLOADS_DIR" 2>/dev/null || true)" ]]; then
    log "WARNING: Media files still exist in $legacy_uploads but $UPLOADS_DIR is empty."
    log "Copy them into $UPLOADS_DIR once, then use MEDIA_ROOT there in .env (see deploy-config.sh.example)."
  fi
fi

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

media_root=""
media_root="$(
  cd "$APP_DIR" && "$PHP_BIN" -r "
    require 'vendor/autoload.php';
    \$app = require 'bootstrap/app.php';
    \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo config('filesystems.disks.media.root');
  " 2>/dev/null || true
)"

if [[ -n "$media_root" && "$media_root" != "$UPLOADS_DIR" ]]; then
  log "WARNING: Laravel media disk root is: $media_root"
  log "Expected website uploads folder: $UPLOADS_DIR"
  log "Check APP_ENV and MEDIA_ROOT in $APP_DIR/.env, then run: php artisan config:cache"
fi

laravel_vite_manifest=""
laravel_vite_manifest="$(
  cd "$APP_DIR" && "$PHP_BIN" -r "
    require 'vendor/autoload.php';
    \$app = require 'bootstrap/app.php';
    \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo public_path('build/manifest.json');
  " 2>/dev/null || true
)"

if [[ -f "$PUBLIC_DIR/build/manifest.json" ]]; then
  if [[ -z "$laravel_vite_manifest" || ! -f "$laravel_vite_manifest" ]]; then
    log "WARNING: Vite manifest is on disk at $PUBLIC_DIR/build/manifest.json"
    log "but Laravel public_path() does not resolve to it (${laravel_vite_manifest:-unknown})."
    log "Set PUBLIC_PATH=$PUBLIC_DIR in $APP_DIR/.env, then run: php artisan config:cache"
  fi
fi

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