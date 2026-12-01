<?php

namespace App\Modules\Blog\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Blog\Models\Article;
use App\Modules\Common\Models\Category;
use App\Modules\Common\Models\Tag;
use App\Support\BlogTemplates;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Article::query()
            ->published()
            ->forListing()
            ->with(['author', 'categories', 'media'])
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $filtered = false;
        $category = $request->query('category');
        $tag = $request->query('tag');

        if (is_string($category) && $category !== '' && Category::query()->where('slug', $category)->exists()) {
            $query->whereHas('categories', fn ($categories) => $categories->where('slug', $category));
            $filtered = true;
        }

        if (is_string($tag) && $tag !== '' && Tag::query()->where('slug', $tag)->exists()) {
            $query->whereHas('tags', fn ($tags) => $tags->where('slug', $tag));
            $filtered = true;
        }

        $posts = $query->paginate(12)->withQueryString();
        $posts->withPath(route('blogs.index', absolute: false));

        $canonical = route('blogs.index');

        if (! $filtered && $posts->currentPage() > 1) {
            $canonical .= '?page='.$posts->currentPage();
        }

        $headLinks = [];

        if ($posts->previousPageUrl()) {
            $headLinks[] = ['rel' => 'prev', 'href' => $posts->previousPageUrl()];
        }

        if ($posts->nextPageUrl()) {
            $headLinks[] = ['rel' => 'next', 'href' => $posts->nextPageUrl()];
        }

        return BlogTemplates::renderListing([
            'posts' => $posts,
            'filtered' => $filtered,
            'headLinks' => $headLinks,
            'seoOverrides' => [
                'title' => 'Blog | LedgerGenie',
                'description' => 'Insights on bookkeeping automation, accounting workflows, and how CPA firms and growing businesses use LedgerGenie.',
                'canonical' => $canonical,
                'og_type' => 'website',
                'robots' => $filtered ? 'noindex, follow' : 'index, follow',
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $article = $this->articleQuery()->published()->where('slug', $slug)->firstOrFail();

        return $this->articleView($article, preview: false);
    }

    public function preview(string $slug): View
    {
        $article = $this->articleQuery()->where('slug', $slug)->firstOrFail();

        return $this->articleView($article, preview: true);
    }

    protected function articleQuery(): Builder
    {
        return Article::query()->with(['author', 'categories', 'tags', 'media']);
    }

    protected function articleView(Article $article, bool $preview): View
    {
        $overrides = [
            'og_type' => 'article',
            'author' => $article->byline(),
            'twitter_label1' => 'Written by',
            'twitter_data1' => $article->byline(),
            'twitter_label2' => 'Time to read',
            'twitter_data2' => $article->readingTimeLabel(),
        ];

        if ($preview) {
            $overrides['robots'] = 'noindex, nofollow';
        }

        return BlogTemplates::render($article, [
            'article' => $article,
            'related' => $article->relatedPosts(),
            'seoable' => $article,
            'seoOverrides' => $overrides,
            'isPreview' => $preview,
            'shareUrl' => $article->canonical_url ?: $article->publicUrl(),
        ]);
    }
}
