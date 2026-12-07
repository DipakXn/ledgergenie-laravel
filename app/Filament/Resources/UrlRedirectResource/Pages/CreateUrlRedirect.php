<?php

namespace App\Filament\Resources\UrlRedirectResource\Pages;

use App\Filament\Resources\UrlRedirectResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUrlRedirect extends CreateRecord
{
    protected static string $resource = UrlRedirectResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return UrlRedirectResource::validateFormData($data, $this->data ?? []);
    }
}
