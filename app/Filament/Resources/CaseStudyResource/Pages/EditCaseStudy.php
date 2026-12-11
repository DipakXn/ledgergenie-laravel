<?php

namespace App\Filament\Resources\CaseStudyResource\Pages;

use App\Filament\Concerns\SelectsLibraryMedia;
use App\Filament\Resources\CaseStudyResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCaseStudy extends EditRecord
{
    use SelectsLibraryMedia;

    protected static string $resource = CaseStudyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CaseStudyResource::viewAction(),
            CaseStudyResource::previewAction(),
            DeleteAction::make(),
        ];
    }
}
