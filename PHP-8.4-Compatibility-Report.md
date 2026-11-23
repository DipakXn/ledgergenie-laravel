# PHP 8.4.27 Compatibility Report

**Project:** LedgerGenie Laravel (`C:\xampp84\htdocs\ledgergenie-laravel`)
**Audit date:** 13 November 2026
**Target runtime:** PHP 8.4.27 (ZTS, x64), XAMPP at `C:\xampp84`
**Scope:** Read-only. No packages were installed or upgraded, `composer.json` and `composer.lock` were not changed, and no migrations or database records were modified.

**Final status: Compatible with Minor Fixes**

The application boots on PHP 8.4.27, every locked Composer package accepts that version, and the MySQL/MariaDB connection works through PDO. One application call site triggers a confirmed PHP 8.4 deprecation. The shell `php` command on this machine is still PHP 8.2.12, so day-to-day commands must use the XAMPP 8.4 binary.

---

## 1. Executive Summary

Laravel 12.64.0, Filament 5.0.0, and Livewire 4.3.3 are installed and declare PHP constraints that include 8.4. Composer reports no platform failures and no package that blocks PHP 8.4.27. `php artisan about`, run with `C:\xampp84\php\php.exe`, loaded the framework, cached routes, cached views, Filament, and Livewire on PHP 8.4.27.

A token scan of 378 application, route, config, database, bootstrap, test, and resource PHP files found no removed functions, no implicitly nullable parameters, and no non-canonical casts. The only application hit is `fputcsv()` without an explicit `$escape` argument in the book-demo CSV export. On this PHP build that call emits `E_DEPRECATED`. The current default is still a backslash, so export bytes have not changed yet. Laravel sends deprecations to the `null` log channel, so the export does not fatal.

The database in `.env` answered through `pdo_mysql` / mysqlnd 8.4.27. The server is MariaDB 10.11.16. The session `sql_mode` and `utf8mb4_unicode_ci` collation that Laravel applies were accepted. No rows were written.

| Result | Count |
| --- | --- |
| Critical defects | 0 |
| High issues | 1 (environment PATH, not application code) |
| Medium issues | 1 (confirmed `fputcsv` deprecation) |
| Low issues | 5 |
| Locked packages whose PHP constraint rejects 8.4.27 | 0 of 161 |

---

## 2. Current Environment Details

### PHP binary that matches this XAMPP install

Confirmed by running `C:\xampp84\php\php.exe`.

| Item | Value |
| --- | --- |
| Version | PHP 8.4.27 (build date reported by the binary: 20 October 2026) |
| SAPI used for this audit | CLI |
| Thread safety | ZTS (`PHP_ZTS` is boolean `true`; PHP 8.4 changed this constant from int to bool) |
| `PHP_DEBUG` | boolean `false` |
| Architecture | 64-bit, Windows |
| Loaded ini | `C:\xampp84\php\php.ini` |
| Zend engine | 4.4.27 |
| OpenSSL | OpenSSL 3.0.22 (25 August 2026) |
| cURL | 8.23.0, OpenSSL/3.0.22 |
| mysqlnd | 8.4.27 |
| PCRE | lib-pcre 10.44 (Composer platform check) |
| ICU / intl | 77.1 |
| GD | bundled, 2.1.0 compatible |
| Memory limit | 512M |
| `max_execution_time` | 3600 |
| `error_reporting` | `E_ALL & ~E_DEPRECATED & ~E_STRICT` (`C:\xampp84\php\php.ini` line 485) |
| `display_errors` | On (line 502). Laravel turns display off after boot outside the testing environment. |
| `date.timezone` | `Europe/Berlin` (line 1872). The application then sets `Asia/Kolkata`. |
| OPcache | Not loaded (`[Zend Modules]` is empty; `opcache.enable` is commented out) |

Apache is configured to load this same build:

- `C:\xampp84\apache\conf\extra\httpd-xampp.conf` lines 17–20 load `C:/xampp84/php/php8ts.dll` and `php8apache2_4.dll`.
- Lines 40–42 set `PHPINIDir "C:/xampp84/php"`.

No HTTP response was received from `http://localhost/ledgergenie-laravel/public/` during this audit, so the Apache SAPI was not exercised. CLI boot was.

### Other PHP on PATH

Confirmed: `Get-Command php` resolves to `C:\xampp\php\php.exe`, which prints **PHP 8.2.12** (24 October 2023). `composer.bat` calls bare `php`, so Composer launched from a normal terminal also runs on 8.2.12 unless `C:\xampp84\php` is placed first.

`php artisan about` under the 8.4 binary reported Composer 2.10.3 and `composer-runtime-api` 2.2.2.

### Application runtime reported by Artisan on PHP 8.4.27

| Setting | Value |
| --- | --- |
| Application | LedgerGenie |
| Laravel | 12.64.0 |
| Environment | `local` |
| Debug | enabled |
| URL | `http://localhost` |
| Timezone after boot | `Asia/Kolkata` |
| Cache | file |
| Session | file |
| Queue | database |
| Database | mysql |
| Mail | `dynamic_smtp` |
| Broadcast | log |
| Maintenance | off |
| Filament | v5.0.0, packages and panel components cached |
| Livewire | v4.3.3 |
| Config cache | not cached |
| Events, routes, views | cached, and those caches loaded on PHP 8.4.27 |

`.env` (secrets omitted): `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=ledgergenie`, `LOG_DEPRECATIONS_CHANNEL=null`.

---

## 3. Laravel Framework Compatibility

**Confirmed compatible.** This is not inferred from the major version alone. The installed source was inspected.

| Check | Evidence |
| --- | --- |
| Installed version | `vendor\laravel\framework\src\Illuminate\Foundation\Application.php` line 48: `const VERSION = '12.64.0'` |
| Constraint | `composer.lock` requires `"php": "^8.2"` for `laravel/framework`. Composer Semver accepts 8.4.27. |
| PHP 8.4 PDO connection | `vendor\laravel\framework\src\Illuminate\Database\Connectors\Connector.php` lines 65–67 call `PDO::connect()` when `PHP_VERSION >= 8.4.0`, and `new PDO()` on older versions. `PDO::connect` exists on this binary. |
| Boolean PDO attributes | The same class, lines 19–25, sets `PDO::ATTR_EMULATE_PREPARES` to boolean `false`. PHP 8.4 treats `ATTR_EMULATE_PREPARES`, `ATTR_AUTOCOMMIT`, and `PDO::MYSQL_ATTR_DIRECT_QUERY` as boolean attributes. A live connection returned `emulate_prepares` as boolean `false`. |
| Lost-connection handling | `LostConnectionDetector.php` matches both the older “server has gone away” text and, at line 60, “The client was disconnected by the server because of inactivity”, which is the MySQL 8.0.24+ / MariaDB wait-timeout message mysqlnd now reports as error 4031 instead of 2006. |
| Deprecation handling | `HandleExceptions.php` line 47 sets `error_reporting(-1)` during boot, then `handleDeprecationError()` (line 89) logs deprecations instead of throwing. With `LOG_DEPRECATIONS_CHANNEL=null`, they are discarded. |
| Polyfills | The framework requires `symfony/polyfill-php83`, `polyfill-php84`, and `polyfill-php85`. On 8.4 the 8.4 polyfill does not have to emulate the runtime. |

`php artisan --version` and `php artisan about` both completed on `C:\xampp84\php\php.exe` and printed PHP 8.4.27 / Laravel 12.64.0.

Service providers registered in `bootstrap\providers.php`:

- `App\Providers\AppServiceProvider`
- `App\Providers\MailServiceProvider`
- `App\Providers\Filament\AdminPanelProvider`

Global middleware in `bootstrap\app.php` lines 13–18: `EnsureTrailingSlash`, plus web middleware `TrackVisitor` and `SetPerformanceCacheHeaders`. Filament panel middleware in `AdminPanelProvider.php` lines 76–89 uses the Filament 5 / Laravel 12 stack (`AuthenticateSession`, `VerifyCsrfToken`, and the Filament dispatch middleware). No provider or middleware uses removed PHP APIs.

---

## 4. Composer Dependency Compatibility

### Platform configuration

`composer.json` line 9 requires `"php": "^8.2"`. There is no `config.platform.php` override, so Composer evaluates the real interpreter.

`composer.lock` lines 11677–11681:

- `platform.php`: `^8.2`
- `platform-dev`: empty
- `plugin-api-version`: `2.6.0`

Commands run with `C:\xampp84\php\php.exe` and network disabled:

- `composer check-platform-reqs`: **php 8.4.27 success**, **php-64bit success**, and every required extension success (see section 6).
- `composer prohibits php 8.4.27`: “There is no installed package depending on php in versions not matching 8.4.27.”

A separate check loaded Composer’s Semver library and tested all **161** locked production and development packages against version `8.4.27`. **PHP constraint failures: 0.** No dependency conflict with PHP 8.4.27 was found.

### Direct requirements

| Package | Locked version | PHP constraint | 8.4.27 |
| --- | --- | --- | --- |
| `laravel/framework` | v12.64.0 | `^8.2` | Satisfied |
| `filament/filament` | v5.0.0 | `^8.2` | Satisfied |
| `filament/spatie-laravel-media-library-plugin` | v5.0.0 | `^8.2` | Satisfied |
| `leandrocfe/filament-apex-charts` | 5.1.3 | `^8.2` | Satisfied |
| `spatie/laravel-medialibrary` | 11.23.0 | `^8.2` | Satisfied |
| `spatie/laravel-sitemap` | 8.0.0 | `^8.2\|\|^8.3\|\|^8.4\|\|^8.5` | Satisfied (8.4 is explicit) |
| `giggsey/libphonenumber-for-php` | 9.0.35 | `^8.1` | Satisfied |
| `laravel/tinker` | v2.11.1 | `^7.2.5\|^8.0` | Satisfied |
| `phpunit/phpunit` (dev) | 11.5.56 | `>=8.2` | Satisfied |
| `nunomaduro/collision` (dev) | v8.9.5 | `^8.2.0` | Satisfied |
| `laravel/pint` (dev) | v1.29.3 | `^8.2.0` | Satisfied |
| `laravel/pail` (dev) | v1.2.7 | `^8.2` | Satisfied |
| `fakerphp/faker` (dev) | v1.24.1 | `^7.4 \|\| ^8.0` | Satisfied |
| `mockery/mockery` (dev) | 1.6.12 | `>=7.3` | Satisfied |
| `laravel/sail` (dev) | v1.63.0 | `^8.0` | Satisfied |

### Important transitive packages

| Package | Locked version | PHP constraint | 8.4.27 |
| --- | --- | --- | --- |
| `livewire/livewire` | v4.3.3 | `^8.1` | Satisfied |
| `nesbot/carbon` | 3.13.1 | `^8.1` | Satisfied |
| `symfony/http-foundation` | v7.4.14 | `>=8.2` | Satisfied |
| `guzzlehttp/guzzle` | 7.15.1 | (lock constraint accepts 8.4; platform check passed) | Satisfied |
| `league/flysystem` | 3.35.2 | (platform check passed) | Satisfied |
| `spatie/image` | 3.9.5 | `^8.2` | Satisfied |
| `monolog/monolog` | 3.10.0 | `>=8.1` | Satisfied |
| `filament/support` | v5.0.0 | `^8.2` | Satisfied |
| `blade-ui-kit/blade-heroicons` | 2.7.0 | (platform check passed) | Satisfied |

`spatie/laravel-sitemap` is the only direct package that lists `^8.4` as its own alternative rather than a caret that merely happens to include 8.4. The others include 8.4 because `^8.1` / `^8.2` means `>=` that minor and `<9.0`.

No upgrade is required to run this lock file on PHP 8.4.27.

---

## 5. PHP Deprecated Features and Breaking Changes

The checklist below is the PHP 8.4 migration guide (incompatible changes, deprecations, and extensions moved to PECL), applied to this tree. “Application code” means `app/`, `routes/`, `database/`, `bootstrap/`, `config/`, `tests/`, and `resources/`.

### Confirmed on this runtime

**`fputcsv()` `$escape` default is deprecated.** Reflection on PHP 8.4.27 shows the signature default is still `"\\"`. Calling `fputcsv()` with only the stream and fields emits:

`fputcsv(): the $escape parameter must be provided as its default value will change`

A sample write of `beta\gamma` still used backslash escaping, so output has not changed on 8.4.27. The deprecation is the compatibility defect. Call sites are in section 7.

**`E_STRICT` the constant is deprecated.** Reading `E_STRICT` in userland on this binary emits `Constant E_STRICT is deprecated` and the value is still `2048`. The level itself was removed from the engine. `php.ini` line 485 still contains `~E_STRICT`. Raising `error_reporting` to `E_ALL` at startup did **not** print a warning, so the ini parser is not currently noisy. Userland use of the constant would be.

**`PHP_ZTS` and `PHP_DEBUG` are booleans.** Confirmed: `true` and `false`, not `1` and `0`. No application code compares these constants. A strict `=== 1` check would now be false. None was found.

**`utf8_encode()` still exists** and remains the PHP 8.2 deprecation. It is not removed in 8.4. Monolog 3.10.0 only calls it if `mb_convert_encoding` is missing (`vendor\monolog\monolog\src\Monolog\Utils.php` lines 184–186). `ext-mbstring` is loaded, so that fallback does not run.

### Checked in application code and not found

| PHP 8.4 change | Application result |
| --- | --- |
| Implicitly nullable parameters (`function foo(Type $a = null)`) | None. Typed null defaults already use `?` or `mixed`. |
| Required parameter after an optional parameter | None. |
| `exit()` / `die()` type errors from non-integer status | No invalid calls found. |
| Raising `0` to a negative power (`**` or `pow()`) | No matches. |
| Class named `_` | None. |
| `trigger_error(..., E_USER_ERROR)` | None. |
| Non-canonical casts `(integer)`, `(boolean)`, `(double)`, `(binary)`, `(real)` | None. |
| `${var}` interpolation | None. |
| `CURLOPT_BINARYTRANSFER` | None in application code. None in vendor PHP sources outside tests. |
| Removed mysqli constants (`MYSQLI_SET_CHARSET_DIR`, `MYSQLI_STMT_ATTR_PREFETCH_ROWS`, `MYSQLI_CURSOR_TYPE_FOR_UPDATE`, `MYSQLI_CURSOR_TYPE_SCROLLABLE`, `MYSQLI_TYPE_INTERVAL`) | None in application or vendor sources. The app uses PDO. |
| `mysqli_ping`, `mysqli_kill`, `mysqli_refresh` | None. |
| `xml_set_object()` and string xml handlers | None. |
| `lcg_value()` | None. |
| `session_set_save_handler()` with more than two arguments | None. The session driver is `file` through Laravel. |
| `utf8_encode` / `utf8_decode` / `strftime` / `create_function` / `each` / `mysql_*` / `FILTER_SANITIZE_STRING` | None in application code. `strftime` strings in chart widgets are SQLite SQL, not the PHP function. |
| IMAP, OCI8, PDO_OCI, PSpell (removed from PHP 8.4 core) | Extensions not loaded and not referenced. |
| PCRE2 10.44 treating `{,3}` as a quantifier | No `{,n}` quantifiers in `app/`, `routes/`, `config/`, or `resources/`. |
| `DOMImplementation::getFeature()` removal | Not used. |
| GMP class is now final | The application does not extend `GMP`. |
| Readonly property indirect modification inside `__clone()` | No custom `__clone` on readonly properties found by the token scan. |

### Vendor symbol scan

A source search of `vendor/**/*.php`, excluding tests, for the removed or deprecated symbols above hit one file: Monolog’s guarded `utf8_encode` fallback, which this environment does not call.

### Deprecations that are easy to miss

PHP 8.4 deprecates omitting `$escape` on `fputcsv`, `fgetcsv`, `str_getcsv`, and the matching `SplFileObject` methods. Only the two application `fputcsv` calls qualify. Argument commas inside the field arrays were not counted as extra parameters.

`php.ini` sets `session.use_only_cookies=1` (line 1333) and `session.use_trans_sid=0` (line 1427). Those are the historical defaults. PHP 8.4 deprecates *changing* `session.use_only_cookies`, `session.use_trans_sid`, and related SID settings. Startup with `error_reporting=E_ALL` produced no session deprecation. `session.sid_length` is not overridden.

---

## 6. PHP Extension Requirements

### Required by locked packages, verified loaded

`composer check-platform-reqs` on PHP 8.4.27:

| Extension | Result |
| --- | --- |
| ctype, dom, exif, fileinfo, filter, hash, iconv, intl, json, libxml, mbstring, openssl, pcre, phar, session, tokenizer, xml, xmlreader, xmlwriter, zip, zlib | success |

The lock file’s hard `ext-*` requirements (production and dev) are the same set. All are loaded. `ext-mbstring` and `ext-ctype` are also satisfied by Symfony polyfills if the extension were absent; here the real extensions are present.

Laravel’s own hard requirements (`ext-ctype`, `ext-filter`, `ext-hash`, `ext-mbstring`, `ext-openssl`, `ext-session`, `ext-tokenizer`) are covered.

### Required by this application even when Composer only “suggests” them

| Extension | State | Why it matters |
| --- | --- | --- |
| `pdo`, `pdo_mysql`, `mysqlnd`, `mysqli` | Loaded | `.env` uses `mysql`. A PDO connection succeeded. |
| `gd` | Loaded | `config\media-library.php` line 137 defaults `image_driver` to `gd`. `IMAGE_DRIVER` is not set in `.env`. |
| `curl` | Loaded | HTTP client / API calls. |
| `bcmath` | Loaded | Suggested by several libraries; present. |
| `ftp` | Loaded | Not used by the current filesystem disk (`local`). |
| `zip` | Loaded | Required by locked packages. |
| `openssl` | Loaded | `config\app.php` line 98 uses cipher `AES-256-CBC`. |

### Not loaded, and not required for the current drivers

| Extension | Assessment |
| --- | --- |
| `redis` | Suggested by Laravel for the Redis cache and queue drivers. Cache is `file`, session is `file`, queue is `database`. No `Redis::` usage under `app/`. |
| `pcntl`, `posix` | Not available on this Windows build. Laravel suggests them for queue-worker signals. The database queue driver still runs; graceful signal handling is a Windows limitation, not a PHP 8.4 regression. |
| `imagick` | Optional alternative to GD. GD is the configured driver. |
| `apcu`, `memcached`, `soap`, `pgsql`, `sqlsrv`, `imap`, `sodium` | Not loaded and not selected by current config. Encryption does not depend on sodium while the cipher stays `AES-256-CBC`. |
| OPcache | Not enabled. This does not block compatibility. It does leave the Apache worker without bytecode cache. |

`spatie/image` 3.9.5 hard-requires `ext-exif`, `ext-json`, and `ext-mbstring` (all loaded). `ext-gd` is a dev requirement of that package; this app still needs GD at runtime because the media driver is `gd`, and GD is installed.

---

## 7. Custom Code Compatibility Findings

Tokenizer scan: **378 PHP files**. Findings inside the autoloaded tree: **2**, both the same deprecation.

### Confirmed: CSV export omits `$escape`

`app\Filament\Resources\BookDemoRequestResource\Pages\ListBookDemoRequests.php`

- Line 60: header `fputcsv($file, [ ... ])` with 2 arguments.
- Line 82: row `fputcsv($file, [ ... ])` with 2 arguments.

Both run when an admin uses **Export to CSV** on book-demo requests. PHP 8.4.27 emits `E_DEPRECATED` for each call. Laravel records that on the deprecations channel, which `.env` line 21 sets to `null`, so the request should still return the file. When the default later changes from `"\\"` to `""`, fields that contain backslashes will be encoded differently. Passing the argument explicitly keeps today’s behavior:

```php
fputcsv($file, $columns, ',', '"', '\\');
```

Use `''` only if the intended future behavior is “no proprietary escape”.

No `fgetcsv()` or `str_getcsv()` calls were found in application code.

### Confirmed clean areas

- Nullable parameters in application code use `?Type` or `mixed`. Examples that were inspected and are valid on 8.4: `app\Helpers\settings.php` line 11, `app\Http\Controllers\PageController.php` line 14, `app\Services\Seo\SeoService.php` line 17, `app\Traits\HasStandardMediaConversions.php` line 20.
- `app\Services\TrailingSlashUrlGenerator.php` line 19 overrides `format($root, $path, $route = null)`. The parent method in `UrlGenerator.php` line 659 has the same untyped signature, so there is no signature mismatch.
- `tests\TestCase.php` lines 48–59 override `prepareUrlForRequest($uri)` without a conflicting typed signature.
- `app\Http\Middleware\TrackVisitor.php` line 49 uses `md5()` as a cache key, not as password storage. `md5` is not removed or deprecated in PHP 8.4.
- `app\Providers\AppServiceProvider.php` line 40 calls `date_default_timezone_set(config('app.timezone'))`. That function is valid. `artisan about` showed `Asia/Kolkata` after boot.

### Not a PHP 8.4 defect

`app\app\` exists and contains copies such as `app\app\Http\Middleware\TrackVisitor.php`, which declare `namespace App\Http\Middleware`. Composer maps `App\` to `app\`, so the autoloaded file is `app\Http\Middleware\TrackVisitor.php`. The nested copies are not the classes PHP loads. They do not change PHP 8.4 behavior. They can be edited by mistake.

The PHPUnit suite was not executed. `phpunit.xml` pins tests to `sqlite_testing` / `:memory:`, which is a separate question from PHP 8.4 syntax. PHPUnit 11.5.56 accepts PHP 8.4.

---

## 8. Database and Configuration Compatibility

### Connection test (read-only)

Using `C:\xampp84\php\php.exe`, PDO connected to `127.0.0.1:3306` / database `ledgergenie` with `PDO::ATTR_ERRMODE_EXCEPTION` and `PDO::ATTR_EMULATE_PREPARES => false`.

| Attribute | Result |
| --- | --- |
| `SELECT VERSION()` | `10.11.16-MariaDB` |
| `@@version_comment` | MariaDB Server |
| Server character set | `utf8mb4` |
| Server collation | `utf8mb4_general_ci` |
| Global `sql_mode` seen before Laravel’s session setup | `NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION` |
| PDO client | mysqlnd 8.4.27 |
| `PDO::ATTR_SERVER_VERSION` | `10.11.16-MariaDB` |
| `PDO::MYSQL_ATTR_SSL_CA` | Constant is defined. No PHP 8.4 deprecation is attached to it. PHP 8.5 is the release that moves these constants onto `Pdo\Mysql`. |

`config\database.php` lines 58–76 configure the mysql connection with `utf8mb4` / `utf8mb4_unicode_ci` and, when `pdo_mysql` is loaded, `PDO::MYSQL_ATTR_SSL_CA`. `MYSQL_ATTR_SSL_CA` is not set in the environment, so the option array is empty after `array_filter`. That is valid.

### Laravel’s session setup, verified without writing rows

`MySqlConnector::getSqlMode()` (`MySqlConnector.php` lines 146–152) uses the MySQL 8.0.11+ mode list when `version_compare($version, '8.0.11', '>=')`. On this binary, `version_compare('10.11.16-MariaDB', '8.0.11', '>=')` is true, so Laravel selects:

`ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION`

That string deliberately omits `NO_AUTO_CREATE_USER`, which MariaDB 10.11 rejects. A **session-only** `SET SESSION sql_mode` and `SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'` were accepted, then read back:

- `@@SESSION.sql_mode` matched the Laravel 8.0.11+ list
- `@@character_set_connection` = `utf8mb4`
- `@@collation_connection` = `utf8mb4_unicode_ci`

The connection was closed after the read. No table data was updated. The server default collation remains `utf8mb4_general_ci`; the Laravel connection collation overrides it per session. That difference is pre-existing and is not a PHP 8.4 failure.

`sqlite` and `sqlite_testing` (`config\database.php` lines 34–56) need `pdo_sqlite`, which is loaded. Tests force `sqlite_testing` in `phpunit.xml` lines 21–28.

pgsql and sqlsrv connections are defined and unused. Their drivers are not installed. That matters only if `DB_CONNECTION` is changed.

### Other configuration

| Item | PHP 8.4 impact |
| --- | --- |
| Cipher `AES-256-CBC` | Supported via OpenSSL 3.0.22. |
| Deprecation channel `null` | Deprecations do not crash requests and do not appear in `laravel.log`. |
| `config\app.php` timezone `Asia/Kolkata` vs ini `Europe/Berlin` | Overridden in `AppServiceProvider::boot()`. Confirmed by `artisan about`. |
| Redis client default `phpredis` in `config\database.php` line 159 | Unused while cache, session, and queue stay off Redis. Switching drivers without `ext-redis` would fail. |
| Media optimizers in `config\media-library.php` lines 90–117 | `jpegoptim`, `pngquant`, `optipng`, `cwebp`, `gifsicle`, and `svgo` are not on PATH. |
| FFmpeg | `config\media-library.php` lines 139–140 default to `/usr/bin/ffmpeg` and `/usr/bin/ffprobe`. Neither binary was found. Video conversions will fail until Windows paths are configured. Image GD conversions do not need FFmpeg. |
| Apache `SetEnv` | `httpd-xampp.conf` lines 7–11 still point `MYSQL_HOME`, `PHPRC`, `PHP_PEAR_SYSCONF_DIR`, and `TMP` at `\xampp\...` (the PHP 8.2 tree). `PHPINIDir` points at `C:/xampp84/php` and takes precedence for the module. This is a latent misconfiguration, not a demonstrated boot failure. CLI temp directory is the user temp folder, not `C:\xampp\tmp`. |

---

## 9. Issues Categorized

### Critical

None. The framework boots, Composer’s platform check passes, and PDO connects.

### High

1. **Confirmed environment mismatch: the `php` on PATH is 8.2.12.**
   - Binary: `C:\xampp\php\php.exe`
   - Target: `C:\xampp84\php\php.exe` (8.4.27)
   - `C:\Users\DipakKavathe\composer\composer.bat` invokes `php` with no path, so a normal `composer` or `php artisan` session does not use 8.4.
   - This does not make the code incompatible with 8.4. It means local commands can validate the wrong runtime. Apache is configured for the 8.4 module, but that SAPI was not answering HTTP during the audit.

### Medium

1. **Confirmed: `fputcsv()` deprecation in the book-demo export.**
   - `app\Filament\Resources\BookDemoRequestResource\Pages\ListBookDemoRequests.php` lines 60 and 82.
   - Reproduced on PHP 8.4.27. Current default remains `"\\"`, so files generated today still use backslash escaping.
   - Effect is a deprecation, not an exception, because `HandleExceptions` does not throw on `E_DEPRECATED` and the deprecations channel is `null`.

### Low

1. **Confirmed observability gap.** `config\logging.php` lines 34–37 and `.env` line 21 send deprecations to `null`. PHP 8.4 notices from the export, or from future vendor code, will not show up in `storage\logs\laravel.log`.
2. **Confirmed ini leftover.** `C:\xampp84\php\php.ini` line 485 references `E_STRICT`. No startup warning was observed. The constant is deprecated if application code reads it. Application code does not.
3. **Potential: stale Apache `SetEnv` paths** in `httpd-xampp.conf` lines 7–11 point at `\xampp\...` while this stack lives in `C:\xampp84`. `PHPINIDir` is correct. Not observed as a failed request because HTTP did not respond.
4. **Confirmed missing external binaries, not missing PHP extensions.** Image optimizers and FFmpeg are absent. GD is present, so GD image work can run; optimizer and video steps cannot. Independent of the PHP 8.4 language changes.
5. **Confirmed unused duplicate tree** at `app\app\`. It is outside the `App\` autoload path. Not loaded on PHP 8.4.

### Explicitly checked and not issues

- Implicit nullable types, removed functions, and removed mysqli/cURL constants in application code.
- Composer dependency conflicts on PHP 8.4.27.
- Laravel 12 `PDO::connect()` branch and boolean `ATTR_EMULATE_PREPARES`.
- MariaDB 10.11 session `sql_mode` and `utf8mb4_unicode_ci`.
- Cached routes, views, and events loading under `artisan about` on 8.4.27.
- `ext-redis` / `ext-pcntl` absence for the drivers actually configured.

---

## 10. Recommended Fixes and Upgrade Plan

No code or package changes were applied. Do these only after you choose to act.

### Now, before treating PHP 8.4.27 as the daily runtime

1. Run Artisan, PHPUnit, and Composer with the 8.4 binary:
   `C:\xampp84\php\php.exe artisan ...`
   For Composer: `C:\xampp84\php\php.exe C:\Users\DipakKavathe\composer\composer.phar ...`
   Put `C:\xampp84\php` ahead of `C:\xampp\php` on PATH if both XAMPP trees must stay installed.
2. In `ListBookDemoRequests.php` lines 60 and 82, pass the escape argument. Use `'\\'` to preserve current CSV bytes.
3. Temporarily set `LOG_DEPRECATIONS_CHANNEL=single` in a staging copy and click through admin export, media upload, login, and the public forms. Put it back to `null` if you do not want the noise in production. This is how vendor deprecations become visible; the code scan cannot see dynamic calls.
4. Confirm Apache is serving this project with 8.4 (phpinfo or `X-Powered-By` only on a private vhost). This audit did not get an HTTP response from localhost. While doing that, correct the `SetEnv` paths in `httpd-xampp.conf` lines 7–11 so `PHPRC`, `MYSQL_HOME`, and `TMP` point at `C:/xampp84/...` rather than `\xampp\...`.

### Not required for PHP 8.4.27

- No `composer update` and no framework upgrade. The lock file already satisfies 8.4.27.
- Do not change `PDO::MYSQL_ATTR_SSL_CA` for 8.4. Revisit it only on a future PHP 8.5 move, when those constants move to `Pdo\Mysql`.
- Do not enable `ext-redis` unless a Redis driver is actually selected.

### Optional, separate from the PHP upgrade

- Enable OPcache in `C:\xampp84\php\php.ini` for the Apache module after the site is confirmed on 8.4.
- Install the Spatie optimizer binaries, or clear `image_optimizers`, if uploads should optimize images on Windows.
- Set `FFMPEG_PATH` and `FFPROBE_PATH` if video media is in use.
- Delete or quarantine `app\app\` after confirming nothing includes those files, so the live classes under `app\` stay the only copies.
- Run `C:\xampp84\php\php.exe artisan test` when you want suite-level evidence. That command is confined to `sqlite_testing` by `phpunit.xml`. It was not run for this report.

---

## 11. Final Compatibility Assessment

**Compatible with Minor Fixes**

On PHP 8.4.27 this project’s framework, locked dependencies, required extensions, service providers, middleware, and MariaDB PDO connection are compatible. The conclusion is based on the installed Laravel 12.64.0 sources (including the PHP 8.4 `PDO::connect()` branch), Composer’s platform check, a token scan of the application tree, and a live PDO session against MariaDB 10.11.16.

The minor fix is the book-demo `fputcsv()` calls, which deprecate on 8.4.27 and will change escaping behavior in a later default change. The high-priority operational fix is to stop using the PHP 8.2.12 binary that is currently first on PATH.

Nothing found in this audit makes the codebase unable to run on PHP 8.4.27.
