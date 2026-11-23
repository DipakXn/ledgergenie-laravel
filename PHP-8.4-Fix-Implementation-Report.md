# PHP 8.4.27 Fix Implementation Report

**Project:** LedgerGenie Laravel (`C:\xampp84\htdocs\ledgergenie-laravel`)
**Date:** 13 November 2026
**Scope:** Confirmed environment fixes only. No package upgrades, no `composer update`, no edits to `composer.json` or `composer.lock`, no database changes, and no application behavior changes.

`C:\xampp\php\php.ini` and `C:\xampp84\php\php.ini` were not modified. No DLLs were copied.

---

## 1. Changes made

### 1.1 Default `php` and Composer now resolve to PHP 8.4.27

The user PATH listed `C:\xampp\php` and did not list `C:\xampp84\php`. Machine PATH has neither PHP directory. Windows builds the process PATH as machine PATH, then user PATH, so `php` and `composer.bat` (which calls `php`) were using PHP 8.2.12.

`C:\xampp84\php` was prepended to the **user** PATH. `C:\xampp\php` was left in place, so both binaries remain available.

Cursor workspace settings were added so new integrated terminals and the editor PHP path use the same binary even before a terminal inherits the updated user PATH:

`.vscode/settings.json`

- `php.validate.executablePath`: `C:\xampp84\php\php.exe`
- `php.debug.executablePath`: `C:\xampp84\php\php.exe`
- `terminal.integrated.env.windows.PATH`: `C:\xampp84\php` prepended to the existing PATH

`.vscode` is listed in `.gitignore`, so this file stays local.

### 1.2 Apache `PHPRC` aligned with `PHPINIDir`

Checked the running server **before** editing, via `http://localhost/dashboard/phpinfo.php` on the xampp84 Apache (`c:\xampp84\apache\bin\httpd.exe`, PID 25044, listening on port 80).

| Item | Before the edit |
| --- | --- |
| PHP Version | 8.4.27 |
| Server API | Apache 2.4 Handler |
| Loaded Configuration File | `C:\xampp84\php\php.ini` |
| `PHPINIDir` | `C:/xampp84/php` (already correct) |
| `PHPRC` / `$_SERVER['PHPRC']` | `\xampp\php` |

`PHPINIDir` was already winning, so Apache was not loading the PHP 8.2 ini. `PHPRC` still pointed at the other XAMPP tree. Only that mismatch was corrected:

`C:\xampp84\apache\conf\extra\httpd-xampp.conf` line 10:

- Before: `SetEnv PHPRC "\\xampp\\php"`
- After: `SetEnv PHPRC "C:/xampp84/php"`

`PHPINIDir "C:/xampp84/php"` (line 41) was left unchanged.

`httpd.exe -t` reported `Syntax OK`. Apache is not installed as a Windows service (`httpd.exe -k restart` returned “No installed service named Apache2.4”, exit 2). The two xampp84 `httpd.exe` processes were stopped and `C:\xampp84\apache\bin\httpd.exe` was started again (new PID 11800). A second phpinfo request then showed the new environment.

### 1.3 Deprecation logging enabled for this testing period

`LOG_DEPRECATIONS_CHANNEL` in `.env` was changed from `null` to `single`. `config/logging.php` already sends that channel to `storage/logs/laravel.log`. Config is not cached (`bootstrap/cache/config.php` is absent), so the new value is read on boot. `LOG_DEPRECATIONS_TRACE` was left unset, which keeps traces off (`false`).

---

## 2. Files modified

| File | Action |
| --- | --- |
| User environment `Path` | Prepended `C:\xampp84\php`. `C:\xampp\php` kept. |
| `C:\xampp84\apache\conf\extra\httpd-xampp.conf` | `PHPRC` set to `C:/xampp84/php` |
| `.env` | `LOG_DEPRECATIONS_CHANNEL=single` |
| `.vscode/settings.json` | Created. PHP executable and integrated-terminal PATH. |

Not modified: `composer.json`, `composer.lock`, `vendor/`, application PHP, both `php.ini` files, database schema and rows.

---

## 3. Backups

Taken before the edits:

| Backup | Original value preserved |
| --- | --- |
| `C:\xampp84\config-backups\user-PATH-before-2026-11-13-php84.txt` | User PATH with `C:\xampp\php` and without `C:\xampp84\php` |
| `C:\xampp84\apache\conf\extra\httpd-xampp.conf.bak-2026-11-13-php84` | `SetEnv PHPRC "\\xampp\\php"` and `PHPINIDir "C:/xampp84/php"` |
| `.env.php84-20261113` | `LOG_DEPRECATIONS_CHANNEL=null` |

`.env.php84-20261113` matches `.gitignore` rule `.env.*`, so it is not committed. It contains the same secrets as `.env`.

---

## 4. Commands executed

Paths below are the commands actually run. `php` means the `php` resolved after applying the updated Machine+User PATH in that process.

1. `where.exe php`, user and machine PATH, `Get-NetTCPConnection -LocalPort 80` (before changes).
2. `curl.exe http://localhost/dashboard/phpinfo.php` (before the Apache edit).
3. Copy of `httpd-xampp.conf`, `.env`, and the user PATH to the backup paths above.
4. `[Environment]::SetEnvironmentVariable('Path', ..., 'User')`.
5. `C:\xampp84\apache\bin\httpd.exe -t` → `Syntax OK`, exit 0.
6. `C:\xampp84\apache\bin\httpd.exe -k restart` → failed, exit 2, no service named `Apache2.4`.
7. Stopped xampp84 `httpd.exe` PIDs 25044 and 32136, then started `C:\xampp84\apache\bin\httpd.exe` (PID 11800).
8. `curl.exe http://localhost/dashboard/phpinfo.php` (after restart).
9. With PATH rebuilt from the registry: `where.exe php`, `php -v`, `C:\xampp\php\php.exe -v`, `C:\xampp84\php\php.exe -v`.
10. `php artisan --version` with that same PATH.
11. `composer check-platform-reqs --no-ansi --no-interaction` with `COMPOSER_DISABLE_NETWORK=1`. Exit code printed as `COMPOSER_EXIT=0`.
12. Bootstrapped the application with `C:\xampp84\php\php.exe` and called `fputcsv()` once so the deprecation logger could be observed. No database statements were issued by that probe.

`composer update` was not run.

---

## 5. Verification results

These results were observed from the commands above. They are not inferred.

### PATH, Artisan, and Composer

`where.exe php` after the user PATH change:

1. `C:\xampp84\php\php.exe`
2. `C:\xampp\php\php.exe`

| Command | Observed result |
| --- | --- |
| `php -v` (PATH from updated registry) | PHP 8.4.27 (cli), built 20 October 2026, ZTS |
| `C:\xampp\php\php.exe -v` | PHP 8.2.12 (cli), unchanged |
| `C:\xampp84\php\php.exe -v` | PHP 8.4.27 (cli) |
| `php artisan --version` in the same 8.4.27 process | `Laravel Framework 12.64.0` |
| `composer check-platform-reqs` | Exit 0. `php 8.4.27 success`, `php-64bit 8.4.27 success`. Every required extension and `lib-pcre 10.44` reported success. Extension versions in the report were `8.4.27`. |

Composer’s own script is still `php "%~dp0composer.phar"`. It picks up 8.4.27 because `php` now resolves there. Already-open terminals keep their old PATH until they are opened again. New terminals, and Cursor terminals using `.vscode/settings.json`, get `C:\xampp84\php` first.

### Apache loaded configuration

After restart, phpinfo on `http://localhost/dashboard/phpinfo.php` showed:

| Item | After the edit |
| --- | --- |
| PHP Version | 8.4.27 |
| Server API | Apache 2.4 Handler |
| Loaded Configuration File | `C:\xampp84\php\php.ini` |
| Thread Safety | enabled |
| `PHPRC` and `$_SERVER['PHPRC']` | `C:/xampp84/php` |

The loaded ini stayed on the PHP 8.4 file. `PHPRC` now matches `PHPINIDir`.

### Deprecation logging

Application bootstrap on PHP 8.4.27 reported:

- `DEPRECATIONS_CHANNEL='single'`
- `DEPRECATIONS_TRACE=false`
- `storage/logs/laravel.log` grew from 9126409 bytes to 9126614 bytes

The appended line was:

`[2026-11-13 17:55:54] local.WARNING: fputcsv(): the $escape parameter must be provided as its default value will change in C:\Users\DipakKavathe\AppData\Local\Temp\php84-deprecation-probe.php on line 22`

That warning was produced by the probe, not by the book-demo export. It confirms the channel writes. The export code was not changed.

---

## 6. Remaining issues

Not changed in this pass, on purpose:

1. **Book-demo CSV export still omits `$escape`.** `app\Filament\Resources\BookDemoRequestResource\Pages\ListBookDemoRequests.php` lines 60 and 82. PHP 8.4.27 deprecates that call. It will now be written to `laravel.log` instead of being discarded. The default escape is still a backslash, so the file bytes are unchanged. Fixing the calls would be an application edit and was out of scope.
2. **Other stale Apache `SetEnv` values** in `httpd-xampp.conf` still point at the old tree: `MYSQL_HOME` (`\\xampp\\mysql\\bin`), `PHP_PEAR_SYSCONF_DIR` (`\\xampp\\php`), and `TMP` (`\\xampp\\tmp`). They were not part of the `PHPRC` / `PHPINIDir` correction. `PHPINIDir` was already `C:/xampp84/php`.
3. **Image optimizer binaries and FFmpeg** are still absent (`jpegoptim`, `pngquant`, `optipng`, `cwebp`, `gifsicle`, `svgo`, `ffmpeg`, `ffprobe`). This is not a PHP 8.4 runtime mismatch.
4. **OPcache** is still disabled in `C:\xampp84\php\php.ini`. That ini was not edited.
5. **`app\app\`** duplicate tree is still present and still not on the `App\` autoload path.
6. **Open terminals started before the PATH update** still have `C:\xampp\php` first until they are restarted. A new terminal is required before a bare `php` or `composer` in that window uses 8.4.27.

`LOG_DEPRECATIONS_CHANNEL=single` is for this testing period. Set it back to `null` when the deprecation noise in `laravel.log` is no longer useful. The backup value is in `.env.php84-20261113`.
