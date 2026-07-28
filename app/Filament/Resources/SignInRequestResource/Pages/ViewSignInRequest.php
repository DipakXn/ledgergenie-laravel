<?php

namespace App\Filament\Resources\SignInRequestResource\Pages;

use App\Filament\Resources\SignInRequestResource;
use Filament\Resources\Pages\ViewRecord;

class ViewSignInRequest extends ViewRecord
{
    protected static string $resource = SignInRequestResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Mark as read when viewed in Filament panel
        if (! $this->record->is_read) {
            $this->record->markAsRead();
        }

        return $data;
    }
}
