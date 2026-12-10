<?php

namespace Tests\Feature;

use App\Modules\Blog\Models\Article;
use App\Modules\Common\Models\Category;
use App\Modules\Common\TaxonomyType;
use App\Modules\KnowledgeBase\Models\KbArticle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class KnowledgeBaseCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_kb_article_attaches_knowledge_base_category(): void
    {
        $category = Category::factory()->knowledgeBase()->create([
            'name' => 'Getting started',
            'slug' => 'getting-started',
        ]);
        $article = KbArticle::factory()->create([
            'title' => 'Welcome',
            'slug' => 'welcome',
        ]);

        $article->categories()->attach($category);
        $article->refresh();

        $this->assertCount(1, $article->categories);
        $this->assertTrue($article->categories->contains($category));
        $this->assertSame(TaxonomyType::KNOWLEDGE_BASE, $article->categories->first()->type);
    }

    public function test_kb_article_cannot_attach_blog_category(): void
    {
        $blogCategory = Category::factory()->create([
            'name' => 'Blog tips',
            'slug' => 'blog-tips',
        ]);
        $article = KbArticle::factory()->create();

        try {
            $article->categories()->attach($blogCategory);
            $this->fail('A blog category was attached to a knowledge base article.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('categories', $exception->errors());
        }
    }

    public function test_blog_post_cannot_attach_knowledge_base_category(): void
    {
        $kbCategory = Category::factory()->knowledgeBase()->create([
            'name' => 'Account setup',
            'slug' => 'account-setup',
        ]);
        $post = Article::factory()->create();

        try {
            $post->categories()->attach($kbCategory);
            $this->fail('A knowledge base category was attached to a blog post.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('categories', $exception->errors());
        }
    }

    public function test_same_category_slug_allowed_for_blog_and_knowledge_base_types(): void
    {
        $blogCategory = Category::factory()->create([
            'name' => 'FAQ',
            'slug' => 'faq',
        ]);
        $kbCategory = Category::factory()->knowledgeBase()->create([
            'name' => 'FAQ',
            'slug' => 'faq',
        ]);

        $this->assertNotSame($blogCategory->id, $kbCategory->id);
        $this->assertSame(TaxonomyType::BLOG, $blogCategory->type);
        $this->assertSame(TaxonomyType::KNOWLEDGE_BASE, $kbCategory->type);
    }
}