<?php

namespace App\Support\Admin;

use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\CaseStudyResource;
use App\Filament\Resources\PageResource;
use App\Models\Page;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;

class FrontendAdminToolbarContext
{
    /**
     * @param  array<string, mixed>  $viewData
     * @return array{label: string, url: string}|null
     */
    public function resolveContextEdit(User $user, array $viewData): ?array
    {
        $routeName = request()->route()?->getName();

        if (in_array($routeName, ['blog.show', 'blog.preview'], true)) {
            $article = $viewData['article'] ?? null;

            if ($article instanceof Article && AdminCapabilities::allows($user, 'cms.articles')) {
                return [
                    'label' => 'Edit Post',
                    'url' => FilamentAdminPanel::url(fn () => ArticleResource::getUrl('edit', ['record' => $article])),
                ];
            }

            return null;
        }

        if (in_array($routeName, ['case-study.show', 'case-study.preview'], true)) {
            $caseStudy = $viewData['caseStudy'] ?? null;

            if ($caseStudy instanceof CaseStudy && AdminCapabilities::allows($user, 'cms.case_studies')) {
                return [
                    'label' => 'Edit Case Study',
                    'url' => FilamentAdminPanel::url(fn () => CaseStudyResource::getUrl('edit', ['record' => $caseStudy])),
                ];
            }

            return null;
        }

        $pageRoutes = ['home', 'pricing', 'why-us', 'privacy', 'terms', 'contact', 'page.show'];

        if (! in_array($routeName, $pageRoutes, true)) {
            return null;
        }

        $page = $viewData['page'] ?? null;

        if (! $page instanceof Page || ! AdminCapabilities::allows($user, 'cms.pages')) {
            return null;
        }

        return [
            'label' => 'Edit Page',
            'url' => FilamentAdminPanel::url(fn () => PageResource::getUrl('edit', ['record' => $page])),
        ];
    }
}