<?php

namespace App\Support\Frontend;

use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use Illuminate\Support\Facades\Cache;

final class ResourcesMenuHighlights
{
    private const CACHE_TTL_SECONDS = 300;

    public static function latestArticle(): ?Article
    {
        return Cache::remember('frontend.resources-menu.latest-article', self::CACHE_TTL_SECONDS, function (): ?Article {
            return Article::query()
                ->published()
                ->forListing()
                ->with(['categories:id,name'])
                ->orderByDesc('published_at')
                ->first();
        });
    }

    public static function latestCaseStudy(): ?CaseStudy
    {
        return Cache::remember('frontend.resources-menu.latest-case-study', self::CACHE_TTL_SECONDS, function (): ?CaseStudy {
            return CaseStudy::query()
                ->published()
                ->forListing()
                ->with(['categories:id,name'])
                ->orderByDesc('published_at')
                ->first();
        });
    }
}