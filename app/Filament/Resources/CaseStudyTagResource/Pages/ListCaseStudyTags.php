<?php

namespace App\Filament\Resources\CaseStudyTagResource\Pages;

use App\Filament\Resources\CaseStudyTagResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCaseStudyTags extends ListRecords
{
    protected static string $resource = CaseStudyTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}