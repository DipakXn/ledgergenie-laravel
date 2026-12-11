<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\WebsiteSetting;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Services\Sitemap\SitemapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_index_returns_successful_xml_response(): void
    {
        Page::create([
            'title' => 'Custom Feature Page',
            'slug' => 'custom-feature',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');

        $content = $response->getContent();
        $this->assertStringContainsString('<sitemapindex', $content);
        $this->assertStringContainsString('page-sitemap.xml', $content);
        $this->assertStringContainsString('post-sitemap.xml', $content);
        $this->assertStringContainsString('case-study-sitemap.xml', $content);
    }

    public function test_page_sitemap_contains_core_and_cms_urls(): void
    {
        Page::create([
            'title' => 'Custom Feature Page',
            'slug' => 'custom-feature',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $response = $this->get('/page-sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $this->assertStringContainsString('<urlset', $response->getContent());
        $this->assertStringContainsString('/pricing/', $response->getContent());
        $this->assertStringContainsString('/why-us/', $response->getContent());
        $this->assertStringContainsString('/contact-us/', $response->getContent());
        $this->assertStringContainsString('/custom-feature-page/', $response->getContent());
        $this->assertStringContainsString('/blogs/', $response->getContent());
        $this->assertStringContainsString('/case-studies/', $response->getContent());
    }

    public function test_post_sitemap_contains_published_posts_only(): void
    {
        Article::factory()->published()->create([
            'title' => 'Sitemap post',
            'slug' => 'sitemap-post',
            'content' => '<p>Listed.</p>',
        ]);

        $response = $this->get('/post-sitemap.xml');

        $response->assertOk();
        $response->assertSee('/blog/sitemap-post/', false);
        $this->assertStringNotContainsString('/blogs/', $response->getContent());
        $this->assertStringNotContainsString('/pricing/', $response->getContent());
    }

    public function test_case_study_sitemap_contains_published_case_studies_only(): void
    {
        CaseStudy::factory()->published()->create([
            'title' => 'Sitemap case study',
            'slug' => 'sitemap-case-study',
            'content' => '<p>Listed.</p>',
        ]);

        $response = $this->get('/case-study-sitemap.xml');

        $response->assertOk();
        $response->assertSee('/case-study/sitemap-case-study/', false);
        $this->assertStringNotContainsString('/case-studies/', $response->getContent());
    }

    public function test_custom_sitemap_xml_overrides_dynamic_generation(): void
    {
        $customXml = '<?xml version="1.0" encoding="UTF-8"?><urlset><url><loc>https://example.test/custom/</loc></url></urlset>';
        WebsiteSetting::set('sitemap_xml', $customXml, 'seo');

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('https://example.test/custom/', $response->getContent());
        $this->assertStringNotContainsString('page-sitemap.xml', $response->getContent());

        $this->get('/page-sitemap.xml')->assertNotFound();
    }

    public function test_noindex_pages_are_excluded_from_page_sitemap(): void
    {
        Page::create([
            'title' => 'Hidden Page',
            'slug' => 'hidden-page',
            'status' => 'published',
            'published_at' => now(),
            'robots_meta' => 'noindex, follow',
        ]);

        $response = $this->get('/page-sitemap.xml');

        $response->assertOk();
        $this->assertStringNotContainsString('/hidden-page/', $response->getContent());
    }

    public function test_custom_urls_appear_in_custom_sitemap(): void
    {
        WebsiteSetting::set('sitemap_custom_urls', json_encode([
            [
                'url' => '/promo-offer/',
                'enabled' => true,
                'lastmod' => null,
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ],
        ]), 'seo');

        app(SitemapService::class)->flushCache();

        $response = $this->get('/custom-sitemap.xml');

        $response->assertOk();
        $response->assertSee('/promo-offer/', false);
    }

    public function test_sitemap_can_omit_optional_xml_fields(): void
    {
        WebsiteSetting::set('sitemap_include_changefreq', '0', 'seo');
        WebsiteSetting::set('sitemap_include_priority', '0', 'seo');

        app(SitemapService::class)->flushCache();

        $response = $this->get('/page-sitemap.xml');

        $response->assertOk();
        $this->assertStringNotContainsString('<changefreq>', $response->getContent());
        $this->assertStringNotContainsString('<priority>', $response->getContent());
        $this->assertStringContainsString('<lastmod>', $response->getContent());
    }

    public function test_sitemap_returns_not_found_when_disabled(): void
    {
        WebsiteSetting::set('sitemap_enabled', '0', 'seo');
        app(SitemapService::class)->flushCache();

        $this->get('/sitemap.xml')->assertNotFound();
        $this->get('/page-sitemap.xml')->assertNotFound();
    }

    public function test_disabled_content_type_returns_not_found(): void
    {
        WebsiteSetting::set('sitemap_content_types', json_encode([
            'page' => ['enabled' => true, 'changefreq' => 'weekly', 'priority' => '0.8'],
            'post' => ['enabled' => false, 'changefreq' => 'weekly', 'priority' => '0.6'],
            'custom' => ['enabled' => true, 'changefreq' => 'monthly', 'priority' => '0.5'],
        ]), 'seo');

        app(SitemapService::class)->flushCache();

        $index = $this->get('/sitemap.xml');
        $index->assertOk();
        $this->assertStringContainsString('page-sitemap.xml', $index->getContent());
        $this->assertStringNotContainsString('post-sitemap.xml', $index->getContent());

        $this->get('/post-sitemap.xml')->assertNotFound();
    }

    public function test_sitemap_cache_is_used_when_ttl_is_set(): void
    {
        WebsiteSetting::set('sitemap_cache_ttl', '3600', 'seo');
        app(SitemapService::class)->flushCache();

        $this->get('/page-sitemap.xml')->assertOk();
        $this->assertTrue(Cache::has('sitemap:page'));
    }

    public function test_sitemap_cache_is_flushed_when_page_is_saved(): void
    {
        WebsiteSetting::set('sitemap_cache_ttl', '3600', 'seo');
        app(SitemapService::class)->flushCache();

        $this->get('/page-sitemap.xml')->assertOk();
        $this->assertTrue(Cache::has('sitemap:page'));

        Page::create([
            'title' => 'Cache Bust Page',
            'slug' => 'cache-bust-page',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->assertFalse(Cache::has('sitemap:page'));
    }
}