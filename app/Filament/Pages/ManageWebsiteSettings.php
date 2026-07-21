<?php

namespace App\Filament\Pages;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use App\Models\WebsiteSetting;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class ManageWebsiteSettings extends Page
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Website Settings';

    protected static string | \UnitEnum | null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 20;

    protected string $view = 'filament.pages.manage-website-settings';

    public array $data = [];

    public function mount(): void
    {
        $settings = WebsiteSetting::all()->pluck('value', 'key')->toArray();

        $this->form->fill([
            'site_name'      => $settings['site_name']      ?? 'LedgerGenie',
            'logo_url'       => $settings['logo_url']       ?? '',
            'favicon_url'    => $settings['favicon_url']    ?? '',
            'contact_email'  => $settings['contact_email']  ?? '',
            'contact_phone'  => $settings['contact_phone']  ?? '',
            'contact_address'=> $settings['contact_address']?? '',
            'social_linkedin'=> $settings['social_linkedin']?? '',
            'social_twitter' => $settings['social_twitter'] ?? '',
            'social_youtube' => $settings['social_youtube'] ?? '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General')
                    ->description('Core website branding settings')
                    ->icon('heroicon-o-building-office')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Site Name')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('logo_url')
                            ->label('Logo URL')
                            ->url()
                            ->placeholder('https://...')
                            ->helperText('Direct URL to the logo image'),

                        TextInput::make('favicon_url')
                            ->label('Favicon URL')
                            ->url()
                            ->placeholder('https://...')
                            ->helperText('Direct URL to the favicon (.ico or .png)'),
                    ]),

                Section::make('Contact Details')
                    ->description('Contact information displayed in the footer and contact page')
                    ->icon('heroicon-o-envelope')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact_email')
                            ->label('Contact Email')
                            ->email()
                            ->maxLength(150),

                        TextInput::make('contact_phone')
                            ->label('Phone Number')
                            ->tel()
                            ->maxLength(50),

                        TextInput::make('contact_address')
                            ->label('Address')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),

                Section::make('Social Links')
                    ->description('Social media profile URLs')
                    ->icon('heroicon-o-share')
                    ->columns(2)
                    ->schema([
                        TextInput::make('social_linkedin')
                            ->label('LinkedIn URL')
                            ->url()
                            ->placeholder('https://linkedin.com/company/...'),

                        TextInput::make('social_twitter')
                            ->label('Twitter / X URL')
                            ->url()
                            ->placeholder('https://x.com/...'),

                        TextInput::make('social_youtube')
                            ->label('YouTube URL')
                            ->url()
                            ->placeholder('https://youtube.com/@...'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settingsMap = [
            'site_name'       => 'general',
            'logo_url'        => 'general',
            'favicon_url'     => 'general',
            'contact_email'   => 'contact',
            'contact_phone'   => 'contact',
            'contact_address' => 'contact',
            'social_linkedin' => 'social',
            'social_twitter'  => 'social',
            'social_youtube'  => 'social',
        ];

        foreach ($settingsMap as $key => $group) {
            WebsiteSetting::set($key, $data[$key] ?? null, $group);
        }

        // Clear all setting caches
        foreach (array_keys($settingsMap) as $key) {
            Cache::forget("setting:{$key}");
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
