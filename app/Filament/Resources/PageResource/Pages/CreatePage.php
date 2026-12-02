<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Concerns\SelectsLibraryMedia;
use App\Filament\Resources\PageResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    use SelectsLibraryMedia;

    protected static string $resource = PageResource::class;

    protected function afterCreate(): void
    {
        $this->attachPendingLibraryMedia();
    }
}
