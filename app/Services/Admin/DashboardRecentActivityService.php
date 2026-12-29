<?php

namespace App\Services\Admin;

use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\CaseStudyResource;
use App\Filament\Resources\PageResource;
use App\Models\Page;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Support\Admin\AdminCapabilities;
class DashboardRecentActivityService
{
    public const LIMIT = 6;

    /**
     * @return list<array{type: string, type_label: string, title: string, status: string, status_label: string, updated_human: string, url: string}>
     */
    public function items(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        $items = collect();

        if (AdminCapabilities::allows($user, 'cms.articles')) {
            $items = $items->merge(
                Article::query()
                    ->orderByDesc('updated_at')
                    ->limit(self::LIMIT)
                    ->get()
                    ->map(fn (Article $article): array => $this->mapArticle($article))
            );
        }

        if (AdminCapabilities::allows($user, 'cms.case_studies')) {
            $items = $items->merge(
                CaseStudy::query()
                    ->orderByDesc('updated_at')
                    ->limit(self::LIMIT)
                    ->get()
                    ->map(fn (CaseStudy $caseStudy): array => $this->mapCaseStudy($caseStudy))
            );
        }

        if (AdminCapabilities::allows($user, 'cms.pages')) {
            $items = $items->merge(
                Page::query()
                    ->orderByDesc('updated_at')
                    ->limit(self::LIMIT)
                    ->get()
                    ->map(fn (Page $page): array => $this->mapPage($page))
            );
        }

        return $items
            ->sortByDesc(fn (array $row): int => strtotime((string) ($row['_updated_at'] ?? '')))
            ->take(self::LIMIT)
            ->map(fn (array $row): array => collect($row)->except('_updated_at')->all())
            ->values()
            ->all();
    }

    /**
     * @return array{type: string, type_label: string, title: string, status: string, status_label: string, updated_human: string, url: string, _updated_at: string}
     */
    protected function mapArticle(Article $article): array
    {
        $status = (string) $article->status;

        return [
            'type' => 'article',
            'type_label' => 'Blog post',
            'title' => $article->title,
            'status' => $status,
            'status_label' => ucfirst($status),
            'updated_human' => $article->updated_at?->diffForHumans() ?? '',
            'url' => ArticleResource::getUrl('edit', ['record' => $article]),
            '_updated_at' => $article->updated_at?->toIso8601String() ?? '',
        ];
    }

    /**
     * @return array{type: string, type_label: string, title: string, status: string, status_label: string, updated_human: string, url: string, _updated_at: string}
     */
    protected function mapCaseStudy(CaseStudy $caseStudy): array
    {
        $status = (string) $caseStudy->status;

        return [
            'type' => 'case_study',
            'type_label' => 'Case study',
            'title' => $caseStudy->title,
            'status' => $status,
            'status_label' => ucfirst($status),
            'updated_human' => $caseStudy->updated_at?->diffForHumans() ?? '',
            'url' => CaseStudyResource::getUrl('edit', ['record' => $caseStudy]),
            '_updated_at' => $caseStudy->updated_at?->toIso8601String() ?? '',
        ];
    }

    protected function mapPage(Page $page): array
    {
        $status = (string) $page->status;

        return [
            'type' => 'page',
            'type_label' => 'Page',
            'title' => $page->title,
            'status' => $status,
            'status_label' => ucfirst($status),
            'updated_human' => $page->updated_at?->diffForHumans() ?? '',
            'url' => PageResource::getUrl('edit', ['record' => $page]),
            '_updated_at' => $page->updated_at?->toIso8601String() ?? '',
        ];
    }
}