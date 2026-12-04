<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\MediaLibrary;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\TagResource;
use App\Models\User;
use App\Services\Admin\DashboardPublishingService;
use App\Support\Admin\AdminCapabilities;
use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected static ?int $sort = -10;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 1;

    protected string $view = 'filament.widgets.quick-actions';

    public static function canView(): bool
    {
        $user = auth()->user();

        if (! $user instanceof User || ! AdminCapabilities::allows($user, 'dashboard.view')) {
            return false;
        }

        return self::actionsFor($user) !== [];
    }

    /**
     * @return array<int, array{label: string, description: string, url: string, icon: string}>
     */
    public static function actionsFor(User $user): array
    {
        $actions = [];

        if (AdminCapabilities::allows($user, 'cms.articles')) {
            $actions[] = [
                'label' => 'New blog post',
                'description' => 'Draft or publish a post',
                'url' => ArticleResource::getUrl('create'),
                'icon' => 'heroicon-o-newspaper',
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.categories')) {
            $actions[] = [
                'label' => 'New category',
                'description' => 'Organize blog topics',
                'url' => CategoryResource::getUrl('create'),
                'icon' => 'heroicon-o-folder',
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.tags')) {
            $actions[] = [
                'label' => 'New tag',
                'description' => 'Add a blog tag',
                'url' => TagResource::getUrl('create'),
                'icon' => 'heroicon-o-tag',
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.pages')) {
            $actions[] = [
                'label' => 'New page',
                'description' => 'Create a CMS page',
                'url' => PageResource::getUrl('create'),
                'icon' => 'heroicon-o-document-text',
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.media_library')) {
            $actions[] = [
                'label' => 'Browse media',
                'description' => 'Upload or reuse assets',
                'url' => MediaLibrary::getUrl(),
                'icon' => 'heroicon-o-photo',
            ];
        }

        return $actions;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        /** @var User $user */
        $user = auth()->user();

        $coverage = app(DashboardPublishingService::class)->publishingCoverage($user);

        return [
            'actions' => self::actionsFor($user),
            'coverage' => $coverage,
        ];
    }
}