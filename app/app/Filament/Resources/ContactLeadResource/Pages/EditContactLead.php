<?php

namespace App\Filament\Resources\ContactLeadResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\ContactLeadResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContactLead extends EditRecord
{
    protected static string $resource = ContactLeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
