<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\WebsiteSetting;
use App\Modules\Blog\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_returns_successful_xml_response(): void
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
        $this->assertStringContainsString('<urlset', $content);
        $this->assertStringContainsString('/pricing/', $content);
        $this->assertStringContainsString('/why-us/', $content);
        $this->assertStringContainsString('/contact-us/', $content);
        $this->assertStringContainsString('/custom-feature/', $content);
    }

    public function test_custom_sitemap_xml_overrides_dynamic_generation(): void
    {
        $customXml = '<?xml version="1.0" encoding="UTF-8"?><urlset><url><loc>https://example.test/custom/</loc></url></urlset>';
        WebsiteSetting::set('sitemap_xml', $customXml, 'seo');

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('https://example.test/custom/', $response->getContent());
        $this->assertStringNotContainsString('/pricing/', $response->getContent());
    }

    public function test_noindex_pages_are_excluded_from_dynamic_sitemap(): void
    {
        Page::create([
            'title' => 'Hidden Page',
            'slug' => 'hidden-page',
            'status' => 'published',
            'published_at' => now(),
            'robots_meta' => 'noindex, follow',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringNotContainsString('/hidden-page/', $response->getContent());
    }

    public function test_sitemap_includes_the_blog_listing_and_published_posts(): void
    {
        Article::factory()->published()->create([
            'title' => 'Sitemap post',
            'slug' => 'sitemap-post',
            'content' => '<p>Listed.</p>',
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertSee('/blogs/', false);
        $response->assertSee('/blog/sitemap-post/', false);
        $response->assertSee('/pricing/', false);
    }
}
