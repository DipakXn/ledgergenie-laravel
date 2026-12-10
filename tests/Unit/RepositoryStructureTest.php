<?php

namespace Tests\Unit;

use Tests\TestCase;

class RepositoryStructureTest extends TestCase
{
    public function test_nested_app_app_directory_must_not_exist(): void
    {
        $this->assertDirectoryDoesNotExist(base_path('app/app'));
    }
}