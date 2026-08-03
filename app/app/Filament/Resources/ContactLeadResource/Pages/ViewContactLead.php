<?php

namespace App\Filament\Resources\ContactLeadResource\Pages;

use App\Filament\Resources\ContactLeadResource;
use App\Models\ContactLead;
use Filament\Resources\Pages\ViewRecord;

class ViewContactLead extends ViewRecord
{
    protected static string $resource = ContactLeadResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Mark as read when viewed
        if (! $this->record->is_read) {
            $this->record->markAsRead();
        }

        return $data;
    }
}
