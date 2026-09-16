<?php

namespace Tests\Unit;

use App\Services\ApplicationCacheService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ApplicationCacheServiceTest extends TestCase
{
    public function test_clear_application_cache_flushes_default_store(): void
    {
        Cache::put('application-cache-probe', 'cached-value', 60);

        $this->assertTrue(Cache::has('application-cache-probe'));

        app(ApplicationCacheService::class)->clearApplicationCache();

        $this->assertFalse(Cache::has('application-cache-probe'));
    }
}
