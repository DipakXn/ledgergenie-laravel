<?php

namespace App\Filament\Resources\CaseStudyResource\Pages;

use App\Filament\Concerns\SelectsLibraryMedia;
use App\Filament\Resources\CaseStudyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCaseStudy extends CreateRecord
{
    use SelectsLibraryMedia;

    protected static string $resource = CaseStudyResource::class;

    protected function afterCreate(): void
    {
        $this->attachPendingLibraryMedia();
    }
}
