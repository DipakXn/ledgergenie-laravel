<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageMaintenanceMode;
use App\Models\MaintenanceActionLog;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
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
            Artisan::call('up');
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

    public function test_signed_in_admin_can_browse_public_site_during_maintenance(): void
    {
        $admin = User::factory()->admin()->create();

        Artisan::call('down', ['--retry' => 15]);

        $this->actingAs($admin)
            ->get('/')
            ->assertSuccessful();
    }

    public function test_admin_can_disable_maintenance_mode(): void
    {
        $admin = User::factory()->admin()->create();

        Artisan::call('down', ['--retry' => 15]);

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