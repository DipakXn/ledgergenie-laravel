<?php

namespace Tests\Feature;

use App\Filament\Pages\QueueMonitor;
use App\Models\MaintenanceActionLog;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class QueueMonitorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        config(['queue.default' => 'database']);
    }

    public function test_admin_can_render_queue_monitor_with_metrics(): void
    {
        $now = now()->timestamp;

        DB::table('jobs')->insert([
            'queue' => 'default',
            'payload' => json_encode(['displayName' => 'App\\Mail\\ContactLeadNotification']),
            'attempts' => 0,
            'reserved_at' => null,
            'available_at' => $now,
            'created_at' => $now,
        ]);

        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(QueueMonitor::class)
            ->assertSuccessful()
            ->assertSee('Queue monitor')
            ->assertSee('Backlog by queue')
            ->assertSee('1');
    }

    public function test_author_cannot_access_queue_monitor(): void
    {
        $author = User::factory()->author()->create();

        Livewire::actingAs($author)
            ->test(QueueMonitor::class)
            ->assertForbidden();
    }

    public function test_admin_can_forget_failed_job(): void
    {
        $uuid = (string) Str::uuid();

        DB::table('failed_jobs')->insert([
            'uuid' => $uuid,
            'connection' => 'database',
            'queue' => 'default',
            'payload' => json_encode(['displayName' => 'App\\Jobs\\Mail\\SendOutboundMailJob']),
            'exception' => 'RuntimeException: test failure',
            'failed_at' => now(),
        ]);

        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(QueueMonitor::class)
            ->call('forgetFailedJob', $uuid)
            ->assertNotified('Failed job removed.');

        $this->assertDatabaseMissing('failed_jobs', ['uuid' => $uuid]);
        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => MaintenanceActionLog::ACTION_QUEUE_FORGET_FAILED,
            'user_id' => $admin->id,
        ]);
    }
}