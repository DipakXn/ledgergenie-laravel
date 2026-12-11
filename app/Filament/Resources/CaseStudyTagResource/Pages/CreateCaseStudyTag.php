<?php

namespace App\Filament\Resources\CaseStudyTagResource\Pages;

use App\Filament\Resources\CaseStudyTagResource;
use App\Modules\Common\TaxonomyType;
use Filament\Resources\Pages\CreateRecord;

class CreateCaseStudyTag extends CreateRecord
{
    protected static string $resource = CaseStudyTagResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['type'] = TaxonomyType::CASE_STUDY;

        return $data;
    }
}