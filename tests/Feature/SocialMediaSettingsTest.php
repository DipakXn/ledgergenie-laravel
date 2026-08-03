<?php

namespace Tests\Feature;

use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocialMediaSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_social_facebook_and_instagram_settings_can_be_saved_and_retrieved(): void
    {
        WebsiteSetting::set('social_facebook', 'https://facebook.com/ledgergenie', 'social');
        WebsiteSetting::set('social_instagram', 'https://instagram.com/ledgergenie', 'social');

        $this->assertEquals('https://facebook.com/ledgergenie', setting('social_facebook'));
        $this->assertEquals('https://instagram.com/ledgergenie', setting('social_instagram'));
    }

    public function test_footer_displays_facebook_and_instagram_icons_when_configured(): void
    {
        WebsiteSetting::set('social_facebook', 'https://facebook.com/ledgergenie', 'social');
        WebsiteSetting::set('social_instagram', 'https://instagram.com/ledgergenie', 'social');

        $view = $this->blade('<x-layout.footer />');

        $view->assertSee('https://facebook.com/ledgergenie');
        $view->assertSee('https://instagram.com/ledgergenie');
        $view->assertSee('aria-label="LedgerGenie on Facebook"', false);
        $view->assertSee('aria-label="LedgerGenie on Instagram"', false);
        $view->assertSee('rel="noopener noreferrer"', false);
    }

    public function test_footer_hides_facebook_and_instagram_icons_when_not_configured(): void
    {
        WebsiteSetting::set('social_facebook', '', 'social');
        WebsiteSetting::set('social_instagram', '', 'social');

        $view = $this->blade('<x-layout.footer />');

        $view->assertDontSee('aria-label="LedgerGenie on Facebook"', false);
        $view->assertDontSee('aria-label="LedgerGenie on Instagram"', false);
    }
}
