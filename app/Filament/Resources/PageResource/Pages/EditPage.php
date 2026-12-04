<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Concerns\SelectsLibraryMedia;
use App\Filament\Resources\PageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    use SelectsLibraryMedia;

    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
