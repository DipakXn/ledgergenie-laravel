<?php

namespace Tests\Unit;

use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class AppPublicPathTest extends TestCase
{
    protected function tearDown(): void
    {
        Config::offsetUnset('app.public_path');
        putenv('PUBLIC_PATH');
        unset($_ENV['PUBLIC_PATH'], $_SERVER['PUBLIC_PATH']);

        parent::tearDown();
    }

    public function test_public_path_config_is_null_in_test_environment(): void
    {
        $this->assertNull(config('app.public_path'));
    }

    public function test_default_public_path_matches_project_public_directory(): void
    {
        $this->assertSame(base_path('public'), public_path());
    }

    public function test_public_path_resolves_after_use_public_path(): void
    {
        $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lg-public-path-'.uniqid('', true);
        $this->assertTrue(mkdir($directory, 0777, true));

        try {
            $this->app->usePublicPath($directory);

            $this->assertSame($directory, public_path());
            $normalize = static fn (string $path): string => str_replace('\\', '/', $path);

            $this->assertSame(
                $normalize($directory.'/build/manifest.json'),
                $normalize(public_path('build/manifest.json'))
            );
        } finally {
            rmdir($directory);
        }
    }

    public function test_refreshing_application_honors_public_path_from_config(): void
    {
        $directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lg-public-path-'.uniqid('', true);
        $this->assertTrue(mkdir($directory, 0777, true));

        putenv('PUBLIC_PATH='.$directory);
        $_ENV['PUBLIC_PATH'] = $directory;
        $_SERVER['PUBLIC_PATH'] = $directory;

        try {
            $this->refreshApplication();

            $this->assertSame(realpath($directory), realpath(public_path()));
        } finally {
            putenv('PUBLIC_PATH');
            unset($_ENV['PUBLIC_PATH'], $_SERVER['PUBLIC_PATH']);
            rmdir($directory);
        }
    }
}