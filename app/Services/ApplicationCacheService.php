<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

/**
 * Clears Laravel application cache entries from the configured default store.
 *
 * Implementation notes:
 * - Production uses CACHE_STORE=database with table `cache` (see config/cache.php).
 * - The `cache` table must be dedicated to this LedgerGenie application and must
 *   not be shared with another application on the same database server.
 * - Cache::flush() removes all rows from the configured default cache store/table.
 *   CACHE_PREFIX affects individual key names but does not limit flush scope.
 * - Does not clear sessions, jobs, failed_jobs, cache_locks, config/route/view
 *   caches, events, Filament caches, or run optimize:clear.
 */
class ApplicationCacheService
{
    public function clearApplicationCache(): void
    {
        Cache::flush();
    }
}
