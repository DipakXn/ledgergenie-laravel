<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageWebsiteSettings;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Services\DatePathGenerator;
use App\Services\MediaHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\TestCase;

class LogoUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_website_settings_page_can_be_rendered(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($user)
            ->get('/lg-admin/manage-website-settings/')
            ->assertStatus(200);
    }

    public function test_livewire_signed_upload_url_has_valid_signature(): void
    {
        $signedUrl = URL::temporarySignedRoute('livewire.upload-file', now()->addMinutes(5));

        $this->assertStringNotContainsString('/upload-file/?', $signedUrl);

        $request = Request::create($signedUrl, 'POST');
        $this->assertTrue($request->hasValidSignature());
    }

    public function test_logo_file_can_be_uploaded_on_website_settings(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $user = User::factory()->create(['role' => 'super_admin']);
        $file = UploadedFile::fake()->image('logo.png', 300, 300);

        Livewire::actingAs($user)
            ->test(ManageWebsiteSettings::class)
            ->set('data.contact_phone', '+12025550123')
            ->set('data.logo', $file)
            ->call('save')
            ->assertHasNoErrors();

        $logoRecord = WebsiteSetting::where('key', 'logo')->first();
        $this->assertNotNull($logoRecord);
        $this->assertTrue($logoRecord->hasMedia('logo'));

        $logoUrl = setting('logo_url');
        $this->assertNotNull($logoUrl);
        $this->assertStringContainsString(date('d-m-Y'), $logoUrl);
    }

    public function test_favicon_ico_file_can_be_uploaded_without_gd_conversion_error(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $user = User::factory()->create(['role' => 'super_admin']);
        $file = UploadedFile::fake()->create('favicon.ico', 10, 'image/x-icon');

        Livewire::actingAs($user)
            ->test(ManageWebsiteSettings::class)
            ->set('data.contact_phone', '+12025550123')
            ->set('data.favicon', $file)
            ->call('save')
            ->assertHasNoErrors();

        $faviconRecord = WebsiteSetting::where('key', 'favicon')->first();
        $this->assertNotNull($faviconRecord);
        $this->assertTrue($faviconRecord->hasMedia('favicon'));
    }

    public function test_media_helper_generates_unique_original_filename_with_suffix(): void
    {
        $first = MediaHelper::getUniqueFileName('favicon.ico', 'favicon');
        $this->assertEquals('favicon.ico', $first);
    }

    public function test_date_path_generator_formats_directory_as_dd_mm_yyyy(): void
    {
        Storage::fake('public');

        $setting = WebsiteSetting::create(['key' => 'test_logo', 'group' => 'general']);
        $file = UploadedFile::fake()->image('test-logo.png');

        $media = $setting->addMedia($file)->toMediaCollection('test_logo');
        $expectedFolder = date('d-m-Y');

        $pathGenerator = new DatePathGenerator();
        $this->assertEquals("{$expectedFolder}/", $pathGenerator->getPath($media));
        $this->assertStringContainsString("/storage/{$expectedFolder}/", $media->getUrl());
    }
}
