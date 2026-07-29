<?php

namespace Tests\Unit;

use App\Models\Page;
use App\Models\WebsiteSetting;
use App\Services\Seo\SeoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_seo_service_generates_framework_defaults_when_no_page_or_setting_exists()
    {
        $seoService = new SeoService();
        $seoData = $seoService->generate();

        $this->assertEquals('UTF-8', $seoData->charset);
        $this->assertEquals('width=device-width, initial-scale=1', $seoData->viewport);
        $this->assertEquals('en-US', $seoData->language);
        $this->assertStringContainsString('LedgerGenie', $seoData->title);
        $this->assertEquals('website', $seoData->ogType);
        $this->assertEquals('summary_large_image', $seoData->twitterCard);
        $this->assertStringContainsString('index, follow', $seoData->robots);
    }

    public function test_seo_service_uses_website_settings_as_priority_2_fallback()
    {
        WebsiteSetting::set('seo_default_title', 'Global Custom SEO Title', 'seo');
        WebsiteSetting::set('seo_default_description', 'Global Custom Meta Description', 'seo');
        WebsiteSetting::set('twitter_site', '@mycompany', 'seo');

        $seoService = new SeoService();
        $seoData = $seoService->generate();

        $this->assertStringContainsString('Global Custom SEO Title', $seoData->title);
        $this->assertEquals('Global Custom Meta Description', $seoData->description);
        $this->assertEquals('@mycompany', $seoData->twitterSite);
    }

    public function test_seo_service_uses_page_override_as_priority_1_highest()
    {
        WebsiteSetting::set('seo_default_title', 'Global Custom SEO Title', 'seo');

        $page = new Page([
            'title' => 'Page Specific Title',
            'meta_title' => 'Specific Page Meta Title',
            'meta_description' => 'Specific Page Meta Description',
            'canonical_url' => 'https://example.com/custom-page/',
            'robots_meta' => 'noindex, nofollow',
        ]);

        $seoService = new SeoService();
        $seoData = $seoService->generate($page);

        $this->assertStringContainsString('Specific Page Meta Title', $seoData->title);
        $this->assertEquals('Specific Page Meta Description', $seoData->description);
        $this->assertEquals('https://example.com/custom-page/', $seoData->canonical);
        $this->assertEquals('noindex, nofollow', $seoData->robots);
    }
}
