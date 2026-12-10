<?php

namespace Tests\Feature;

use App\Enums\WebsiteHealthStatus;
use App\Enums\WebsiteHealthTrigger;
use App\Filament\Pages\WebsiteHealth;
use App\Models\User;
use App\Models\WebsiteHealthCheck;
use App\Services\WebsiteHealth\Checkers\SchedulerHeartbeatChecker;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class WebsiteHealthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        config([
            'website-health.url' => 'http://localhost/',
            'website-health.enabled_checks' => [
                'website' => true,
                'database' => true,
                'storage' => true,
                'disk_space' => true,
                'scheduler' => true,
                'queue' => true,
                'ssl_certificate' => false,
                'environment' => true,
                'recent_errors' => true,
            ],
        ]);
    }

    public function test_admin_can_render_website_health_page(): void
    {
        WebsiteHealthCheck::query()->create([
            'checked_at' => now(),
            'trigger' => WebsiteHealthTrigger::Manual,
            'overall_status' => WebsiteHealthStatus::Healthy,
            'checks' => [
                [
                    'key' => 'website',
                    'label' => 'Website',
                    'status' => 'healthy',
                    'message' => 'OK',
                ],
            ],
            'summary' => 'None',
        ]);

        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(WebsiteHealth::class)
            ->assertSuccessful()
            ->assertSee('Website health')
            ->assertSee('Latest snapshot')
            ->assertSee('Healthy');
    }

    public function test_author_cannot_access_website_health(): void
    {
        $author = User::factory()->author()->create();

        Livewire::actingAs($author)
            ->test(WebsiteHealth::class)
            ->assertForbidden();
    }

    public function test_website_health_run_command_records_snapshot(): void
    {
        Http::fake(['*' => Http::response('ok', 200)]);
        Cache::put(SchedulerHeartbeatChecker::CACHE_KEY, now()->toIso8601String(), now()->addMinutes(5));

        $this->artisan('website-health:run', ['--trigger' => 'scheduled'])
            ->assertSuccessful();

        $this->assertDatabaseCount('website_health_checks', 1);
        $this->assertDatabaseHas('website_health_checks', [
            'trigger' => WebsiteHealthTrigger::Scheduled->value,
        ]);
    }

    public function test_scheduler_checker_is_unhealthy_without_heartbeat(): void
    {
        Cache::forget(SchedulerHeartbeatChecker::CACHE_KEY);

        $checker = app(SchedulerHeartbeatChecker::class);
        $result = $checker->check();

        $this->assertSame(WebsiteHealthStatus::Unhealthy, $result->status);
    }

    public function test_manual_run_action_throttles_rapid_clicks(): void
    {
        Http::fake(['*' => Http::response('ok', 200)]);
        Cache::put(SchedulerHeartbeatChecker::CACHE_KEY, now()->toIso8601String(), now()->addMinutes(5));
        config(['website-health.manual_run_throttle_seconds' => 120]);

        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(WebsiteHealth::class)
            ->callAction('runCheck');

        $countAfterFirst = WebsiteHealthCheck::query()->count();

        Livewire::actingAs($admin)
            ->test(WebsiteHealth::class)
            ->callAction('runCheck');

        $this->assertSame($countAfterFirst, WebsiteHealthCheck::query()->count());
    }
}