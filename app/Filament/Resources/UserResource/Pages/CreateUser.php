<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['role'])) {
            UserResource::assertAssignableRole($data['role']);
            $data['role'] = $data['role'] instanceof UserRole
                ? $data['role']->value
                : $data['role'];
        }

        return $data;
    }
}