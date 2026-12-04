<?php

namespace Tests\Feature;

use App\Models\WebsiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RobotsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['crawler.disallow_all' => false]);
    }

    public function test_robots_returns_successful_plain_text_response(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');

        $content = $response->getContent();
        $this->assertStringContainsString('User-agent: *', $content);
        $this->assertStringContainsString('Allow: /', $content);
        $this->assertStringContainsString('Disallow: /lg-admin/', $content);
        $this->assertStringContainsString('Sitemap:', $content);
        $this->assertStringContainsString('/sitemap.xml', $content);
    }

    public function test_custom_robots_txt_overrides_dynamic_generation(): void
    {
        WebsiteSetting::set('robots_txt', "User-agent: *\nDisallow: /secret-area/", 'seo');

        $response = $this->get('/robots.txt');

        $response->assertOk();
        $this->assertStringContainsString('Disallow: /secret-area/', $response->getContent());
        $this->assertStringNotContainsString('Disallow: /lg-admin/', $response->getContent());
    }

    public function test_dynamic_robots_blocks_all_when_disallow_all_is_enabled(): void
    {
        config(['crawler.disallow_all' => true]);

        $response = $this->get('/robots.txt');

        $response->assertOk();
        $this->assertStringContainsString('Disallow: /', $response->getContent());
        $this->assertStringNotContainsString('Allow: /', $response->getContent());
    }

    public function test_robots_omits_sitemap_when_directive_disabled(): void
    {
        WebsiteSetting::set('sitemap_robots_directive', '0', 'seo');

        $response = $this->get('/robots.txt');

        $response->assertOk();
        $this->assertStringNotContainsString('Sitemap:', $response->getContent());
    }
}
