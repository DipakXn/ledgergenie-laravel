<?php

namespace App\Services\Admin;

use App\Filament\Pages\MediaLibrary;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\CaseStudyResource;
use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\TagResource;
use App\Filament\Resources\UserResource;
use App\Models\Page;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Modules\Common\Models\Category;
use App\Modules\Common\Models\Tag;
use App\Modules\Media\Models\MediaAsset;
use App\Support\Admin\AdminCapabilities;
use Illuminate\Support\Facades\Cache;

class DashboardPublishingService
{
    /**
     * @return list<array{key: string, label: string, icon: string, count: int, sublabel: string, sublabel_tone: string, url: ?string}>
     */
    public function metrics(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        $cacheKey = 'dashboard_publishing_metrics_'.$user->getKey().'_'.$user->role?->value;

        return Cache::remember($cacheKey, now()->addMinutes(5), fn (): array => $this->buildMetrics($user));
    }

    /**
     * @return array{percent: int, published: int, total: int, label: string}
     */
    public function publishingCoverage(?User $user): array
    {
        if ($user === null) {
            return ['percent' => 0, 'published' => 0, 'total' => 0, 'label' => '0 of 0 items live'];
        }

        $published = 0;
        $total = 0;

        if (AdminCapabilities::allows($user, 'cms.articles')) {
            $published += Article::query()->published()->count();
            $total += Article::query()->count();
        }

        if (AdminCapabilities::allows($user, 'cms.case_studies')) {
            $published += CaseStudy::query()->published()->count();
            $total += CaseStudy::query()->count();
        }

        if (AdminCapabilities::allows($user, 'cms.pages')) {
            $published += Page::query()->published()->count();
            $total += Page::query()->count();
        }

        $percent = $total > 0 ? (int) round(($published / $total) * 100) : 0;

        return [
            'percent' => $percent,
            'published' => $published,
            'total' => $total,
            'label' => "{$published} of {$total} items live",
        ];
    }

    /**
     * @return list<array{key: string, label: string, icon: string, count: int, sublabel: string, sublabel_tone: string, url: ?string}>
     */
    protected function buildMetrics(User $user): array
    {
        $metrics = [];

        if (AdminCapabilities::allows($user, 'cms.articles')) {
            $published = Article::query()->published()->count();
            $metrics[] = [
                'key' => 'articles',
                'label' => 'Blog posts',
                'icon' => 'heroicon-o-newspaper',
                'count' => $published,
                'sublabel' => $published.' published post'.($published === 1 ? '' : 's'),
                'sublabel_tone' => 'primary',
                'url' => ArticleResource::getUrl('index'),
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.case_studies')) {
            $published = CaseStudy::query()->published()->count();
            $metrics[] = [
                'key' => 'case_studies',
                'label' => 'Case studies',
                'icon' => 'heroicon-o-briefcase',
                'count' => $published,
                'sublabel' => $published.' published case stud'.($published === 1 ? 'y' : 'ies'),
                'sublabel_tone' => 'primary',
                'url' => CaseStudyResource::getUrl('index'),
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.categories')) {
            $count = Category::query()->forBlog()->count();
            $metrics[] = [
                'key' => 'categories',
                'label' => 'Categories',
                'icon' => 'heroicon-o-folder',
                'count' => $count,
                'sublabel' => $count.' blog categor'.($count === 1 ? 'y' : 'ies'),
                'sublabel_tone' => 'muted',
                'url' => CategoryResource::getUrl('index'),
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.tags')) {
            $count = Tag::query()->forBlog()->count();
            $metrics[] = [
                'key' => 'tags',
                'label' => 'Tags',
                'icon' => 'heroicon-o-tag',
                'count' => $count,
                'sublabel' => $count.' blog tag'.($count === 1 ? '' : 's'),
                'sublabel_tone' => 'muted',
                'url' => TagResource::getUrl('index'),
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.media_library')) {
            $count = MediaAsset::query()->count();
            $metrics[] = [
                'key' => 'media',
                'label' => 'Media library',
                'icon' => 'heroicon-o-photo',
                'count' => $count,
                'sublabel' => $count.' library asset'.($count === 1 ? '' : 's'),
                'sublabel_tone' => 'primary',
                'url' => MediaLibrary::getUrl(),
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.pages')) {
            $published = Page::query()->published()->count();
            $metrics[] = [
                'key' => 'pages',
                'label' => 'Pages',
                'icon' => 'heroicon-o-document-text',
                'count' => $published,
                'sublabel' => $published.' published page'.($published === 1 ? '' : 's'),
                'sublabel_tone' => 'muted',
                'url' => PageResource::getUrl('index'),
            ];
        }

        if (AdminCapabilities::allows($user, 'admin.users')) {
            $count = User::query()->count();
            $metrics[] = [
                'key' => 'users',
                'label' => 'Users',
                'icon' => 'heroicon-o-users',
                'count' => $count,
                'sublabel' => 'Dashboard seats',
                'sublabel_tone' => 'success',
                'url' => UserResource::getUrl('index'),
            ];
        }

        return $metrics;
    }
}