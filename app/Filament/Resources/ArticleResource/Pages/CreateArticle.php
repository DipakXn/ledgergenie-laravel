<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Concerns\SelectsLibraryMedia;
use App\Filament\Resources\ArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    use SelectsLibraryMedia;

    protected static string $resource = ArticleResource::class;

    protected function afterCreate(): void
    {
        $this->attachPendingLibraryMedia();
    }
}
