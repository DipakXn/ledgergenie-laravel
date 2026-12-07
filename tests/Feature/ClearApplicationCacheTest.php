<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageCacheManagement;
use App\Filament\Pages\ManageWebsiteSettings;
use App\Models\MaintenanceActionLog;
use App\Models\Page;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Services\ApplicationCacheService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class ClearApplicationCacheTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_administrator_can_clear_application_cache_via_confirmed_action(): void
    {
        $this->useDatabaseCacheStore();
        $this->seedCacheTableRow('setting:site_name', 'cached-site-name');

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->assertActionVisible('clearApplicationCache')
            ->callAction('clearApplicationCache');

        $this->assertSame(0, DB::table('cache')->count());

        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => MaintenanceActionLog::ACTION_APPLICATION_CACHE,
            'user_id' => $user->id,
            'user_email' => $user->email,
            'environment' => 'testing',
        ]);
    }

    public function test_super_admin_can_clear_application_cache(): void
    {
        Cache::put('setting:site_name', 'cached-site-name', 3600);

        $user = User::factory()->create(['role' => 'super_admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->callAction('clearApplicationCache');

        $this->assertFalse(Cache::has('setting:site_name'));
    }

    public function test_clear_cache_does_not_modify_non_cache_tables(): void
    {
        $this->useDatabaseCacheStore();
        $this->seedCacheTableRow('setting:site_name', 'cached-site-name');

        $sessionId = 'test-session-id';
        $websiteSettingKey = WebsiteSetting::query()->value('key');
        $pageId = Page::query()->value('id');

        DB::table('sessions')->insert([
            'id' => $sessionId,
            'user_id' => null,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => 'test-payload',
            'last_activity' => now()->timestamp,
        ]);

        DB::table('cache_locks')->insert([
            'key' => 'lock-probe',
            'owner' => 'phpunit',
            'expiration' => now()->addHour()->timestamp,
        ]);

        DB::table('jobs')->insert([
            'queue' => 'default',
            'payload' => '{}',
            'attempts' => 0,
            'reserved_at' => null,
            'available_at' => now()->timestamp,
            'created_at' => now()->timestamp,
        ]);

        $countsBefore = [
            'sessions' => DB::table('sessions')->count(),
            'cache_locks' => DB::table('cache_locks')->count(),
            'jobs' => DB::table('jobs')->count(),
            'website_settings' => DB::table('website_settings')->count(),
            'pages' => DB::table('pages')->count(),
        ];

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->callAction('clearApplicationCache');

        $this->assertSame(0, DB::table('cache')->count());
        $this->assertSame($countsBefore['sessions'], DB::table('sessions')->count());
        $this->assertSame($countsBefore['cache_locks'], DB::table('cache_locks')->count());
        $this->assertSame($countsBefore['jobs'], DB::table('jobs')->count());
        $this->assertSame($countsBefore['website_settings'], DB::table('website_settings')->count());
        $this->assertSame($countsBefore['pages'], DB::table('pages')->count());
        $this->assertSame($websiteSettingKey, WebsiteSetting::query()->value('key'));
        $this->assertSame($pageId, Page::query()->value('id'));
    }

    public function test_unauthorized_user_cannot_clear_application_cache(): void
    {
        Cache::put('setting:site_name', 'cached-site-name', 3600);

        Livewire::test(ManageCacheManagement::class)
            ->call('runClearApplicationCache');

        $this->assertTrue(Cache::has('setting:site_name'));
    }

    public function test_clear_cache_action_is_hidden_for_unauthorized_users(): void
    {
        Livewire::test(ManageCacheManagement::class)
            ->assertActionHidden('clearApplicationCache');

        Livewire::test(ManageWebsiteSettings::class)
            ->assertActionVisible('saveSettings')
            ->assertActionDoesNotExist('clearCache');
    }

    public function test_clear_cache_requires_confirmation_before_execution(): void
    {
        Cache::put('setting:site_name', 'cached-site-name', 3600);

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->mountAction('clearApplicationCache')
            ->assertActionMounted('clearApplicationCache');

        $this->assertTrue(Cache::has('setting:site_name'));
    }

    public function test_clear_cache_succeeds_when_audit_table_is_missing(): void
    {
        Cache::put('setting:site_name', 'cached-site-name', 3600);
        Schema::drop('maintenance_action_logs');

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->callAction('clearApplicationCache')
            ->assertNotified('Application cache cleared successfully');

        $this->assertFalse(Cache::has('setting:site_name'));
    }

    public function test_clear_cache_failure_is_logged_without_exposing_exception_message(): void
    {
        Cache::put('setting:site_name', 'cached-site-name', 3600);
        Exceptions::fake();

        $this->mock(ApplicationCacheService::class, function ($mock): void {
            $mock->shouldReceive('clearApplicationCache')
                ->once()
                ->andThrow(new RuntimeException('Sensitive internal failure detail'));
        });

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageCacheManagement::class)
            ->callAction('clearApplicationCache')
            ->assertNotified('Failed to clear cache');

        $this->assertTrue(Cache::has('setting:site_name'));
        $this->assertDatabaseCount('maintenance_action_logs', 0);
        Exceptions::assertReported(RuntimeException::class);
    }

    protected function useDatabaseCacheStore(): void
    {
        config([
            'cache.default' => 'database',
            'cache.stores.database.connection' => 'sqlite_testing',
            'cache.stores.database.table' => 'cache',
        ]);
    }

    protected function seedCacheTableRow(string $key, string $value): void
    {
        Cache::store('database')->put($key, $value, 3600);
        $this->assertGreaterThan(0, DB::table('cache')->count());
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
