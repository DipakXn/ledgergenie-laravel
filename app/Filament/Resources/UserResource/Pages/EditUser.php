<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\UserResource;
use App\Mail\UserTemporaryPasswordMail;
use App\Models\User;
use App\Support\Admin\UserAccountGuard;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): string | Htmlable
    {
        return 'Edit User';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('emailPasswordReset')
                ->label('Email password reset')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->visible(fn (): bool => $this->canSendPasswordResetEmail())
                ->requiresConfirmation()
                ->modalHeading('Email a new temporary password?')
                ->modalDescription('This generates a new password for this user and emails it to their sign-in address. They should change it after signing in.')
                ->modalSubmitActionLabel('Send email')
                ->action(fn () => $this->sendTemporaryPasswordEmail()),
            DeleteAction::make(),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()
                ->label('Save changes')
                ->color('success'),
            $this->getCancelFormAction(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $actor = auth()->user();
        $record = $this->getRecord();

        if ($actor instanceof User && $record instanceof User) {
            $data = UserAccountGuard::enforceAccountRules($actor, $record, $data);
        }

        if (isset($data['role'])) {
            UserResource::assertAssignableRole($data['role']);

            $newRole = $data['role'] instanceof UserRole
                ? $data['role']
                : UserRole::tryFrom((string) $data['role']);

            if (
                $record instanceof User
                && UserAccountGuard::isLastActiveSuperAdmin($record)
                && $newRole !== UserRole::SuperAdmin
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'role' => 'The last active super admin cannot be demoted.',
                ]);
            }

            $data['role'] = $data['role'] instanceof UserRole
                ? $data['role']->value
                : $data['role'];
        }

        return $data;
    }

    protected function canSendPasswordResetEmail(): bool
    {
        $actor = auth()->user();
        $record = $this->getRecord();

        if (! $actor instanceof User || ! $record instanceof User) {
            return false;
        }

        if (! $actor->can('update', $record)) {
            return false;
        }

        return $record->isActive() && filled($record->email);
    }

    protected function sendTemporaryPasswordEmail(): void
    {
        $record = $this->getRecord();

        if (! $record instanceof User || ! $this->canSendPasswordResetEmail()) {
            Notification::make()
                ->title('Unable to send password reset email.')
                ->danger()
                ->send();

            return;
        }

        $temporaryPassword = Str::password(16, symbols: true);

        try {
            $record->update(['password' => $temporaryPassword]);

            $loginUrl = url(UserResource::LOGIN_PATH);

            Mail::to($record->email)->send(
                new UserTemporaryPasswordMail($record, $temporaryPassword, $loginUrl),
            );

            Notification::make()
                ->title('Temporary password emailed')
                ->body('A new sign-in password was sent to '.$record->email.'.')
                ->success()
                ->send();
        } catch (Throwable $exception) {
            Log::warning('Failed to email temporary password to user {user_id}: {message}', [
                'user_id' => $record->getKey(),
                'message' => $exception->getMessage(),
            ]);

            Notification::make()
                ->title('Could not send password reset email')
                ->body('Check mail configuration and try again.')
                ->danger()
                ->send();
        }
    }
}