<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Tests\Support\IsolatedDatabaseGuard;

class IsolatedDatabaseGuardTest extends TestCase
{
    public function test_allows_sqlite_testing_connection(): void
    {
        IsolatedDatabaseGuard::assertPhpunitEnvironment('testing', 'sqlite_testing', ':memory:');
        IsolatedDatabaseGuard::assertResolvedConnection('testing', 'sqlite_testing', 'sqlite', ':memory:', '');

        $this->assertTrue(true);
    }

    public function test_allows_sqlite_memory_and_test_file(): void
    {
        $this->assertTrue(IsolatedDatabaseGuard::isIsolatedConnection('sqlite', 'sqlite', ':memory:', ''));
        $this->assertTrue(IsolatedDatabaseGuard::isIsolatedConnection('sqlite', 'sqlite', 'database/testing.sqlite', ''));
        $this->assertTrue(IsolatedDatabaseGuard::isIsolatedConnection('mysql', 'mysql', 'ledgergenie_test', '127.0.0.1'));
        $this->assertTrue(IsolatedDatabaseGuard::isIsolatedConnection('mysql', 'mysql', 'ledgergenie_testing', 'localhost'));
    }

    public function test_rejects_application_sqlite_file(): void
    {
        $this->assertFalse(IsolatedDatabaseGuard::isIsolatedConnection('sqlite', 'sqlite', 'database/database.sqlite', ''));
    }

    public function test_rejects_local_app_mysql_database(): void
    {
        $this->assertFalse(IsolatedDatabaseGuard::isIsolatedConnection('mysql', 'mysql', 'ledgergenie', '127.0.0.1'));
    }

    public function test_rejects_staging_and_production_names_and_remote_hosts(): void
    {
        $this->assertFalse(IsolatedDatabaseGuard::isIsolatedConnection('mysql', 'mysql', 'staging', '127.0.0.1'));
        $this->assertFalse(IsolatedDatabaseGuard::isIsolatedConnection('mysql', 'mysql', 'production', '127.0.0.1'));
        $this->assertFalse(IsolatedDatabaseGuard::isIsolatedConnection('mysql', 'mysql', 'ledgergenie_test', 'stg.ledgergenie.ai'));
        $this->assertFalse(IsolatedDatabaseGuard::isIsolatedConnection('mysql', 'mysql', 'ledgergenie_test', 'ledgergenie.ai'));
    }

    public function test_bootstrap_guard_rejects_non_testing_env(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("APP_ENV must be 'testing'");

        IsolatedDatabaseGuard::assertPhpunitEnvironment('local', 'sqlite_testing', ':memory:');
    }

    public function test_resolved_guard_rejects_production_environment(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("environment must be 'testing'");

        IsolatedDatabaseGuard::assertResolvedConnection('production', 'sqlite_testing', 'sqlite', ':memory:', '');
    }

    public function test_resolved_guard_rejects_application_database(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('refusing to run tests');

        IsolatedDatabaseGuard::assertResolvedConnection('testing', 'mysql', 'mysql', 'ledgergenie', '127.0.0.1');
    }
}
