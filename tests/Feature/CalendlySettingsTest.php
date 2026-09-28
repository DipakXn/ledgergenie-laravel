<?php

namespace Tests\Feature;

use App\Models\WebsiteSetting;
use App\Services\Calendly\CalendlySettings;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CalendlySettingsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $connection = (string) config('database.default');
        $driver = (string) config("database.connections.{$connection}.driver");
        $database = (string) config("database.connections.{$connection}.database");

        if ($driver !== 'sqlite' || $database !== ':memory:') {
            $this->fail('Refusing to create a test table outside sqlite :memory:.');
        }

        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('group', 50)->default('general');
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        $connection = (string) config('database.default');
        $driver = (string) config("database.connections.{$connection}.driver");
        $database = (string) config("database.connections.{$connection}.database");

        if ($driver === 'sqlite' && $database === ':memory:') {
            Schema::dropIfExists('website_settings');
        }

        parent::tearDown();
    }

    public function test_meeting_url_and_api_token_come_from_website_settings(): void
    {
        $settings = app(CalendlySettings::class);
        $settings->storeMeetingUrl('https://calendly.com/officemailit01/30min');
        $settings->storeApiToken('secret-calendly-token');

        $this->assertSame('https://calendly.com/officemailit01/30min', $settings->meetingUrl());
        $this->assertSame('secret-calendly-token', $settings->apiToken());

        $stored = WebsiteSetting::query()->where('key', 'calendly_api_token')->value('value');
        $this->assertIsString($stored);
        $this->assertNotSame('secret-calendly-token', $stored);
        $this->assertSame('secret-calendly-token', Crypt::decryptString($stored));
    }

    public function test_a_blank_token_keeps_the_saved_token(): void
    {
        $settings = app(CalendlySettings::class);
        $settings->storeApiToken('secret-calendly-token');
        $settings->storeApiToken('   ');

        $this->assertSame('secret-calendly-token', $settings->apiToken());
    }

    public function test_empty_or_invalid_settings_do_not_return_a_meeting_url_or_token(): void
    {
        $settings = app(CalendlySettings::class);

        $this->assertNull($settings->meetingUrl());
        $this->assertNull($settings->apiToken());

        $settings->storeMeetingUrl('https://example.com/meeting');
        WebsiteSetting::set('calendly_api_token', 'not-encrypted', 'calendly');

        $this->assertNull($settings->meetingUrl());
        $this->assertNull($settings->apiToken());
    }

    public function test_application_code_does_not_keep_a_hardcoded_calendly_url_or_token(): void
    {
        $config = file_get_contents(config_path('services.php'));
        $example = file_get_contents(base_path('.env.example'));
        $page = file_get_contents(app_path('Filament/Pages/ManageWebsiteSettings.php'));
        $model = file_get_contents(app_path('Models/WebsiteSetting.php'));

        $this->assertIsString($config);
        $this->assertIsString($example);
        $this->assertIsString($page);
        $this->assertIsString($model);
        $this->assertStringContainsString("if (\$row->key === 'calendly_api_token')", $model);
        $this->assertStringNotContainsString('calendly.com', $config);
        $this->assertStringNotContainsString('CALENDLY_API_TOKEN', $config);
        $this->assertStringNotContainsString('CALENDLY_API_TOKEN', $example);
        $this->assertStringContainsString('->apiToken() ?? \'\'', $page);
        $this->assertStringNotContainsString('->password()', $page);
    }
}
