<?php

namespace App\Filament\Pages;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use App\Models\WebsiteSetting;
use App\Services\MediaHelper;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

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

        $logoSetting = WebsiteSetting::where('key', 'logo')->first();
        $faviconSetting = WebsiteSetting::where('key', 'favicon')->first();

        $logoPath = $logoSetting?->hasMedia('logo')
            ? $logoSetting->getFirstMedia('logo')->getPathRelativeToRoot()
            : ($settings['logo_url'] ?? '');

        $faviconPath = $faviconSetting?->hasMedia('favicon')
            ? $faviconSetting->getFirstMedia('favicon')->getPathRelativeToRoot()
            : ($settings['favicon_url'] ?? '');

        $this->form->fill([
            'site_name'       => $settings['site_name']       ?? 'LedgerGenie',
            'logo'            => $logoPath,
            'favicon'         => $faviconPath,
            'logo_url'        => $settings['logo_url']        ?? '',
            'favicon_url'     => $settings['favicon_url']     ?? '',
            'contact_email'   => $settings['contact_email']   ?? '',
            'contact_phone'   => $settings['contact_phone']   ?? '',
            'contact_address' => $settings['contact_address'] ?? '',
            'social_linkedin' => $settings['social_linkedin'] ?? '',
            'social_twitter'  => $settings['social_twitter']  ?? '',
            'social_youtube'  => $settings['social_youtube']  ?? '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Branding & Media')
                    ->description('Core website name, logo, and favicon assets managed via Spatie Media Library')
                    ->icon('heroicon-o-building-office')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Site Name')
                            ->required()
                            ->maxLength(100)
                            ->columnSpanFull(),

                        FileUpload::make('logo')
                            ->label('Website Logo (Spatie Media Library)')
                            ->image()
                            ->disk('public')
                            ->directory('settings/logo')
                            ->preserveFilenames()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
                            ->maxSize(5120)
                            ->imageEditor()
                            ->downloadable()
                            ->openable()
                            ->helperText('Upload official website logo (PNG, SVG, WebP, JPG)'),

                        FileUpload::make('favicon')
                            ->label('Favicon (Spatie Media Library)')
                            ->image()
                            ->disk('public')
                            ->directory('settings/favicon')
                            ->preserveFilenames()
                            ->acceptedFileTypes(['image/x-icon', 'image/vnd.microsoft.icon', 'image/png', 'image/svg+xml'])
                            ->maxSize(2048)
                            ->downloadable()
                            ->openable()
                            ->helperText('Upload website favicon (.ico, .png, .svg)'),

                        TextInput::make('logo_url')
                            ->label('Direct Logo URL (Fallback)')
                            ->url()
                            ->placeholder('https://...')
                            ->helperText('Fallback direct URL if no file is uploaded'),

                        TextInput::make('favicon_url')
                            ->label('Direct Favicon URL (Fallback)')
                            ->url()
                            ->placeholder('https://...')
                            ->helperText('Fallback direct URL if no file is uploaded'),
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

        $logoRecord = WebsiteSetting::firstOrCreate(['key' => 'logo'], ['group' => 'general']);
        $faviconRecord = WebsiteSetting::firstOrCreate(['key' => 'favicon'], ['group' => 'general']);

        // Process Logo file ingestion preserving original filename with numeric suffix if needed
        $logoInput = $data['logo'] ?? null;
        if (is_array($logoInput)) {
            $logoInput = array_values($logoInput)[0] ?? null;
        }

        if (empty($logoInput)) {
            $logoRecord->clearMediaCollection('logo');
        } elseif ($logoInput instanceof \Illuminate\Http\UploadedFile) {
            $uniqueName = MediaHelper::getUniqueFileName($logoInput->getClientOriginalName(), 'logo');
            $logoRecord->clearMediaCollection('logo');
            $logoRecord->addMedia($logoInput)->usingFileName($uniqueName)->toMediaCollection('logo');
        } elseif (is_string($logoInput)) {
            $existingMediaRelPath = $logoRecord->getFirstMedia('logo')?->getPathRelativeToRoot();
            if ($logoInput !== $existingMediaRelPath && (Storage::disk('public')->exists($logoInput) || file_exists(storage_path('app/public/' . $logoInput)))) {
                $uniqueName = MediaHelper::getUniqueFileName($logoInput, 'logo');
                $logoRecord->clearMediaCollection('logo');
                $logoRecord->addMediaFromDisk($logoInput, 'public')->usingFileName($uniqueName)->toMediaCollection('logo');
            }
        }

        // Process Favicon file ingestion preserving original filename with numeric suffix if needed
        $faviconInput = $data['favicon'] ?? null;
        if (is_array($faviconInput)) {
            $faviconInput = array_values($faviconInput)[0] ?? null;
        }

        if (empty($faviconInput)) {
            $faviconRecord->clearMediaCollection('favicon');
        } elseif ($faviconInput instanceof \Illuminate\Http\UploadedFile) {
            $uniqueName = MediaHelper::getUniqueFileName($faviconInput->getClientOriginalName(), 'favicon');
            $faviconRecord->clearMediaCollection('favicon');
            $faviconRecord->addMedia($faviconInput)->usingFileName($uniqueName)->toMediaCollection('favicon');
        } elseif (is_string($faviconInput)) {
            $existingFaviconRelPath = $faviconRecord->getFirstMedia('favicon')?->getPathRelativeToRoot();
            if ($faviconInput !== $existingFaviconRelPath && (Storage::disk('public')->exists($faviconInput) || file_exists(storage_path('app/public/' . $faviconInput)))) {
                $uniqueName = MediaHelper::getUniqueFileName($faviconInput, 'favicon');
                $faviconRecord->clearMediaCollection('favicon');
                $faviconRecord->addMediaFromDisk($faviconInput, 'public')->usingFileName($uniqueName)->toMediaCollection('favicon');
            }
        }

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

        // Clear setting caches
        foreach (array_keys($settingsMap) as $key) {
            Cache::forget("setting:{$key}");
        }
        Cache::forget('setting:logo');
        Cache::forget('setting:favicon');

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
