<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Maintenance\MaintenanceAuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MaintenanceAuditLoggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_log_writes_audit_row_when_table_exists(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        $entry = app(MaintenanceAuditLogger::class)->log('application_cache', $user);

        $this->assertNotNull($entry);
        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => 'application_cache',
            'user_id' => $user->id,
            'user_email' => $user->email,
            'environment' => 'testing',
        ]);
    }

    public function test_log_does_not_throw_when_audit_table_is_missing(): void
    {
        Schema::drop('maintenance_action_logs');
        Log::spy();

        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $entry = app(MaintenanceAuditLogger::class)->log('compiled_views', $user);

        $this->assertNull($entry);
        Log::shouldHaveReceived('warning')->once();
    }
}
