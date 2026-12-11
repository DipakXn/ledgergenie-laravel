<?php

namespace App\Modules\CaseStudies\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Modules\Common\Models\Category;
use App\Modules\Common\Models\Tag;
use App\Support\CaseStudyTemplates;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CaseStudyController extends Controller
{
    public function index(Request $request): View
    {
        $query = CaseStudy::query()
            ->published()
            ->forListing()
            ->with(['author', 'categories', 'media'])
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $filtered = false;
        $activeCategory = null;
        $activeTag = null;
        $category = $request->query('category');
        $tag = $request->query('tag');
        $search = $this->searchTerm($request->query('q'));

        if (is_string($category) && $category !== '' && Category::query()->forCaseStudy()->where('slug', $category)->exists()) {
            $query->whereHas('categories', fn ($categories) => $categories->where('slug', $category));
            $filtered = true;
            $activeCategory = $category;
        }

        if (is_string($tag) && $tag !== '' && Tag::query()->forCaseStudy()->where('slug', $tag)->exists()) {
            $query->whereHas('tags', fn ($tags) => $tags->where('slug', $tag));
            $filtered = true;
            $activeTag = $tag;
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function (Builder $matches) use ($like): void {
                $matches->where('title', 'like', $like)
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhere('author_name', 'like', $like)
                    ->orWhereHas('author', fn (Builder $author) => $author->where('name', 'like', $like));
            });
            $filtered = true;
        }

        $featured = null;

        if (! $filtered) {
            $featured = (clone $query)->first();

            if ($featured) {
                $query->whereKeyNot($featured->getKey());
            }
        }

        $studies = $query->paginate(6)->withQueryString();
        $studies->withPath(route('case-studies.index', absolute: false));

        $canonical = route('case-studies.index');

        if (! $filtered && $studies->currentPage() > 1) {
            $canonical .= '?page='.$studies->currentPage();
        }

        $headLinks = [];

        if ($studies->previousPageUrl()) {
            $headLinks[] = ['rel' => 'prev', 'href' => $studies->previousPageUrl()];
        }

        if ($studies->nextPageUrl()) {
            $headLinks[] = ['rel' => 'next', 'href' => $studies->nextPageUrl()];
        }

        return CaseStudyTemplates::renderListing([
            'studies' => $studies,
            'featured' => $featured,
            'categories' => $this->listingCategories(),
            'activeCategory' => $activeCategory,
            'activeTag' => $activeTag,
            'search' => $search,
            'filtered' => $filtered,
            'headLinks' => $headLinks,
            'seoOverrides' => [
                'title' => 'Case Studies | LedgerGenie',
                'description' => 'Customer success stories: how CPA firms and finance teams automate bookkeeping and close workflows with LedgerGenie.',
                'canonical' => $canonical,
                'og_type' => 'website',
                'robots' => $filtered ? 'noindex, follow' : 'index, follow',
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $caseStudy = $this->caseStudyQuery()->published()->where('slug', $slug)->firstOrFail();

        return $this->caseStudyView($caseStudy, preview: false);
    }

    public function preview(string $slug): View
    {
        $caseStudy = $this->caseStudyQuery()->where('slug', $slug)->firstOrFail();

        return $this->caseStudyView($caseStudy, preview: true);
    }

    protected function searchTerm(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $term = trim(preg_replace('/\s+/', ' ', $value) ?? '');

        return mb_substr($term, 0, 200);
    }

    /**
     * @return Collection<int, Category>
     */
    protected function listingCategories()
    {
        return Category::query()
            ->forCaseStudy()
            ->withCount(['caseStudies as published_count' => fn (Builder $caseStudies) => $caseStudies->published()])
            ->orderBy('name')
            ->get()
            ->filter(fn (Category $category): bool => (int) $category->published_count > 0)
            ->values();
    }

    protected function caseStudyQuery(): Builder
    {
        return CaseStudy::query()->with(['author', 'categories', 'tags', 'media']);
    }

    protected function caseStudyView(CaseStudy $caseStudy, bool $preview): View
    {
        $overrides = [
            'og_type' => 'article',
            'author' => $caseStudy->byline(),
            'twitter_label1' => 'Written by',
            'twitter_data1' => $caseStudy->byline(),
            'twitter_label2' => 'Time to read',
            'twitter_data2' => $caseStudy->readingTimeLabel(),
        ];

        if ($preview) {
            $overrides['robots'] = 'noindex, nofollow';
        }

        return CaseStudyTemplates::render($caseStudy, [
            'related' => $caseStudy->relatedCaseStudies(),
            'seoable' => $caseStudy,
            'seoOverrides' => $overrides,
            'isPreview' => $preview,
            'shareUrl' => $caseStudy->canonical_url ?: $caseStudy->publicUrl(),
        ]);
    }
}