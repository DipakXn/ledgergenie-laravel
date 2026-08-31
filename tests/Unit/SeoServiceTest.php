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
        $this->assertStringContainsString('Ledger Genie', $seoData->title);
        $this->assertEquals('website', $seoData->ogType);
        $this->assertEquals('summary_large_image', $seoData->twitterCard);
        $this->assertStringContainsString('index, follow', $seoData->robots);
        $this->assertStringContainsString('max-snippet:-1', $seoData->robots);
        $this->assertStringContainsString('max-video-preview:-1', $seoData->robots);
        $this->assertStringContainsString('max-image-preview:large', $seoData->robots);
        $this->assertEquals('https://gmpg.org/xfn/11', $seoData->xfnProfile);
        $this->assertEquals('Ledger Genie', $seoData->appleMobileWebAppTitle);
        $this->assertEquals('Written by', $seoData->twitterLabel1);
        $this->assertEquals('ledgergenie_admin', $seoData->twitterData1);
        $this->assertEquals('Time to read', $seoData->twitterLabel2);
        $this->assertEquals('9 minutes', $seoData->twitterData2);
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
        $this->assertStringContainsString('noindex, nofollow', $seoData->robots);
        $this->assertStringContainsString('max-snippet:-1', $seoData->robots);
        $this->assertStringContainsString('max-image-preview:large', $seoData->robots);
    }

    public function test_format_title_does_not_duplicate_brand_when_spacing_differs(): void
    {
        WebsiteSetting::set('site_name', 'LedgerGenie', 'general');

        $seoService = new SeoService();
        $seoData = $seoService->generate(null, [
            'title' => 'Ledger Genie | AI Bookkeeping Automation for CPA Firms and SMBs',
        ]);

        $this->assertEquals(
            'Ledger Genie | AI Bookkeeping Automation for CPA Firms and SMBs',
            $seoData->title
        );
        $this->assertEquals($seoData->title, $seoData->ogTitle);
        $this->assertEquals($seoData->title, $seoData->twitterTitle);
    }

    public function test_relative_og_and_twitter_image_paths_are_converted_to_absolute_urls(): void
    {
        $seoService = new SeoService();
        $seoData = $seoService->generate(null, [
            'og_image' => '/uploads/seo/og-images/share.webp',
            'twitter_image' => '/uploads/seo/social-share/share.webp',
        ]);

        $this->assertStringStartsWith('http', $seoData->ogImage);
        $this->assertStringContainsString('/uploads/seo/og-images/share.webp', $seoData->ogImage);
        $this->assertStringStartsWith('http', $seoData->twitterImage);
        $this->assertStringContainsString('/uploads/seo/social-share/share.webp', $seoData->twitterImage);
    }
}
