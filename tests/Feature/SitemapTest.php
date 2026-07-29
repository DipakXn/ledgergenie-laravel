<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_returns_successful_xml_response(): void
    {
        // Create a published dynamic page
        Page::create([
            'title'        => 'Custom Feature Page',
            'slug'         => 'custom-feature',
            'status'       => 'published',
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
}
