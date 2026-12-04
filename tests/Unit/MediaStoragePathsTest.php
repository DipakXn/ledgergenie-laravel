<?php

namespace Tests\Unit;

use App\Support\Media\MediaStoragePaths;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class MediaStoragePathsTest extends TestCase
{
    protected function tearDown(): void
    {
        Config::offsetUnset('app.env');
        putenv('MEDIA_ROOT');
        unset($_ENV['MEDIA_ROOT'], $_SERVER['MEDIA_ROOT']);

        parent::tearDown();
    }

    private function setMediaRootEnv(?string $value): void
    {
        if ($value === null) {
            putenv('MEDIA_ROOT');
            unset($_ENV['MEDIA_ROOT'], $_SERVER['MEDIA_ROOT']);

            return;
        }

        putenv('MEDIA_ROOT='.$value);
        $_ENV['MEDIA_ROOT'] = $value;
        $_SERVER['MEDIA_ROOT'] = $value;
    }

    public function test_staging_environment_uses_public_html_stg_uploads(): void
    {
        Config::set('app.env', 'staging');

        $this->setMediaRootEnv(null);

        $this->assertSame(
            MediaStoragePaths::STAGING_UPLOAD_ROOT,
            MediaStoragePaths::root(),
        );
    }

    public function test_production_environment_uses_public_html_uploads(): void
    {
        Config::set('app.env', 'production');

        $this->setMediaRootEnv(null);

        $this->assertSame(
            MediaStoragePaths::PRODUCTION_UPLOAD_ROOT,
            MediaStoragePaths::root(),
        );
    }

    public function test_legacy_relative_public_uploads_on_staging_maps_to_document_root(): void
    {
        Config::set('app.env', 'staging');

        $this->setMediaRootEnv('public/uploads');

        $this->assertSame(
            MediaStoragePaths::STAGING_UPLOAD_ROOT,
            MediaStoragePaths::root(),
        );
    }

    public function test_explicit_absolute_root_is_respected(): void
    {
        Config::set('app.env', 'production');

        $this->setMediaRootEnv('/custom/uploads');

        $this->assertSame('/custom/uploads', MediaStoragePaths::root());
    }

    public function test_local_environment_uses_project_public_uploads(): void
    {
        Config::set('app.env', 'local');

        $this->setMediaRootEnv('public/uploads');

        $this->assertSame(
            base_path('public/uploads'),
            MediaStoragePaths::root(),
        );
    }
}