<?php

namespace Tests\Support;

use RuntimeException;

/**
 * Prevents PHPUnit from targeting local, staging, or production data.
 */
final class IsolatedDatabaseGuard
{
    private const FORBIDDEN_DATABASE_NAMES = [
        'ledgergenie',
        'ledgergenie_laravel',
        'laravel',
        'production',
        'staging',
        'prod',
        'stg',
        'live',
    ];

    private const LOCAL_HOSTS = [
        '',
        '127.0.0.1',
        'localhost',
        '::1',
    ];

    /**
     * Validate PHPUnit process environment before Laravel boots.
     */
    public static function assertPhpunitEnvironment(
        ?string $appEnv,
        ?string $connection,
        ?string $database,
        ?string $host = ''
    ): void {
        if ($appEnv !== 'testing') {
            self::fail(
                "Database safeguard: APP_ENV must be 'testing' during PHPUnit (got [{$appEnv}]). Refusing to run."
            );
        }

        $connection = (string) $connection;
        $database = (string) $database;
        $driver = in_array($connection, ['sqlite', 'sqlite_testing'], true)
            ? 'sqlite'
            : $connection;

        if (! self::isIsolatedConnection($connection, $driver, $database, (string) $host)) {
            self::fail(
                "Database safeguard: tests must use sqlite_testing (:memory:) or a dedicated *_test database. ".
                "Current DB_CONNECTION={$connection} DB_DATABASE={$database}. Refusing to run."
            );
        }
    }

    /**
     * Validate the resolved Laravel connection before RefreshDatabase runs.
     */
    public static function assertResolvedConnection(
        string $environment,
        string $connection,
        string $driver,
        string $database,
        string $host
    ): void {
        if ($environment !== 'testing') {
            self::fail(
                "Database safeguard: application environment must be 'testing' (got [{$environment}]). Refusing to run."
            );
        }

        if (! self::isIsolatedConnection($connection, $driver, $database, $host)) {
            self::fail(
                "Database safeguard: refusing to run tests against [{$connection}] ".
                "driver [{$driver}] database [{$database}] host [{$host}]. ".
                'PHPUnit must use sqlite_testing (:memory:) or a dedicated *_test database on localhost. '.
                'Local, staging, and production databases are forbidden.'
            );
        }
    }

    public static function isIsolatedConnection(
        string $connection,
        string $driver,
        string $database,
        string $host
    ): bool {
        $connection = strtolower(trim($connection));
        $driver = strtolower(trim($driver));
        $database = trim($database);
        $host = strtolower(trim($host));

        if ($connection === 'sqlite_testing') {
            return $driver === '' || $driver === 'sqlite';
        }

        if (self::isForbiddenDatabaseName($database)) {
            return false;
        }

        if ($driver === 'sqlite' || $connection === 'sqlite') {
            return self::isIsolatedSqliteDatabase($database);
        }

        if (! in_array($driver, ['mysql', 'mariadb', 'pgsql', 'sqlsrv'], true)
            && ! in_array($connection, ['mysql', 'mariadb', 'pgsql', 'sqlsrv'], true)) {
            return false;
        }

        if (! in_array($host, self::LOCAL_HOSTS, true)) {
            return false;
        }

        return self::hasTestDatabaseSuffix($database);
    }

    private static function isIsolatedSqliteDatabase(string $database): bool
    {
        if ($database === ':memory:' || $database === '') {
            return true;
        }

        $basename = strtolower(basename(str_replace('\\', '/', $database)));

        if ($basename === 'database.sqlite') {
            return false;
        }

        return str_contains($basename, 'testing.sqlite')
            || str_contains($basename, '_test.sqlite')
            || str_contains($basename, '_testing.sqlite')
            || preg_match('/(^|[_\-])test([_\-]|$)/', $basename) === 1;
    }

    private static function hasTestDatabaseSuffix(string $database): bool
    {
        return (bool) preg_match('/(_test|_testing)$/i', $database);
    }

    private static function isForbiddenDatabaseName(string $database): bool
    {
        $name = strtolower(basename(str_replace('\\', '/', $database)));

        if ($name === ':memory:') {
            return false;
        }

        return in_array($name, self::FORBIDDEN_DATABASE_NAMES, true);
    }

    private static function fail(string $message): never
    {
        throw new RuntimeException($message);
    }
}
