<?php

namespace App\Filament\Resources\CaseStudyCategoryResource\Pages;

use App\Filament\Resources\CaseStudyCategoryResource;
use App\Modules\Common\TaxonomyType;
use Filament\Resources\Pages\CreateRecord;

class CreateCaseStudyCategory extends CreateRecord
{
    protected static string $resource = CaseStudyCategoryResource::class;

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