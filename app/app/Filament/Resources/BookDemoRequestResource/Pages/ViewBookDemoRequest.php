<?php

namespace App\Filament\Resources\BookDemoRequestResource\Pages;

use App\Filament\Resources\BookDemoRequestResource;
use Filament\Resources\Pages\ViewRecord;

class ViewBookDemoRequest extends ViewRecord
{
    protected static string $resource = BookDemoRequestResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Automatically mark as read when viewed in Filament panel
        if (! $this->record->is_read) {
            $this->record->markAsRead();
        }

        return $data;
    }
}
