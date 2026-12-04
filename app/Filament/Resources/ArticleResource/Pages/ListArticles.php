<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use App\Filament\Resources\ArticleResource\Widgets\ArticleStats;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListArticles extends ListRecords
{
    protected static string $resource = ArticleResource::class;

    public function getSubheading(): string|Htmlable|null
    {
        return 'Blog posts, categories, and publishing status.';
    }

    /**
     * @return int | array<string, int | null>
     */
    public function getHeaderWidgetsColumns(): int|array
    {
        return 4;
    }

    /**
     * @return array<class-string>
     */
    protected function getHeaderWidgets(): array
    {
        return [
            ArticleStats::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
