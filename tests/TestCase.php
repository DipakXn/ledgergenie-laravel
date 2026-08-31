<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Tests\Support\IsolatedDatabaseGuard;

abstract class TestCase extends BaseTestCase
{
    /**
     * Abort before RefreshDatabase / migrations if this process is not on an isolated test DB.
     *
     * @return array
     */
    protected function setUpTraits()
    {
        $this->guardIsolatedTestDatabase();

        return parent::setUpTraits();
    }

    /**
     * Ensure Feature/Unit tests never target local, staging, or production data.
     */
    protected function guardIsolatedTestDatabase(): void
    {
        if (! $this->app) {
            throw new \RuntimeException(
                'Database safeguard: application is not booted; refusing to run tests.'
            );
        }

        $connection = (string) config('database.default');
        $config = config("database.connections.{$connection}", []);

        IsolatedDatabaseGuard::assertResolvedConnection(
            (string) app()->environment(),
            $connection,
            (string) ($config['driver'] ?? ''),
            (string) ($config['database'] ?? ''),
            (string) ($config['host'] ?? ''),
        );
    }

    /**
     * Prepare the URL for a request, preserving trailing slashes if present.
     */
    protected function prepareUrlForRequest($uri)
    {
        $uriString = $uri instanceof \Illuminate\Support\Uri ? $uri->value() : (string) $uri;
        $hasTrailingSlash = str_ends_with($uriString, '/') && $uriString !== '/';

        $prepared = parent::prepareUrlForRequest($uri);

        if ($hasTrailingSlash && ! str_ends_with($prepared, '/')) {
            $prepared .= '/';
        }

        return $prepared;
    }
}
