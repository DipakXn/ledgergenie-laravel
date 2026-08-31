<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoMetadataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_live_site_equivalent_seo_metadata_without_duplicates(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();

        $response->assertSee('<meta charset="UTF-8">', false);
        $response->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
        $response->assertSee('<link rel="profile" href="https://gmpg.org/xfn/11">', false);
        $response->assertSee('prefix="og: https://ogp.me/ns#"', false);
        $response->assertSee('lang="en-US"', false);

        $response->assertSee('<title>Ledger Genie | AI Bookkeeping Automation for CPA Firms and SMBs</title>', false);
        $response->assertSee('Built for CPA firms and growing SMBs - Ledger Genie automates 90% of bookkeeping', false);

        $response->assertSee('name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large"', false);
        $response->assertSee('rel="canonical"', false);

        $response->assertSee('property="og:locale" content="en_US"', false);
        $response->assertSee('property="og:type" content="website"', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('property="og:description"', false);
        $response->assertSee('property="og:url"', false);
        $response->assertSee('property="og:site_name" content="LedgerGenie.Ai"', false);
        $response->assertSee('property="og:updated_time"', false);
        $response->assertSee('property="og:image"', false);
        $response->assertSee('property="og:image:width"', false);
        $response->assertSee('property="og:image:height"', false);
        $response->assertSee('property="og:image:alt"', false);
        $response->assertSee('property="og:image:type"', false);

        $response->assertSee('property="article:published_time"', false);
        $response->assertSee('property="article:modified_time"', false);

        $response->assertSee('name="twitter:card" content="summary_large_image"', false);
        $response->assertSee('name="twitter:title"', false);
        $response->assertSee('name="twitter:description"', false);
        $response->assertSee('name="twitter:image"', false);
        $response->assertSee('name="twitter:label1" content="Written by"', false);
        $response->assertSee('name="twitter:data1" content="ledgergenie_admin"', false);
        $response->assertSee('name="twitter:label2" content="Time to read"', false);
        $response->assertSee('name="twitter:data2" content="9 minutes"', false);

        $response->assertSee('name="apple-mobile-web-app-title" content="Ledger Genie"', false);

        $this->assertSame(1, substr_count($html, '<meta charset='));
        $this->assertSame(1, substr_count($html, '<meta name="viewport"'));
        $this->assertSame(1, substr_count($html, '<title>'));
        $this->assertSame(1, substr_count($html, '<meta name="description"'));
        $this->assertSame(1, substr_count($html, '<meta name="robots"'));
        $this->assertSame(1, substr_count($html, 'rel="canonical"'));
        $this->assertSame(1, substr_count($html, 'rel="profile"'));
        $this->assertSame(1, substr_count($html, 'property="og:title"'));
        $this->assertSame(1, substr_count($html, 'property="og:description"'));
        $this->assertSame(1, substr_count($html, 'property="og:image" content="'));
        $this->assertSame(1, substr_count($html, 'name="twitter:card"'));
        $this->assertSame(1, substr_count($html, 'name="twitter:title"'));
        $this->assertSame(1, substr_count($html, 'name="twitter:label1"'));
        $this->assertSame(1, substr_count($html, 'property="article:published_time"'));
    }

    public function test_website_settings_dashboard_exposes_new_seo_fields(): void
    {
        $user = \App\Models\User::factory()->create(['role' => 'super_admin']);

        \Livewire\Livewire::actingAs($user)
            ->test(\App\Filament\Pages\ManageWebsiteSettings::class)
            ->assertSet('data.seo_xfn_profile', 'https://gmpg.org/xfn/11')
            ->assertSet('data.seo_apple_mobile_web_app_title', 'Ledger Genie')
            ->assertSet('data.twitter_label1', 'Written by')
            ->assertSet('data.twitter_data1', 'ledgergenie_admin')
            ->assertSet('data.twitter_label2', 'Time to read')
            ->assertSet('data.twitter_data2', '9 minutes')
            ->assertSet('data.og_site_name', 'LedgerGenie.Ai')
            ->assertSet('data.og_image_width', '1200')
            ->assertSet('data.og_image_height', '630')
            ->assertSet('data.google_analytics_id', '')
            ->assertSet('data.google_tag_manager_id', '')
            ->assertSet('data.google_site_verification', '')
            ->assertSet('data.bing_site_verification', '')
            ->assertSet('data.custom_head_code', '')
            ->assertSet('data.custom_body_end_code', '');
    }
}
