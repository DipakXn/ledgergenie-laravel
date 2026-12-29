<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageCacheManagement;
use App\Models\MaintenanceActionLog;
use App\Models\User;
use App\Services\ApplicationCacheService;
use App\Services\Maintenance\CompiledViewsService;
use App\Services\Maintenance\ConfigCacheService;
use App\Services\Maintenance\RouteCacheService;
use App\Services\Sitemap\SitemapService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class ManageCacheManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_render_cache_management_page_with_status(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(ManageCacheManagement::class)
            ->assertSuccessful()
            ->assertSee('Cache status')
            ->assertSee(config('cache.default'));
    }

    public function test_author_cannot_access_cache_management_page(): void
    {
        $author = User::factory()->author()->create();

        Livewire::actingAs($author)
            ->test(ManageCacheManagement::class)
            ->assertForbidden();
    }

    public function test_administrator_can_clear_sitemap_cache_via_confirmed_action(): void
    {
        Cache::put('sitemap-probe', 'value', 3600);

        $this->mock(SitemapService::class, function ($mock): void {
            $mock->shouldReceive('flushCache')->once();
        });

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->callAction('clearSitemapCache')
            ->assertNotified('Sitemap cache cleared successfully');

        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => MaintenanceActionLog::ACTION_SITEMAP_CACHE,
            'user_id' => $user->id,
        ]);
    }

    public function test_administrator_can_clear_route_cache_when_framework_paths_are_writable(): void
    {
        $this->mock(RouteCacheService::class, function ($mock): void {
            $mock->shouldReceive('clearRouteCache')->once();
        });

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->callAction('clearRouteCache')
            ->assertNotified('Route cache cleared successfully');

        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => MaintenanceActionLog::ACTION_ROUTE_CACHE,
            'user_id' => $user->id,
        ]);
    }

    public function test_administrator_can_clear_config_cache_when_framework_paths_are_writable(): void
    {
        $this->mock(ConfigCacheService::class, function ($mock): void {
            $mock->shouldReceive('clearConfigCache')->once();
        });

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->callAction('clearConfigCache')
            ->assertNotified('Configuration cache cleared successfully');

        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => MaintenanceActionLog::ACTION_CONFIG_CACHE,
            'user_id' => $user->id,
        ]);
    }

    public function test_clear_all_runs_services_in_expected_order_and_audits_once(): void
    {
        $order = [];

        $this->mock(ConfigCacheService::class, function ($mock) use (&$order): void {
            $mock->shouldReceive('clearConfigCache')
                ->once()
                ->andReturnUsing(function () use (&$order): void {
                    $order[] = 'config';
                });
        });

        $this->mock(RouteCacheService::class, function ($mock) use (&$order): void {
            $mock->shouldReceive('clearRouteCache')
                ->once()
                ->andReturnUsing(function () use (&$order): void {
                    $order[] = 'route';
                });
        });

        $this->mock(CompiledViewsService::class, function ($mock) use (&$order): void {
            $mock->shouldReceive('clearCompiledViews')
                ->once()
                ->andReturnUsing(function () use (&$order): void {
                    $order[] = 'views';
                });
        });

        $this->mock(ApplicationCacheService::class, function ($mock) use (&$order): void {
            $mock->shouldReceive('clearApplicationCache')
                ->once()
                ->andReturnUsing(function () use (&$order): void {
                    $order[] = 'application';
                });
        });

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->callAction('clearAllApplicationCache')
            ->assertNotified('All application cache cleared successfully');

        $this->assertSame(['config', 'route', 'views', 'application'], $order);

        $this->assertDatabaseCount('maintenance_action_logs', 1);
        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => MaintenanceActionLog::ACTION_CLEAR_ALL_APPLICATION_CACHE,
            'user_id' => $user->id,
        ]);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
