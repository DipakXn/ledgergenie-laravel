<?php

namespace App\Support\Admin;

use App\Filament\Pages\MediaLibrary;
use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\TagResource;
use App\Models\User;

class AdminQuickActions
{
    /**
     * @return array<int, array{label: string, description: string, url: string, icon: string}>
     */
    public static function createActionsFor(User $user): array
    {
        $actions = [];

        if (AdminCapabilities::allows($user, 'cms.articles')) {
            $actions[] = [
                'label' => 'New blog post',
                'description' => 'Draft or publish a post',
                'url' => FilamentAdminPanel::url(fn () => ArticleResource::getUrl('create')),
                'icon' => 'heroicon-o-newspaper',
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.categories')) {
            $actions[] = [
                'label' => 'New category',
                'description' => 'Organize blog topics',
                'url' => FilamentAdminPanel::url(fn () => CategoryResource::getUrl('create')),
                'icon' => 'heroicon-o-folder',
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.tags')) {
            $actions[] = [
                'label' => 'New tag',
                'description' => 'Add a blog tag',
                'url' => FilamentAdminPanel::url(fn () => TagResource::getUrl('create')),
                'icon' => 'heroicon-o-tag',
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.pages')) {
            $actions[] = [
                'label' => 'New page',
                'description' => 'Create a CMS page',
                'url' => FilamentAdminPanel::url(fn () => PageResource::getUrl('create')),
                'icon' => 'heroicon-o-document-text',
            ];
        }

        if (AdminCapabilities::allows($user, 'cms.media_library')) {
            $actions[] = [
                'label' => 'Browse media',
                'description' => 'Upload or reuse assets',
                'url' => FilamentAdminPanel::url(fn () => MediaLibrary::getUrl()),
                'icon' => 'heroicon-o-photo',
            ];
        }

        return $actions;
    }

    /**
     * Toolbar-oriented subset without descriptions.
     *
     * @return array<int, array{label: string, url: string}>
     */
    public static function toolbarNewItemsFor(User $user): array
    {
        return array_map(
            static fn (array $action): array => [
                'label' => $action['label'],
                'url' => $action['url'],
            ],
            static::createActionsFor($user),
        );
    }
}