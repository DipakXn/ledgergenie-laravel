<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageWebsiteSettings;
use App\Models\User;
use App\Models\WebsiteSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AnalyticsScriptsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_omits_analytics_tags_when_settings_are_empty(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('google-site-verification', false);
        $response->assertDontSee('msvalidate.01', false);
        $response->assertDontSee('googletagmanager.com/gtm.js', false);
        $response->assertDontSee('googletagmanager.com/gtag/js', false);
        $response->assertDontSee('gtag(\'config\'', false);
        $response->assertDontSee('googletagmanager.com/ns.html', false);
    }

    public function test_homepage_renders_configured_analytics_verification_and_custom_scripts(): void
    {
        WebsiteSetting::set('google_analytics_id', 'G-TEST12345', 'analytics');
        WebsiteSetting::set('google_tag_manager_id', 'GTM-TEST001', 'analytics');
        WebsiteSetting::set('google_site_verification', 'google-verify-token', 'analytics');
        WebsiteSetting::set('bing_site_verification', 'bing-verify-token', 'analytics');
        WebsiteSetting::set('custom_head_code', '<script id="custom-head-probe">window.__lgHead = true;</script>', 'analytics');
        WebsiteSetting::set('custom_body_end_code', '<script id="custom-body-probe">window.__lgBody = true;</script>', 'analytics');

        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();

        $response->assertSee('<meta name="google-site-verification" content="google-verify-token">', false);
        $response->assertSee('<meta name="msvalidate.01" content="bing-verify-token">', false);
        $response->assertSee('googletagmanager.com/gtm.js', false);
        $response->assertSee('GTM-TEST001', false);
        $response->assertSee('googletagmanager.com/ns.html?id=GTM-TEST001', false);
        $response->assertSee('googletagmanager.com/gtag/js?id=G-TEST12345', false);
        $response->assertSee('gtag(\'config\', "G-TEST12345")', false);
        $response->assertSee('<script id="custom-head-probe">window.__lgHead = true;</script>', false);
        $response->assertSee('<script id="custom-body-probe">window.__lgBody = true;</script>', false);

        $this->assertTrue(strpos($html, 'google-site-verification') < strpos($html, '</head>'));
        $this->assertTrue(strpos($html, 'custom-head-probe') < strpos($html, '</head>'));
        $this->assertTrue(strpos($html, 'googletagmanager.com/ns.html') > strpos($html, '<body'));
        $this->assertTrue(strpos($html, 'custom-body-probe') > strrpos($html, '</footer'));
        $this->assertTrue(strpos($html, 'custom-body-probe') < strrpos($html, '</body>'));
    }

    public function test_blocking_custom_head_scripts_are_injected_after_load(): void
    {
        WebsiteSetting::set(
            'custom_head_code',
            '<script id="cookieyes" type="text/javascript" src="https://cdn-cookieyes.com/client_data/example/script.js"></script>',
            'analytics'
        );

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee(
            '<script id="cookieyes" type="text/javascript" src="https://cdn-cookieyes.com/client_data/example/script.js"></script>',
            false
        );
        $response->assertSee('window.addEventListener("load",function()', false);
        $response->assertSee('https://cdn-cookieyes.com/client_data/example/script.js', false);
        $response->assertSee('s.id="cookieyes"', false);
    }

    public function test_website_settings_can_save_analytics_fields(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);

        Livewire::actingAs($user)
            ->test(ManageWebsiteSettings::class)
            ->set('data.google_analytics_id', 'G-ABCDEF1234')
            ->set('data.google_tag_manager_id', 'GTM-ABCDEF1')
            ->set('data.google_site_verification', 'site-token')
            ->set('data.bing_site_verification', 'bing-token')
            ->set('data.custom_head_code', '<meta name="custom-head" content="1">')
            ->set('data.custom_body_end_code', '<script>console.log("body")</script>')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('G-ABCDEF1234', WebsiteSetting::get('google_analytics_id'));
        $this->assertSame('GTM-ABCDEF1', WebsiteSetting::get('google_tag_manager_id'));
        $this->assertSame('site-token', WebsiteSetting::get('google_site_verification'));
        $this->assertSame('bing-token', WebsiteSetting::get('bing_site_verification'));
        $this->assertSame('<meta name="custom-head" content="1">', WebsiteSetting::get('custom_head_code'));
        $this->assertSame('<script>console.log("body")</script>', WebsiteSetting::get('custom_body_end_code'));
    }
}
