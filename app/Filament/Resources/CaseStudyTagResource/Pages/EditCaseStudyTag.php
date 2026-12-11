<?php

namespace App\Filament\Resources\CaseStudyTagResource\Pages;

use App\Filament\Resources\CaseStudyTagResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCaseStudyTag extends EditRecord
{
    protected static string $resource = CaseStudyTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}