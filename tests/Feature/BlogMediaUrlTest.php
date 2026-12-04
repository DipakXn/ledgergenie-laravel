<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use App\Modules\Media\Services\MediaCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogMediaUrlTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('media');
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($this->admin);
    }

    public function test_new_article_featured_image_uses_flat_slug_path_and_original_filename(): void
    {
        $article = Article::factory()->create(['slug' => 'my-seo-post']);

        $article->addMedia(UploadedFile::fake()->image('post-3.webp', 120, 80))
            ->usingFileName('post-3.webp')
            ->toMediaCollection('featured_image');

        $media = $article->getFirstMedia('featured_image');
        $path = str_replace('\\', '/', (string) $media->getPathRelativeToRoot());
        $url = (string) $article->getFeaturedImageUrl();

        $this->assertStringEndsWith('blogs/my-seo-post/post-3.webp', $path);
        $this->assertDoesNotMatchRegularExpression('#/my-seo-post/\d+/#', $path);
        $this->assertStringContainsString('post-3.webp', $url);
        $this->assertStringNotContainsString('/conversions/', $url);
    }

    public function test_copy_from_library_preserves_filename_under_blog_slug(): void
    {
        $catalog = app(MediaCatalog::class);
        $asset = $catalog->store(
            UploadedFile::fake()->image('post-3.webp', 40, 30),
            null,
            $this->admin->id,
        );
        $article = Article::factory()->create(['slug' => 'month-end-close-checklist']);

        $catalog->copyOnto($article, 'featured_image', $asset->id);

        $url = (string) $article->getFeaturedImageUrl();

        $this->assertStringContainsString('blogs/month-end-close-checklist/', $url);
        $this->assertStringContainsString('post-3.webp', $url);
        $this->assertStringNotContainsString('/conversions/', $url);
    }

    public function test_new_page_featured_image_uses_flat_slug_path(): void
    {
        $page = Page::query()->create([
            'title' => 'About',
            'slug' => 'about-us',
            'status' => 'draft',
        ]);

        $page->addMedia(UploadedFile::fake()->image('hero-banner.jpg', 120, 80))
            ->usingFileName('hero-banner.jpg')
            ->toMediaCollection('featured_image');

        $path = str_replace('\\', '/', (string) $page->getFirstMedia('featured_image')->getPathRelativeToRoot());
        $url = (string) $page->getFeaturedImageUrl();

        $this->assertStringEndsWith('pages/about-us/hero-banner.jpg', $path);
        $this->assertStringContainsString('hero-banner.jpg', $url);
        $this->assertStringNotContainsString('/conversions/', $url);
    }
}
