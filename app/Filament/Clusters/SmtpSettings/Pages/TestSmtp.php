<?php

namespace App\Filament\Clusters\SmtpSettings\Pages;

use App\Filament\Clusters\SmtpSettings\Concerns\AuthorizesSmtpAccess;
use App\Filament\Clusters\SmtpSettings\SmtpSettingsCluster;
use App\Mail\TestSmtpMail;
use App\Services\Mail\DynamicSmtpManager;
use App\Services\Mail\MailErrorSanitizer;
use App\Services\Mail\OutboundMail;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class TestSmtp extends Page
{
    use AuthorizesSmtpAccess;
    use InteractsWithForms;

    protected static ?string $cluster = SmtpSettingsCluster::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-paper-airplane';

    protected static ?string $navigationLabel = 'Test SMTP';

    protected static ?string $title = 'SMTP Settings';

    protected static ?string $slug = 'test-smtp';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.clusters.smtp-settings.pages.test-smtp';

    protected ?string $subheading = 'Send a test message immediately. This action is never queued.';

    public array $data = [];

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sendTestEmail')
                ->label('Send test email')
                ->icon('heroicon-o-paper-airplane')
                ->color('primary')
                ->action('sendTest'),
        ];
    }

    public function mount(): void
    {
        $this->form->fill([
            'recipient' => auth()->user()?->email,
            'subject' => 'SMTP test',
            'message' => 'This is a LedgerGenie SMTP test message. If you received it, the active mail configuration is working.',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Send a test email')
                    ->description('The test email is sent immediately and is not queued. It uses Dynamic SMTP when that is enabled, otherwise the current .env mailer. One send creates exactly one Email Log.')
                    ->schema([
                        TextInput::make('recipient')
                            ->label('Test recipient email')
                            ->email()
                            ->required()
                            ->maxLength(255),

                        TextInput::make('subject')
                            ->label('Subject')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('message')
                            ->label('Message')
                            ->required()
                            ->rows(6)
                            ->maxLength(5000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $manager = app(DynamicSmtpManager::class);

        return [
            'smtpEnabled' => $manager->isEnabled(),
            'smtpSummary' => $manager->connectionSummary()['summary'] ?? null,
        ];
    }

    public function sendTest(): void
    {
        $data = $this->form->getState();
        $rateLimitKey = 'smtp-test:'.(auth()->id() ?? request()->ip());

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            Notification::make()
                ->title('Too many test emails')
                ->body('Please wait a minute before sending another test.')
                ->danger()
                ->send();

            return;
        }

        RateLimiter::hit($rateLimitKey, 60);

        try {
            app(OutboundMail::class)->send(
                $data['recipient'],
                new TestSmtpMail($data['subject'], $data['message'])
            );

            Notification::make()
                ->title('Test email sent')
                ->body('The message was sent immediately using the currently active SMTP configuration. Check Email Logs for the result.')
                ->success()
                ->send();
        } catch (Throwable $e) {
            Notification::make()
                ->title('Test email failed')
                ->body(app(MailErrorSanitizer::class)->sanitize($e))
                ->danger()
                ->send();
        }
    }
}
