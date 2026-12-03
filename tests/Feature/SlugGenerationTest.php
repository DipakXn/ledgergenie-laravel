<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Modules\Blog\Models\Article;
use App\Modules\Common\Models\Category;
use App\Modules\Common\Models\Tag;
use App\Modules\Common\TaxonomyType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SlugGenerationTest extends TestCase
{
    use RefreshDatabase;
    public function test_unlocked_draft_article_regenerates_slug_when_title_changes(): void
    {
        $article = Article::factory()->create([
            'title' => 'Original title',
            'slug' => 'original-title',
            'slug_is_locked' => false,
            'status' => 'draft',
        ]);

        $article->title = 'Updated title';
        $article->save();

        $this->assertSame('updated-title', $article->fresh()->slug);
    }

    public function test_locked_draft_article_keeps_slug_when_title_changes(): void
    {
        $article = Article::factory()->create([
            'title' => 'Original title',
            'slug' => 'custom-slug',
            'slug_is_locked' => true,
            'status' => 'draft',
        ]);

        $article->title = 'Updated title';
        $article->save();

        $this->assertSame('custom-slug', $article->fresh()->slug);
    }

    public function test_published_article_rejects_slug_change(): void
    {
        $article = Article::factory()->published()->create([
            'title' => 'Published post',
            'slug' => 'published-post',
            'slug_is_locked' => true,
        ]);

        $article->slug = 'new-slug';

        $this->expectException(ValidationException::class);
        $article->save();
    }

    public function test_published_article_allows_title_change_without_slug_change(): void
    {
        $article = Article::factory()->published()->create([
            'title' => 'Published post',
            'slug' => 'published-post',
            'slug_is_locked' => true,
        ]);

        $article->title = 'New display title';
        $article->save();

        $article->refresh();
        $this->assertSame('published-post', $article->slug);
        $this->assertSame('New display title', $article->title);
    }

    public function test_auto_slug_uses_numeric_suffix_on_collision(): void
    {
        Article::factory()->create([
            'title' => 'Collision',
            'slug' => 'collision',
            'slug_is_locked' => true,
            'status' => 'draft',
        ]);

        $second = Article::factory()->create([
            'title' => 'Collision',
            'slug' => '',
            'slug_is_locked' => false,
            'status' => 'draft',
        ]);

        $this->assertSame('collision-1', $second->slug);
    }

    public function test_duplicate_locked_slug_is_rejected(): void
    {
        Article::factory()->create([
            'title' => 'First post',
            'slug' => 'same-slug',
            'slug_is_locked' => true,
        ]);

        $this->expectException(ValidationException::class);

        Article::factory()->create([
            'title' => 'Second post',
            'slug' => 'same-slug',
            'slug_is_locked' => true,
        ]);
    }

    public function test_page_reserved_blog_slug_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        Page::query()->create([
            'title' => 'Blog',
            'slug' => 'blog',
            'slug_is_locked' => true,
            'template' => 'home',
            'status' => 'draft',
        ]);
    }

    public function test_page_home_slug_normalization(): void
    {
        $page = Page::query()->create([
            'title' => 'Home',
            'slug' => '/',
            'slug_is_locked' => true,
            'template' => 'home',
            'status' => 'draft',
        ]);

        $this->assertSame('/', $page->fresh()->slug);
    }

    public function test_category_slug_scoped_uniqueness_suffix(): void
    {
        Category::factory()->create([
            'name' => 'Automation',
            'slug' => 'automation',
            'slug_is_locked' => true,
            'type' => TaxonomyType::BLOG,
        ]);

        $second = Category::factory()->create([
            'name' => 'Automation',
            'slug' => '',
            'slug_is_locked' => false,
            'type' => TaxonomyType::BLOG,
        ]);

        $this->assertSame('automation-1', $second->slug);
    }

    public function test_new_taxonomy_record_defaults_to_unlocked_slug(): void
    {
        $tag = Tag::factory()->create([
            'name' => 'Payroll',
            'slug' => 'payroll',
            'type' => TaxonomyType::BLOG,
        ]);

        $this->assertFalse($tag->fresh()->slug_is_locked);
    }

    public function test_scheduled_article_rejects_slug_change(): void
    {
        $article = Article::factory()->create([
            'title' => 'Scheduled',
            'slug' => 'scheduled-post',
            'slug_is_locked' => true,
            'status' => 'scheduled',
            'published_at' => now()->addDay(),
        ]);

        $article->slug = 'another-slug';

        $this->expectException(ValidationException::class);
        $article->save();
    }
}