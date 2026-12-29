<?php

namespace App\Filament\Resources\UrlRedirectResource\Pages;

use App\Filament\Resources\UrlRedirectResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditUrlRedirect extends EditRecord
{
    protected static string $resource = UrlRedirectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            RestoreAction::make(),
            ForceDeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        return UrlRedirectResource::validateFormData($data, $this->data ?? [], (int) $this->getRecord()->getKey());
    }
}
