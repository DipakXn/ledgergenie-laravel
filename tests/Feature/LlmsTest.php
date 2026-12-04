<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\WebsiteSetting;
use App\Modules\Blog\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LlmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_llms_returns_successful_markdown_response(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/markdown; charset=utf-8');

        $content = $response->getContent();
        $this->assertStringStartsWith('#', ltrim($content));
        $this->assertStringContainsString('Base URL:', $content);
        $this->assertStringContainsString('/pricing/', $content);
        $this->assertStringContainsString('/sitemap.xml', $content);
        $this->assertStringContainsString('/robots.txt', $content);
    }

    public function test_custom_llms_txt_overrides_dynamic_generation(): void
    {
        WebsiteSetting::set('llms_txt', "# Custom Site\n> Summary only.", 'seo');

        $response = $this->get('/llms.txt');

        $response->assertOk();
        $this->assertStringContainsString('# Custom Site', $response->getContent());
        $this->assertStringNotContainsString('## Primary pages', $response->getContent());
    }

    public function test_noindex_pages_are_excluded_from_dynamic_llms(): void
    {
        Page::create([
            'title' => 'Hidden Page',
            'slug' => 'hidden-page',
            'status' => 'published',
            'published_at' => now(),
            'robots_meta' => 'noindex, follow',
        ]);

        $response = $this->get('/llms.txt');

        $response->assertOk();
        $this->assertStringNotContainsString('/hidden-page/', $response->getContent());
    }

    public function test_llms_includes_published_blog_post(): void
    {
        Article::factory()->published()->create([
            'title' => 'Llms post',
            'slug' => 'llms-post',
            'content' => '<p>Listed.</p>',
        ]);

        $response = $this->get('/llms.txt');

        $response->assertOk();
        $this->assertStringContainsString('Llms post', $response->getContent());
        $this->assertStringContainsString('/blog/llms-post/', $response->getContent());
    }
}