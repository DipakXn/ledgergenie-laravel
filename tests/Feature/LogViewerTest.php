<?php

namespace Tests\Feature;

use App\Filament\Pages\LogViewer;
use App\Models\User;
use App\Services\LogParserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Tests\TestCase;

class LogViewerTest extends TestCase
{
    use RefreshDatabase;

    protected string $tempLogPath;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->tempLogPath = storage_path('logs/laravel-test-log.log');
        if (File::exists($this->tempLogPath)) {
            File::delete($this->tempLogPath);
        }
    }

    protected function tearDown(): void
    {
        if (File::exists($this->tempLogPath)) {
            File::delete($this->tempLogPath);
        }
        
        parent::tearDown();
    }

    /**
     * Test the parser splits log entries correctly.
     */
    public function test_log_parser_service_can_parse_logs(): void
    {
        $logContent = <<<LOG
[2026-07-15 12:00:00] local.INFO: Test message 1
[2026-07-15 12:01:00] local.WARNING: Test message 2 {"user_id":42}
[2026-07-15 12:02:00] local.ERROR: Test message 3 {"exception":"Stacktrace"}
#0 /path/to/file.php(10): execute()
#1 /path/to/index.php(5): start()
LOG;

        File::put($this->tempLogPath, $logContent);

        $parser = new LogParserService();
        $logs = $parser->getLogs($this->tempLogPath);

        $this->assertCount(3, $logs);

        // Logs are parsed in reverse order (newest first)
        $this->assertEquals('2026-07-15 12:02:00', $logs[0]['datetime']);
        $this->assertEquals('ERROR', $logs[0]['level']);
        $this->assertEquals('Test message 3', $logs[0]['message']);
        $this->assertStringContainsString('{"exception":"Stacktrace"}', $logs[0]['context']);
        $this->assertStringContainsString('#0 /path/to/file.php', $logs[0]['context']);

        $this->assertEquals('2026-07-15 12:01:00', $logs[1]['datetime']);
        $this->assertEquals('WARNING', $logs[1]['level']);
        $this->assertEquals('Test message 2', $logs[1]['message']);
        $this->assertEquals('{"user_id":42}', $logs[1]['context']);

        $this->assertEquals('2026-07-15 12:00:00', $logs[2]['datetime']);
        $this->assertEquals('INFO', $logs[2]['level']);
        $this->assertEquals('Test message 1', $logs[2]['message']);
        $this->assertEmpty($logs[2]['context']);
    }

    /**
     * Test page access control.
     */
    public function test_guests_cannot_access_log_viewer(): void
    {
        $response = $this->get('/lg-admin/log-viewer');
        $response->assertRedirect('/lg-admin/login');
    }

    public function test_normal_admins_cannot_access_log_viewer(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->get('/lg-admin/log-viewer');
        $response->assertStatus(403);
    }

    public function test_super_admins_can_access_log_viewer(): void
    {
        $user = User::factory()->create([
            'role' => 'super_admin',
        ]);

        $response = $this->actingAs($user)->get('/lg-admin/log-viewer');
        $response->assertStatus(200);
    }

    /**
     * Test page interactions (filtering, search, actions).
     */
    public function test_log_viewer_actions_and_livewire_search(): void
    {
        $user = User::factory()->create([
            'role' => 'super_admin',
        ]);

        // Backup existing log file if it exists, to restore it later
        $realLogPath = storage_path('logs/laravel.log');
        $backupPath = storage_path('logs/laravel.log.bak');
        if (File::exists($realLogPath)) {
            File::move($realLogPath, $backupPath);
        }

        try {
            // Write dummy log file
            $dummyLogs = "[2026-07-15 12:00:00] local.INFO: Hello World Test\n[2026-07-15 12:05:00] local.ERROR: Database error\n";
            File::put($realLogPath, $dummyLogs);

            // Test search and filter
            Livewire::actingAs($user)
                ->test(LogViewer::class)
                ->assertSee('Hello World Test')
                ->assertSee('Database error')
                ->set('search', 'Database')
                ->assertSee('Database error')
                ->assertDontSee('Hello World Test')
                ->set('search', '')
                ->set('level', 'INFO')
                ->assertSee('Hello World Test')
                ->assertDontSee('Database error');

            // Test download action
            Livewire::actingAs($user)
                ->test(LogViewer::class)
                ->call('downloadLogs')
                ->assertFileDownloaded('laravel-' . now()->format('Y-m-d') . '.log');

            // Test clear logs action
            Livewire::actingAs($user)
                ->test(LogViewer::class)
                ->call('clearLogs')
                ->assertHasNoErrors();

            $this->assertEquals(0, filesize($realLogPath));

        } finally {
            // Restore original log file if it was backed up
            if (File::exists($realLogPath)) {
                File::delete($realLogPath);
            }
            if (File::exists($backupPath)) {
                File::move($backupPath, $realLogPath);
            }
        }
    }
}
