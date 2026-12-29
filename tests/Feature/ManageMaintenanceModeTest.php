<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageMaintenanceMode;
use App\Models\MaintenanceActionLog;
use App\Models\User;
use App\Services\Maintenance\PublicWebsiteMaintenanceService;
use App\Support\Maintenance\MaintenanceRouteExclusions;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\MaintenanceModeBypassCookie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManageMaintenanceModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        if (app()->isDownForMaintenance()) {
            app(PublicWebsiteMaintenanceService::class)->disable();
        }

        parent::tearDown();
    }

    public function test_admin_can_render_maintenance_mode_page(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(ManageMaintenanceMode::class)
            ->assertSuccessful()
            ->assertSee('Current status')
            ->assertSee('Disabled');
    }

    public function test_author_cannot_access_maintenance_mode_page(): void
    {
        $author = User::factory()->author()->create();

        Livewire::actingAs($author)
            ->test(ManageMaintenanceMode::class)
            ->assertForbidden();
    }

    public function test_admin_can_enable_maintenance_mode_and_guests_receive_503(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(ManageMaintenanceMode::class)
            ->set('data.enabled', true)
            ->call('save')
            ->assertNotified();

        $this->assertTrue(app()->isDownForMaintenance());

        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => MaintenanceActionLog::ACTION_PUBLIC_MAINTENANCE_ENABLED,
            'user_id' => $admin->id,
        ]);

        $this->get('/')->assertStatus(503);
    }

    public function test_enabling_again_preserves_the_existing_bypass_secret(): void
    {
        $service = app(PublicWebsiteMaintenanceService::class);

        $first = $service->enable();
        $second = $service->enable();

        $this->assertSame($first, $second);
    }

    public function test_bypass_secret_path_is_not_normalized_by_trailing_slash_middleware(): void
    {
        $secret = app(PublicWebsiteMaintenanceService::class)->enable();

        $response = $this->get('/'.$secret);

        $response->assertRedirect();
        $this->assertNotSame(301, $response->getStatusCode());
        $this->assertStringNotContainsString($secret.'/', (string) $response->headers->get('Location'));
    }

    public function test_livewire_hashed_prefix_is_not_blocked_during_maintenance(): void
    {
        app(PublicWebsiteMaintenanceService::class)->enable();

        $response = $this->get('/livewire-example/update');

        $this->assertNotSame(503, $response->getStatusCode());
    }

    public function test_enable_writes_expected_except_paths_to_down_file(): void
    {
        $secret = app(PublicWebsiteMaintenanceService::class)->enable();

        $downPath = storage_path('framework/down');
        $this->assertFileExists($downPath);

        $payload = json_decode((string) file_get_contents($downPath), true);
        $this->assertIsArray($payload);
        $this->assertEqualsCanonicalizing(MaintenanceRouteExclusions::paths(), $payload['except'] ?? []);
        $this->assertSame($secret, $payload['secret'] ?? null);
    }

    public function test_admin_login_page_remains_available_during_maintenance(): void
    {
        app(PublicWebsiteMaintenanceService::class)->enable();

        $response = $this->get('/lg-admin/login');

        $response->assertSuccessful();
        $response->assertDontSee('maintenance-page', false);
    }

    public function test_admin_panel_path_remains_available_during_maintenance(): void
    {
        $admin = User::factory()->admin()->create();

        app(PublicWebsiteMaintenanceService::class)->enable();

        $this->actingAs($admin)
            ->get('/lg-admin')
            ->assertSuccessful();
    }

    public function test_signed_in_admin_can_browse_public_site_with_bypass_cookie(): void
    {
        $admin = User::factory()->admin()->create();
        $secret = app(PublicWebsiteMaintenanceService::class)->enable();
        $cookie = MaintenanceModeBypassCookie::create($secret);

        $this->actingAs($admin)
            ->withUnencryptedCookie($cookie->getName(), $cookie->getValue())
            ->get('/')
            ->assertSuccessful();
    }

    public function test_admin_can_disable_maintenance_mode(): void
    {
        $admin = User::factory()->admin()->create();

        app(PublicWebsiteMaintenanceService::class)->enable();

        Livewire::actingAs($admin)
            ->test(ManageMaintenanceMode::class)
            ->set('data.enabled', false)
            ->call('save')
            ->assertNotified();

        $this->assertFalse(app()->isDownForMaintenance());

        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => MaintenanceActionLog::ACTION_PUBLIC_MAINTENANCE_DISABLED,
            'user_id' => $admin->id,
        ]);
    }

}