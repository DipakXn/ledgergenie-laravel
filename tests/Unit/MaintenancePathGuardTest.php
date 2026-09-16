<?php

namespace Tests\Unit;

use App\Services\Maintenance\MaintenancePathGuard;
use Tests\TestCase;

class MaintenancePathGuardTest extends TestCase
{
    public function test_can_run_compiled_view_clear_when_required_directories_are_writable(): void
    {
        $this->assertTrue(app(MaintenancePathGuard::class)->canRunCompiledViewClear());
    }
}
