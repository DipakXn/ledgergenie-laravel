<?php

require dirname(__DIR__).'/vendor/autoload.php';

use Tests\Support\IsolatedDatabaseGuard;

/*
|--------------------------------------------------------------------------
| Database safeguard (pre-boot)
|--------------------------------------------------------------------------
|
| Abort before Laravel boots if PHPUnit is not locked to an isolated test
| database. phpunit.xml must keep force="true" on DB_* and APP_ENV so
| local / staging / production credentials cannot leak in from the shell.
|
*/

$appEnv = $_ENV['APP_ENV'] ?? getenv('APP_ENV') ?: null;
$connection = $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: null;
$database = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: null;
$host = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: '';

try {
    IsolatedDatabaseGuard::assertPhpunitEnvironment(
        is_string($appEnv) ? $appEnv : null,
        is_string($connection) ? $connection : null,
        is_string($database) ? $database : null,
        is_string($host) ? $host : '',
    );
} catch (RuntimeException $e) {
    fwrite(STDERR, $e->getMessage().PHP_EOL);
    exit(1);
}
