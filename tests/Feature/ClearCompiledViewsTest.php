<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageWebsiteSettings;
use App\Models\MaintenanceActionLog;
use App\Models\User;
use App\Services\Maintenance\CompiledViewsService;
use App\Services\Maintenance\MaintenancePathGuard;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class ClearCompiledViewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_administrator_can_clear_compiled_views_via_confirmed_action(): void
    {
        $compiledPath = config('view.compiled');
        File::ensureDirectoryExists($compiledPath);
        $compiledFile = $compiledPath.DIRECTORY_SEPARATOR.'feature-compiled-view.php';
        File::put($compiledFile, '<?php echo "compiled";');

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageWebsiteSettings::class)
            ->assertActionVisible('clearCompiledViews')
            ->callAction('clearCompiledViews');

        $this->assertFileDoesNotExist($compiledFile);

        $this->assertDatabaseHas('maintenance_action_logs', [
            'action' => MaintenanceActionLog::ACTION_COMPILED_VIEWS,
            'user_id' => $user->id,
            'user_email' => $user->email,
            'environment' => 'testing',
        ]);
    }

    public function test_clear_compiled_views_action_is_hidden_when_paths_are_not_writable(): void
    {
        $this->mock(MaintenancePathGuard::class, function ($mock): void {
            $mock->shouldReceive('canRunCompiledViewClear')->andReturn(false);
        });

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageWebsiteSettings::class)
            ->assertActionHidden('clearCompiledViews');
    }

    public function test_unauthorized_user_cannot_clear_compiled_views(): void
    {
        $compiledPath = config('view.compiled');
        File::ensureDirectoryExists($compiledPath);
        $compiledFile = $compiledPath.DIRECTORY_SEPARATOR.'blocked-compiled-view.php';
        File::put($compiledFile, '<?php echo "compiled";');

        Livewire::test(ManageWebsiteSettings::class)
            ->call('clearCompiledViews');

        $this->assertFileExists($compiledFile);
        $this->assertDatabaseCount('maintenance_action_logs', 0);
    }

    public function test_clear_compiled_views_requires_confirmation_before_execution(): void
    {
        $compiledPath = config('view.compiled');
        File::ensureDirectoryExists($compiledPath);
        $compiledFile = $compiledPath.DIRECTORY_SEPARATOR.'pending-compiled-view.php';
        File::put($compiledFile, '<?php echo "compiled";');

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageWebsiteSettings::class)
            ->mountAction('clearCompiledViews')
            ->assertActionMounted('clearCompiledViews');

        $this->assertFileExists($compiledFile);
    }

    public function test_clear_compiled_views_failure_is_logged_without_exposing_exception_message(): void
    {
        $compiledPath = config('view.compiled');
        File::ensureDirectoryExists($compiledPath);
        $compiledFile = $compiledPath.DIRECTORY_SEPARATOR.'failure-compiled-view.php';
        File::put($compiledFile, '<?php echo "compiled";');

        Exceptions::fake();

        $this->mock(CompiledViewsService::class, function ($mock): void {
            $mock->shouldReceive('clearCompiledViews')
                ->once()
                ->andThrow(new RuntimeException('Sensitive internal failure detail'));
        });

        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageWebsiteSettings::class)
            ->callAction('clearCompiledViews')
            ->assertNotified('Failed to clear compiled views');

        $this->assertFileExists($compiledFile);
        $this->assertDatabaseCount('maintenance_action_logs', 0);
        Exceptions::assertReported(RuntimeException::class);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
