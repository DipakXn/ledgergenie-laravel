<?php

namespace App\Filament\Resources\EmailLogResource\Pages;

use App\Filament\Resources\EmailLogResource;
use App\Models\EmailLog;
use App\Services\Mail\EmailResender;
use App\Services\Mail\MailErrorSanitizer;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use RuntimeException;
use Throwable;

class ViewEmailLog extends ViewRecord
{
    protected static string $resource = EmailLogResource::class;

    public function getHeading(): string | Htmlable | null
    {
        return 'SMTP Settings';
    }

    public function getSubheading(): string | Htmlable | null
    {
        return $this->record instanceof EmailLog
            ? ($this->record->subject ?: 'Email details')
            : 'Email details';
    }

    public function getPageClasses(): array
    {
        return [
            'fi-resource-view-record-page',
            'fi-resource-' . str_replace('/', '-', $this->getResource()::getSlug(Filament::getCurrentOrDefaultPanel())),
            "fi-resource-record-{$this->getRecord()->getKey()}",
            'lg-smtp-page',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('resend')
                ->label('Resend')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->visible(fn () => $this->record instanceof EmailLog && $this->record->canResend())
                ->requiresConfirmation()
                ->action(function () {
                    try {
                        app(EmailResender::class)->resend($this->record);

                        Notification::make()
                            ->title('Email resent')
                            ->success()
                            ->send();
                    } catch (RuntimeException $e) {
                        Notification::make()
                            ->title('Resend unavailable')
                            ->body($e->getMessage())
                            ->warning()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Resend failed')
                            ->body(app(MailErrorSanitizer::class)->sanitize($e))
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
