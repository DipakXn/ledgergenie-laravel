<?php

namespace App\Filament\Clusters\SmtpSettings\Pages;

use App\Enums\NotificationKey;
use App\Enums\SmtpAuthentication;
use App\Enums\SmtpEncryption;
use App\Filament\Clusters\SmtpSettings\Concerns\AuthorizesSmtpAccess;
use App\Filament\Clusters\SmtpSettings\SmtpSettingsCluster;
use App\Models\NotificationRecipientSetting;
use App\Models\SmtpSetting;
use App\Services\Mail\DynamicSmtpManager;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ManageSmtpConfiguration extends Page
{
    use AuthorizesSmtpAccess;
    use InteractsWithForms;

    protected static ?string $cluster = SmtpSettingsCluster::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Configuration';

    protected static ?string $title = 'SMTP Settings';

    protected static ?string $slug = 'configuration';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.clusters.smtp-settings.pages.manage-smtp-configuration';

    protected ?string $subheading = 'Configure outgoing mail delivery. Dynamic SMTP replaces .env only while it is enabled.';

    public array $data = [];

    protected function getHeaderActions(): array
    {
        return [
            Action::make('saveSettings')
                ->label('Save SMTP Settings')
                ->icon('heroicon-o-check')
                ->color('primary')
                ->action('save'),
        ];
    }

    public function mount(): void
    {
        $this->form->fill($this->formStateFromSettings());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Outgoing SMTP')
                    ->description('When enabled, these settings replace the .env mailer for every outgoing email, including queued work. When disabled, Laravel continues using MAIL_* from the environment.')
                    ->schema([
                        Toggle::make('enabled')
                            ->label('Enable Dynamic SMTP')
                            ->helperText('Leave disabled to keep the existing .env SMTP configuration.')
                            ->inline(false)
                            ->live()
                            ->columnSpanFull(),

                        Fieldset::make('Connection')
                            ->columns(2)
                            ->schema([
                                TextInput::make('host')
                                    ->label('SMTP Host')
                                    ->placeholder('smtp.gmail.com')
                                    ->maxLength(255)
                                    ->required(fn (Get $get) => (bool) $get('enabled')),

                                TextInput::make('port')
                                    ->label('SMTP Port')
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(65535)
                                    ->required(fn (Get $get) => (bool) $get('enabled')),
                            ]),

                        Fieldset::make('Security')
                            ->columns(2)
                            ->schema([
                                Select::make('encryption')
                                    ->label('Encryption / Security')
                                    ->options(SmtpEncryption::options())
                                    ->required()
                                    ->helperText('None uses smtp:// and never starts STARTTLS. SSL uses implicit TLS (smtps). TLS uses STARTTLS.'),

                                Select::make('authentication')
                                    ->label('Authentication')
                                    ->options(SmtpAuthentication::options())
                                    ->required()
                                    ->live()
                                    ->helperText('Auto uses the mechanisms advertised by the server, including CRAM-MD5.'),
                            ]),

                        Fieldset::make('Credentials')
                            ->columns(2)
                            ->schema([
                                TextInput::make('username')
                                    ->label('SMTP Username')
                                    ->maxLength(255)
                                    ->autocomplete(false),

                                TextInput::make('password')
                                    ->label('SMTP Password')
                                    ->password()
                                    ->revealable()
                                    ->autocomplete('new-password')
                                    ->helperText('Stored encrypted. Use the eye icon to show or hide the saved password.'),
                            ])
                            ->visible(fn (Get $get) => $get('authentication') !== SmtpAuthentication::None->value),

                        Fieldset::make('Sender')
                            ->columns(2)
                            ->schema([
                                TextInput::make('from_email')
                                    ->label('From Email')
                                    ->email()
                                    ->maxLength(255)
                                    ->required(fn (Get $get) => (bool) $get('enabled')),

                                TextInput::make('from_name')
                                    ->label('From Name')
                                    ->maxLength(255),
                            ]),
                    ])
                    ->columns(1),

                Section::make('Admin notification recipients')
                    ->description('These addresses receive internal form notifications. They are not the SMTP From address and are never the customer\'s email.')
                    ->schema([
                        TextInput::make('recipient_default')
                            ->label('Default admin recipient')
                            ->email()
                            ->maxLength(255)
                            ->helperText('Used when a form does not have its own override. Falls back to MAIL_ADMIN_ADDRESS.'),

                        TextInput::make('recipient_contact')
                            ->label('Contact form override')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('recipient_sign_in')
                            ->label('Sign-in / onboarding override')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('recipient_book_demo')
                            ->label('Book a demo override')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('recipient_newsletter')
                            ->label('Newsletter override')
                            ->email()
                            ->maxLength(255),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = SmtpSetting::query()->first() ?? new SmtpSetting;

        $payload = [
            'enabled' => (bool) ($data['enabled'] ?? false),
            'host' => $data['host'] ?? null,
            'port' => $data['port'] ?? null,
            'encryption' => $data['encryption'] ?? SmtpEncryption::Tls->value,
            'authentication' => $data['authentication'] ?? SmtpAuthentication::Auto->value,
            'username' => $data['username'] ?? null,
            'from_email' => $data['from_email'] ?? null,
            'from_name' => $data['from_name'] ?? null,
        ];

        if (filled($data['password'] ?? null)) {
            $payload['password'] = $data['password'];
        }

        $settings->fill($payload);
        $settings->save();
        SmtpSetting::flushCache();

        $this->saveRecipient(NotificationKey::Default, $data['recipient_default'] ?? null);
        $this->saveRecipient(NotificationKey::Contact, $data['recipient_contact'] ?? null);
        $this->saveRecipient(NotificationKey::SignIn, $data['recipient_sign_in'] ?? null);
        $this->saveRecipient(NotificationKey::BookDemo, $data['recipient_book_demo'] ?? null);
        $this->saveRecipient(NotificationKey::Newsletter, $data['recipient_newsletter'] ?? null);

        app(DynamicSmtpManager::class)->applyToRuntime();

        $this->form->fill($this->formStateFromSettings());

        Notification::make()
            ->title('SMTP settings saved')
            ->success()
            ->send();
    }

    /**
     * @return array<string, mixed>
     */
    protected function formStateFromSettings(): array
    {
        $settings = SmtpSetting::query()->first() ?? SmtpSetting::current();

        return [
            'enabled' => (bool) $settings->enabled,
            'host' => $settings->host,
            'port' => $settings->port ?: 587,
            'encryption' => $settings->encryption?->value ?? SmtpEncryption::Tls->value,
            'authentication' => $settings->authentication?->value ?? SmtpAuthentication::Auto->value,
            'username' => $settings->username,
            'password' => $this->adminVisiblePassword($settings),
            'from_email' => $settings->from_email,
            'from_name' => $settings->from_name,
            'recipient_default' => NotificationRecipientSetting::emailFor(NotificationKey::Default),
            'recipient_contact' => NotificationRecipientSetting::emailFor(NotificationKey::Contact),
            'recipient_sign_in' => NotificationRecipientSetting::emailFor(NotificationKey::SignIn),
            'recipient_book_demo' => NotificationRecipientSetting::emailFor(NotificationKey::BookDemo),
            'recipient_newsletter' => NotificationRecipientSetting::emailFor(NotificationKey::Newsletter),
        ];
    }

    protected function adminVisiblePassword(SmtpSetting $settings): string
    {
        if (! static::canAccess() || ! $settings->exists || ! $settings->hasStoredPassword()) {
            return '';
        }

        try {
            return (string) $settings->password;
        } catch (\Throwable) {
            return '';
        }
    }

    protected function saveRecipient(NotificationKey $key, ?string $email): void
    {
        NotificationRecipientSetting::query()->updateOrCreate(
            ['notification_key' => $key->value],
            [
                'email' => filled($email) ? $email : null,
                'label' => $key->label(),
            ]
        );
    }
}
