<?php

namespace App\Filament\Pages;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\HtmlString;
use App\Filament\Concerns\SelectsLibraryMedia;
use App\Support\Admin\AdminCapabilities;
use App\Filament\Forms\MediaLibraryPicker;
use App\Models\MaintenanceActionLog;
use App\Models\WebsiteSetting;
use App\Services\ApplicationCacheService;
use App\Services\Maintenance\CompiledViewsService;
use App\Services\Maintenance\MaintenanceAuditLogger;
use App\Services\Maintenance\MaintenancePathGuard;
use App\Modules\Media\Models\MediaAsset;
use App\Services\MediaHelper;
use Filament\Actions\Action;
use App\Services\Sitemap\SitemapService;
use App\Services\Sitemap\SitemapSettings;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Storage;

class ManageWebsiteSettings extends Page
{
    use InteractsWithForms;
    use SelectsLibraryMedia;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Website Settings';

    protected static string | \UnitEnum | null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 20;

    protected ?string $subheading = 'Manage your website configuration, SEO, analytics and more.';

    protected string $view = 'filament.pages.manage-website-settings';

    public array $data = [];

    public static function canAccess(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'admin.website_settings');
    }

    public static function canPerformMaintenanceActions(): bool
    {
        return AdminCapabilities::allows(auth()->user(), 'admin.website_settings_maintenance');
    }

    public static function canClearApplicationCache(): bool
    {
        return static::canPerformMaintenanceActions();
    }

    public static function canClearCompiledViews(): bool
    {
        return static::canPerformMaintenanceActions()
            && app(MaintenancePathGuard::class)->canRunCompiledViewClear();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('saveSettings')
                ->label('Save Changes')
                ->icon('heroicon-o-check')
                ->color('primary')
                ->action('save'),
            Action::make('clearCache')
                ->label('Clear Cache')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->visible(fn (): bool => static::canClearApplicationCache())
                ->requiresConfirmation()
                ->modalHeading('Clear application cache?')
                ->modalDescription('This removes all cached application data from the configured cache store. Sessions, jobs, database content, and other non-cache tables are not affected.')
                ->modalSubmitActionLabel('Yes, clear cache')
                ->action(fn () => $this->clearApplicationCache()),

            Action::make('clearCompiledViews')
                ->label('Clear Compiled Views')
                ->icon('heroicon-o-document-text')
                ->color('warning')
                ->visible(fn (): bool => static::canClearCompiledViews())
                ->requiresConfirmation()
                ->modalHeading('Clear compiled views?')
                ->modalDescription('This removes compiled Blade files from storage so templates are rebuilt on the next request. Application cache, routes, config, and database content are not affected.')
                ->modalSubmitActionLabel('Yes, clear compiled views')
                ->action(fn () => $this->clearCompiledViews()),
        ];
    }

    public function clearApplicationCache(): void
    {
        if (! static::canClearApplicationCache()) {
            Notification::make()
                ->title('You are not authorized to clear the application cache.')
                ->danger()
                ->send();

            return;
        }

        try {
            app(ApplicationCacheService::class)->clearApplicationCache();
        } catch (\Throwable $e) {
            report($e);

            Notification::make()
                ->title('Failed to clear cache')
                ->body('Please try again or check the application logs.')
                ->danger()
                ->send();

            return;
        }

        app(MaintenanceAuditLogger::class)->log(
            MaintenanceActionLog::ACTION_APPLICATION_CACHE,
            auth()->user(),
        );

        Notification::make()
            ->title('Application cache cleared successfully')
            ->success()
            ->send();
    }

    public function clearCompiledViews(): void
    {
        if (! static::canClearCompiledViews()) {
            Notification::make()
                ->title('You are not authorized to clear compiled views, or the server cannot write to the required directories.')
                ->danger()
                ->send();

            return;
        }

        try {
            app(CompiledViewsService::class)->clearCompiledViews();
        } catch (\Throwable $e) {
            report($e);

            Notification::make()
                ->title('Failed to clear compiled views')
                ->body('Please try again or check the application logs.')
                ->danger()
                ->send();

            return;
        }

        app(MaintenanceAuditLogger::class)->log(
            MaintenanceActionLog::ACTION_COMPILED_VIEWS,
            auth()->user(),
        );

        Notification::make()
            ->title('Compiled views cleared successfully')
            ->success()
            ->send();
    }

    public function mount(): void
    {
        $settings = WebsiteSetting::all()->pluck('value', 'key')->toArray();

        // Helper to retrieve Spatie Media relative paths if present
        $getMediaRelPath = function (string $key) use ($settings) {
            $record = WebsiteSetting::where('key', $key)->first();
            if ($record && $record->hasMedia($key)) {
                return $record->getFirstMedia($key)->getPathRelativeToRoot();
            }
            return $settings["{$key}_url"] ?? '';
        };

        $this->form->fill([
            // General Branding & Contact
            'site_name'                 => $settings['site_name']                 ?? 'LedgerGenie',
            'logo'                      => $getMediaRelPath('logo'),
            'favicon'                   => $getMediaRelPath('favicon'),
            'apple_touch_icon'          => $getMediaRelPath('apple_touch_icon'),
            'logo_url'                  => $settings['logo_url']                  ?? '',
            'favicon_url'               => $settings['favicon_url']               ?? '',
            'apple_touch_icon_url'      => $settings['apple_touch_icon_url']      ?? '',
            'contact_email'             => $settings['contact_email']             ?? '',
            'contact_phone'             => $settings['contact_phone']             ?? '',
            'contact_address'           => $settings['contact_address']           ?? '',
            'social_linkedin'           => $settings['social_linkedin']           ?? '',
            'social_facebook'           => $settings['social_facebook']           ?? '',
            'social_instagram'          => $settings['social_instagram']          ?? '',
            'social_twitter'            => $settings['social_twitter']            ?? '',
            'social_youtube'            => $settings['social_youtube']            ?? '',

            // General SEO Defaults
            'seo_default_title'         => $settings['seo_default_title']         ?? 'Ledger Genie | AI Bookkeeping Automation for CPA Firms and SMBs',
            'seo_default_description'   => $settings['seo_default_description']   ?? 'Built for CPA firms and growing SMBs - Ledger Genie automates 90% of bookkeeping with AI-driven categorization, intelligent reconciliation, and real-time QuickBooks sync. Manage multiple clients effortlessly.',
            'seo_default_author'        => $settings['seo_default_author']        ?? 'LedgerGenie Team',
            'seo_default_publisher'     => $settings['seo_default_publisher']     ?? 'LedgerGenie',
            'seo_default_language'      => $settings['seo_default_language']      ?? 'en-US',
            'seo_default_charset'       => $settings['seo_default_charset']       ?? 'UTF-8',
            'seo_default_viewport'      => $settings['seo_default_viewport']      ?? 'width=device-width, initial-scale=1',
            'seo_theme_color'           => $settings['seo_theme_color']           ?? '#2e2e80',
            'seo_xfn_profile'           => $settings['seo_xfn_profile']           ?? 'https://gmpg.org/xfn/11',
            'seo_apple_mobile_web_app_title' => $settings['seo_apple_mobile_web_app_title'] ?? 'Ledger Genie',

            // Open Graph Defaults
            'og_site_name'              => $settings['og_site_name']              ?? 'LedgerGenie.Ai',
            'og_locale'                 => $settings['og_locale']                 ?? 'en_US',
            'og_type'                   => $settings['og_type']                   ?? 'website',
            'og_image'                  => $getMediaRelPath('og_image'),
            'og_default_image_url'      => $settings['og_default_image_url']      ?? '',
            'og_default_image_alt'      => $settings['og_default_image_alt']      ?? 'LedgerGenie - Intelligent Bookkeeping Automation',
            'og_image_width'            => $settings['og_image_width']            ?? '1200',
            'og_image_height'           => $settings['og_image_height']           ?? '630',

            // Twitter Defaults
            'twitter_card_type'         => $settings['twitter_card_type']         ?? 'summary_large_image',
            'twitter_site'              => $settings['twitter_site']              ?? '@ledgergenie',
            'twitter_creator'           => $settings['twitter_creator']           ?? '@ledgergenie',
            'twitter_image'             => $getMediaRelPath('twitter_image'),
            'twitter_default_image_url' => $settings['twitter_default_image_url'] ?? '',
            'twitter_default_image_alt' => $settings['twitter_default_image_alt'] ?? '',
            'twitter_label1'            => $settings['twitter_label1']            ?? 'Written by',
            'twitter_data1'             => $settings['twitter_data1']             ?? 'ledgergenie_admin',
            'twitter_label2'            => $settings['twitter_label2']            ?? 'Time to read',
            'twitter_data2'             => $settings['twitter_data2']             ?? '9 minutes',

            // Robots Directives
            'robots_default_index'      => $settings['robots_default_index']      ?? 'index',
            'robots_default_follow'     => $settings['robots_default_follow']     ?? 'follow',
            'robots_max_snippet'        => $settings['robots_max_snippet']        ?? '-1',
            'robots_max_video_preview'  => $settings['robots_max_video_preview']  ?? '-1',
            'robots_max_image_preview'  => $settings['robots_max_image_preview']  ?? 'large',
            'robots_txt'                => $settings['robots_txt']                ?? '',
            'sitemap_xml'               => $settings['sitemap_xml']               ?? '',
            'llms_txt'                  => $settings['llms_txt']                  ?? '',

            // Sitemap
            ...app(SitemapSettings::class)->toFormDefaults(),

            // Analytics & Scripts
            'google_analytics_id'       => $settings['google_analytics_id']       ?? '',
            'google_tag_manager_id'     => $settings['google_tag_manager_id']     ?? '',
            'google_site_verification'  => $settings['google_site_verification']  ?? '',
            'bing_site_verification'    => $settings['bing_site_verification']    ?? '',
            'custom_head_code'          => $settings['custom_head_code']          ?? '',
            'custom_body_end_code'      => $settings['custom_body_end_code']      ?? '',
            'calendly_meeting_url'      => $settings['calendly_meeting_url']      ?? '',
            'calendly_api_token'        => app(\App\Services\Calendly\CalendlySettings::class)->apiToken() ?? '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings Group')
                    ->columnSpanFull()
                    ->tabs([
                        // TAB 1: GENERAL BRANDING & MEDIA
                        Tab::make('General & Branding')
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                Section::make('Brand & Logo Assets')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('site_name')
                                            ->label('Site Name')
                                            ->required()
                                            ->maxLength(100)
                                            ->columnSpanFull(),

                                        FileUpload::make('logo')
                                            ->label('Website Logo (Spatie Media Library)')
                                            ->hintAction(fn (FileUpload $component): Action => MediaLibraryPicker::forField($component))
                                            ->image()
                                            ->disk(config('media-library.disk_name', 'media'))
                                            ->directory('settings/logo')
                                            ->preserveFilenames()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
                                            ->maxSize(5120)
                                            ->imageEditor()
                                            ->downloadable()
                                            ->openable(),

                                        TextInput::make('logo_url')
                                            ->label('Direct Logo URL (Fallback)')
                                            ->url()
                                            ->placeholder('https://...'),
                                    ]),

                                Section::make('Favicon & App Icons')
                                    ->columns(2)
                                    ->schema([
                                        FileUpload::make('favicon')
                                            ->label('Favicon (.ico, .png, .svg)')
                                            ->hintAction(fn (FileUpload $component): Action => MediaLibraryPicker::forField($component))
                                            ->image()
                                            ->disk(config('media-library.disk_name', 'media'))
                                            ->directory('settings/favicon')
                                            ->preserveFilenames()
                                            ->acceptedFileTypes(['image/x-icon', 'image/vnd.microsoft.icon', 'image/png', 'image/svg+xml'])
                                            ->maxSize(2048),

                                        FileUpload::make('apple_touch_icon')
                                            ->label('Apple Touch Icon (180x180 PNG)')
                                            ->hintAction(fn (FileUpload $component): Action => MediaLibraryPicker::forField($component))
                                            ->image()
                                            ->disk(config('media-library.disk_name', 'media'))
                                            ->directory('settings/apple_touch_icon')
                                            ->preserveFilenames()
                                            ->acceptedFileTypes(['image/png', 'image/webp', 'image/svg+xml'])
                                            ->maxSize(2048),

                                        TextInput::make('favicon_url')
                                            ->label('Direct Favicon URL (Fallback)')
                                            ->url(),

                                        TextInput::make('apple_touch_icon_url')
                                            ->label('Direct Apple Touch Icon URL (Fallback)')
                                            ->url(),
                                    ]),

                                Section::make('Contact Details & Social Links')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('contact_email')
                                            ->label('Contact Email')
                                            ->email(),

                                        TextInput::make('contact_phone')
                                            ->label('Phone Number')
                                            ->tel(),

                                        TextInput::make('contact_address')
                                            ->label('Address')
                                            ->columnSpanFull(),

                                        TextInput::make('social_linkedin')
                                            ->label('LinkedIn URL')
                                            ->url(),

                                        TextInput::make('social_facebook')
                                            ->label('Facebook URL')
                                            ->url(),

                                        TextInput::make('social_instagram')
                                            ->label('Instagram URL')
                                            ->url(),

                                        TextInput::make('social_twitter')
                                            ->label('Twitter / X URL')
                                            ->url(),

                                        TextInput::make('social_youtube')
                                            ->label('YouTube URL')
                                            ->url()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // TAB 2: GLOBAL SEO DEFAULTS
                        Tab::make('Global SEO Defaults')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Section::make('General Metadata Defaults')
                                    ->description('Default meta values automatically used when specific page SEO fields are empty')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('seo_default_title')
                                            ->label('Default SEO Title')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),

                                        Textarea::make('seo_default_description')
                                            ->label('Default Meta Description')
                                            ->required()
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull(),

                                        TextInput::make('seo_default_author')
                                            ->label('Default Author')
                                            ->maxLength(100),

                                        TextInput::make('seo_default_publisher')
                                            ->label('Default Publisher')
                                            ->maxLength(100),

                                        TextInput::make('seo_default_language')
                                            ->label('Default Language')
                                            ->default('en-US')
                                            ->required(),

                                        TextInput::make('seo_default_charset')
                                            ->label('Default Charset')
                                            ->default('UTF-8')
                                            ->required(),

                                        TextInput::make('seo_default_viewport')
                                            ->label('Default Viewport')
                                            ->default('width=device-width, initial-scale=1')
                                            ->required(),

                                        ColorPicker::make('seo_theme_color')
                                            ->label('Theme Color')
                                            ->default('#2e2e80')
                                            ->hex()
                                            ->helperText('Used for browser chrome and theme-color meta.'),

                                        TextInput::make('seo_xfn_profile')
                                            ->label('XFN Profile URL')
                                            ->url()
                                            ->default('https://gmpg.org/xfn/11')
                                            ->helperText('Renders <link rel="profile">. Leave the live default unless you have a custom XFN profile.'),

                                        TextInput::make('seo_apple_mobile_web_app_title')
                                            ->label('Apple Mobile Web App Title')
                                            ->maxLength(50)
                                            ->default('Ledger Genie')
                                            ->helperText('Used by iOS when the site is added to the Home Screen.'),
                                    ]),
                            ]),

                        // TAB 3: OPEN GRAPH & TWITTER DEFAULTS
                        Tab::make('Open Graph & Social')
                            ->icon('heroicon-o-share')
                            ->schema([
                                Section::make('Open Graph Defaults')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('og_site_name')
                                            ->label('OG Site Name')
                                            ->default('LedgerGenie.Ai')
                                            ->required(),

                                        TextInput::make('og_locale')
                                            ->label('OG Locale')
                                            ->default('en_US')
                                            ->required(),

                                        Select::make('og_type')
                                            ->label('Default OG Type')
                                            ->options([
                                                'website' => 'Website',
                                                'article' => 'Article',
                                                'business.business' => 'Business',
                                            ])
                                            ->default('website')
                                            ->required(),

                                        TextInput::make('og_default_image_alt')
                                            ->label('Default OG Image Alt Text')
                                            ->maxLength(255),

                                        TextInput::make('og_image_width')
                                            ->label('OG Image Width (px)')
                                            ->numeric()
                                            ->default(1200)
                                            ->helperText('Used when the uploaded image dimensions cannot be detected. Live reference: 1264.'),

                                        TextInput::make('og_image_height')
                                            ->label('OG Image Height (px)')
                                            ->numeric()
                                            ->default(630)
                                            ->helperText('Used when the uploaded image dimensions cannot be detected. Live reference: 842.'),

                                        FileUpload::make('og_image')
                                            ->label('Default Open Graph Image (1200x630)')
                                            ->hintAction(fn (FileUpload $component): Action => MediaLibraryPicker::forField($component))
                                            ->image()
                                            ->disk(config('media-library.disk_name', 'media'))
                                            ->directory('settings/og_image')
                                            ->preserveFilenames()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(5120)
                                            ->imageEditor(),

                                        TextInput::make('og_default_image_url')
                                            ->label('Direct OG Image URL (Fallback)')
                                            ->url(),
                                    ]),

                                Section::make('Twitter Card Defaults')
                                    ->columns(2)
                                    ->schema([
                                        Select::make('twitter_card_type')
                                            ->label('Twitter Card Type')
                                            ->options([
                                                'summary_large_image' => 'Summary Large Image',
                                                'summary' => 'Summary',
                                            ])
                                            ->default('summary_large_image')
                                            ->required(),

                                        TextInput::make('twitter_site')
                                            ->label('Twitter Site Handle')
                                            ->placeholder('@ledgergenie'),

                                        TextInput::make('twitter_creator')
                                            ->label('Twitter Creator Handle')
                                            ->placeholder('@ledgergenie'),

                                        FileUpload::make('twitter_image')
                                            ->label('Default Twitter Share Image')
                                            ->hintAction(fn (FileUpload $component): Action => MediaLibraryPicker::forField($component))
                                            ->image()
                                            ->disk(config('media-library.disk_name', 'media'))
                                            ->directory('settings/twitter_image')
                                            ->preserveFilenames()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(5120),

                                        TextInput::make('twitter_default_image_url')
                                            ->label('Direct Twitter Image URL (Fallback)')
                                            ->url(),

                                        TextInput::make('twitter_default_image_alt')
                                            ->label('Twitter Image Alt Text')
                                            ->maxLength(255)
                                            ->helperText('Falls back to the Open Graph image alt text when empty.'),

                                        TextInput::make('twitter_label1')
                                            ->label('Twitter Label 1')
                                            ->maxLength(50)
                                            ->default('Written by'),

                                        TextInput::make('twitter_data1')
                                            ->label('Twitter Data 1')
                                            ->maxLength(100)
                                            ->default('ledgergenie_admin'),

                                        TextInput::make('twitter_label2')
                                            ->label('Twitter Label 2')
                                            ->maxLength(50)
                                            ->default('Time to read'),

                                        TextInput::make('twitter_data2')
                                            ->label('Twitter Data 2')
                                            ->maxLength(100)
                                            ->default('9 minutes'),
                                    ]),
                            ]),

                        // TAB 4: ROBOTS & INDEXING
                        Tab::make('Robots & Indexing')
                            ->icon('heroicon-o-shield-check')
                            ->schema([
                                Section::make('Robots Meta Defaults')
                                    ->description('Default crawler indexing directives across the application')
                                    ->columns(2)
                                    ->schema([
                                        Select::make('robots_default_index')
                                            ->label('Default Indexing')
                                            ->options([
                                                'index' => 'Index',
                                                'noindex' => 'No Index',
                                            ])
                                            ->default('index')
                                            ->required(),

                                        Select::make('robots_default_follow')
                                            ->label('Default Following')
                                            ->options([
                                                'follow' => 'Follow',
                                                'nofollow' => 'No Follow',
                                            ])
                                            ->default('follow')
                                            ->required(),

                                        TextInput::make('robots_max_snippet')
                                            ->label('Max Snippet Length')
                                            ->default('-1')
                                            ->helperText('-1 for unlimited snippet length'),

                                        TextInput::make('robots_max_video_preview')
                                            ->label('Max Video Preview Duration')
                                            ->default('-1')
                                            ->helperText('-1 for unlimited video preview'),

                                        Select::make('robots_max_image_preview')
                                            ->label('Max Image Preview Size')
                                            ->options([
                                                'large' => 'Large',
                                                'standard' => 'Standard',
                                                'none' => 'None',
                                            ])
                                            ->default('large')
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Custom Crawler Files')
                                    ->description('Paste custom robots.txt or llms.txt to override automatic generation. Leave empty to use the dynamic version.')
                                    ->schema([
                                        Textarea::make('robots_txt')
                                            ->label('Custom robots.txt')
                                            ->rows(10)
                                            ->maxLength(65535)
                                            ->columnSpanFull()
                                            ->extraInputAttributes([
                                                'class' => 'font-mono text-sm',
                                                'spellcheck' => 'false',
                                            ])
                                            ->helperText('When set, this replaces the auto-generated robots.txt. You can also place a static file at public/robots.txt.'),

                                        Textarea::make('llms_txt')
                                            ->label('Custom llms.txt')
                                            ->rows(10)
                                            ->maxLength(65535)
                                            ->columnSpanFull()
                                            ->extraInputAttributes([
                                                'class' => 'font-mono text-sm',
                                                'spellcheck' => 'false',
                                            ])
                                            ->helperText('When set, this replaces the auto-generated llms.txt Markdown. You can also place a static file at public/llms.txt. See https://llmstxt.org/ for the H1, blockquote summary, Base URL, and H2 link-list format.'),
                                    ]),
                            ]),

                        // TAB 5: SITEMAP
                        Tab::make('Sitemap')
                            ->icon('heroicon-o-map')
                            ->schema([
                                Section::make('XML Sitemap')
                                    ->description('Configure dynamic sitemap generation, caching, and which XML fields are included.')
                                    ->columns(2)
                                    ->schema([
                                        Toggle::make('sitemap_enabled')
                                            ->label('Enable sitemap')
                                            ->default(true)
                                            ->inline(false)
                                            ->live(),

                                        Toggle::make('sitemap_robots_directive')
                                            ->label('Add Sitemap directive to robots.txt')
                                            ->default(true)
                                            ->inline(false),

                                        Toggle::make('sitemap_include_lastmod')
                                            ->label('Include lastmod')
                                            ->default(true)
                                            ->inline(false),

                                        Toggle::make('sitemap_include_changefreq')
                                            ->label('Include changefreq')
                                            ->default(true)
                                            ->inline(false),

                                        Toggle::make('sitemap_include_priority')
                                            ->label('Include priority')
                                            ->default(true)
                                            ->inline(false),

                                        TextInput::make('sitemap_cache_ttl')
                                            ->label('Cache TTL (seconds)')
                                            ->numeric()
                                            ->default(3600)
                                            ->minValue(0)
                                            ->helperText('Set to 0 to disable sitemap caching. Content changes still invalidate cached sitemaps.'),

                                        Placeholder::make('sitemap_public_urls')
                                            ->label('Sitemap URLs')
                                            ->columnSpanFull()
                                            ->content(function (Get $get): HtmlString {
                                                $masterEnabled = SitemapSettings::resolveToggleValue($get('sitemap_enabled'), true);
                                                $registry = config('sitemap.content_types', []);
                                                $rows = $get('sitemap_content_types') ?? [];

                                                $renderItem = static function (string $url, bool $active): string {
                                                    $bulletClass = $active
                                                        ? 'text-primary-600 dark:text-primary-400'
                                                        : 'text-gray-400 dark:text-gray-500';
                                                    $textClass = $active
                                                        ? 'text-gray-950 dark:text-white'
                                                        : 'text-gray-400 dark:text-gray-500';
                                                    $suffix = $active
                                                        ? ''
                                                        : ' <span class="italic">(disabled)</span>';

                                                    return '<li class="flex items-start gap-2">'
                                                        .'<span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full '.$bulletClass.' bg-current" aria-hidden="true"></span>'
                                                        .'<span class="break-all '.$textClass.' text-sm">'.e($url).$suffix.'</span>'
                                                        .'</li>';
                                                };

                                                $items = [
                                                    $renderItem(url('/sitemap.xml'), $masterEnabled),
                                                ];

                                                foreach ($rows as $index => $row) {
                                                    if (! is_array($row)) {
                                                        continue;
                                                    }

                                                    $typeKey = (string) ($row['key'] ?? array_keys($registry)[$index] ?? '');
                                                    $filename = $registry[$typeKey]['filename'] ?? ($typeKey !== '' ? "{$typeKey}-sitemap.xml" : null);

                                                    if ($filename === null) {
                                                        continue;
                                                    }

                                                    $typeEnabled = SitemapSettings::resolveToggleValue($row['enabled'] ?? true, true);
                                                    $active = $masterEnabled && $typeEnabled;

                                                    $items[] = $renderItem(url('/'.$filename), $active);
                                                }

                                                return new HtmlString(
                                                    '<ul class="m-0 list-none space-y-2 p-0">'.implode('', $items).'</ul>'
                                                );
                                            }),
                                    ]),

                                Section::make('Content types')
                                    ->description('Choose which content collections appear in the sitemap and set default metadata per type.')
                                    ->schema([
                                        Repeater::make('sitemap_content_types')
                                            ->label('')
                                            ->addable(false)
                                            ->deletable(false)
                                            ->reorderable(false)
                                            ->schema([
                                                TextInput::make('label')
                                                    ->label('Sitemap name')
                                                    ->disabled()
                                                    ->dehydrated(false),

                                                TextInput::make('key')
                                                    ->label('Type key')
                                                    ->disabled()
                                                    ->dehydrated()
                                                    ->extraAttributes(['class' => 'hidden']),

                                                Toggle::make('enabled')
                                                    ->label('Enabled')
                                                    ->default(true)
                                                    ->inline(false)
                                                    ->live()
                                                    ->dehydrated(),

                                                Select::make('changefreq')
                                                    ->label('Default changefreq')
                                                    ->options(array_combine(
                                                        SitemapSettings::changefreqOptions(),
                                                        array_map('ucfirst', SitemapSettings::changefreqOptions())
                                                    ))
                                                    ->required(),

                                                TextInput::make('priority')
                                                    ->label('Default priority')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->maxValue(1)
                                                    ->step(0.1)
                                                    ->required(),
                                            ])
                                            ->columns(4)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Custom URLs')
                                    ->description('Optional extra URLs for custom-sitemap.xml. Do not add existing CMS pages here. Set change frequency and priority on the page instead. Query strings are preserved as entered.')
                                    ->schema([
                                        Repeater::make('sitemap_custom_urls')
                                            ->label('')
                                            ->defaultItems(0)
                                            ->reorderable()
                                            ->collapsible()
                                            ->schema([
                                                Toggle::make('enabled')
                                                    ->label('Enabled')
                                                    ->default(true)
                                                    ->inline(false),

                                                TextInput::make('url')
                                                    ->label('URL')
                                                    ->required()
                                                    ->maxLength(2048)
                                                    ->columnSpanFull()
                                                    ->helperText('Absolute http(s) URL or a path starting with /.')
                                                    ->rule(function () {
                                                        return function (string $attribute, mixed $value, \Closure $fail): void {
                                                            if (! is_string($value) || trim($value) === '') {
                                                                return;
                                                            }

                                                            $value = trim($value);
                                                            if (
                                                                ! str_starts_with($value, '/')
                                                                && ! preg_match('#\Ahttps?://#i', $value)
                                                            ) {
                                                                $fail('Enter an absolute http(s) URL or a path starting with /.');
                                                            }
                                                        };
                                                    }),

                                                DateTimePicker::make('lastmod')
                                                    ->label('Last modified')
                                                    ->seconds(false),

                                                Select::make('changefreq')
                                                    ->label('Change frequency')
                                                    ->options(array_combine(
                                                        SitemapSettings::changefreqOptions(),
                                                        array_map('ucfirst', SitemapSettings::changefreqOptions())
                                                    ))
                                                    ->placeholder('Use type default'),

                                                TextInput::make('priority')
                                                    ->label('Priority')
                                                    ->numeric()
                                                    ->minValue(0)
                                                    ->maxValue(1)
                                                    ->step(0.1)
                                                    ->placeholder('Use type default'),
                                            ])
                                            ->columns(3)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Advanced override')
                                    ->description('Paste a complete sitemap.xml to replace automatic generation.')
                                    ->collapsed()
                                    ->schema([
                                        Textarea::make('sitemap_xml')
                                            ->label('Custom sitemap.xml')
                                            ->rows(10)
                                            ->maxLength(65535)
                                            ->columnSpanFull()
                                            ->extraInputAttributes([
                                                'class' => 'font-mono text-sm',
                                                'spellcheck' => 'false',
                                            ])
                                            ->helperText('When set, this replaces the auto-generated sitemap index and sub-sitemaps. You can also place a static file at public/sitemap.xml.'),
                                    ]),
                            ]),

                        // TAB 6: ANALYTICS & SCRIPTS
                        Tab::make('Analytics & Scripts')
                            ->icon('heroicon-o-chart-bar')
                            ->schema([
                                Section::make('Analytics & Verification')
                                    ->description('Tracking IDs and search-engine verification tokens used on the public website')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('google_analytics_id')
                                            ->label('Google Analytics ID')
                                            ->placeholder('G-XXXXXXXXXX')
                                            ->maxLength(40)
                                            ->rules(['nullable', 'regex:/^(?:G-[A-Z0-9]+|UA-\\d+-\\d+)?$/i'])
                                            ->validationMessages([
                                                'regex' => 'Enter a valid Google Analytics ID such as G-XXXXXXXXXX.',
                                            ])
                                            ->helperText('Used for Google Analytics tracking.'),

                                        TextInput::make('google_tag_manager_id')
                                            ->label('Google Tag Manager ID')
                                            ->placeholder('GTM-XXXXXXX')
                                            ->maxLength(40)
                                            ->rules(['nullable', 'regex:/^(?:GTM-[A-Z0-9]+)?$/i'])
                                            ->validationMessages([
                                                'regex' => 'Enter a valid Google Tag Manager ID such as GTM-XXXXXXX.',
                                            ])
                                            ->helperText('Used for Google Tag Manager integration.'),

                                        TextInput::make('google_site_verification')
                                            ->label('Google Site Verification')
                                            ->placeholder('Verification token only')
                                            ->maxLength(255)
                                            ->helperText('Content value for the google-site-verification meta tag.'),

                                        TextInput::make('bing_site_verification')
                                            ->label('Bing Site Verification')
                                            ->placeholder('Verification token only')
                                            ->maxLength(255)
                                            ->helperText('Content value for the msvalidate.01 meta tag.'),
                                    ]),

                                Section::make('Global Scripts')
                                    ->description('Custom code injected on every public frontend page. Admin panel is not affected.')
                                    ->schema([
                                        Textarea::make('custom_head_code')
                                            ->label('Custom Head Code')
                                            ->rows(10)
                                            ->maxLength(65535)
                                            ->columnSpanFull()
                                            ->extraInputAttributes([
                                                'class' => 'font-mono text-sm',
                                                'spellcheck' => 'false',
                                            ])
                                            ->helperText('Injected into every page <head>. Use carefully.'),

                                        Textarea::make('custom_body_end_code')
                                            ->label('Custom Body End Code')
                                            ->rows(10)
                                            ->maxLength(65535)
                                            ->columnSpanFull()
                                            ->extraInputAttributes([
                                                'class' => 'font-mono text-sm',
                                                'spellcheck' => 'false',
                                            ])
                                            ->helperText('Injected immediately before </body> on every frontend page. Use carefully.'),
                                    ]),
                            ]),
                        Tab::make('Book a Demo')
                            ->icon('heroicon-o-calendar-days')
                            ->schema([
                                Section::make('Calendly')
                                    ->description('The meeting link is shown in the Book a Demo popup. The saved API token is shown here and stored encrypted.')
                                    ->schema([
                                        TextInput::make('calendly_meeting_url')
                                            ->label('Calendly Meeting URL')
                                            ->maxLength(255)
                                            ->placeholder('https://calendly.com/your-account/30min')
                                            ->helperText('Leave blank to hide the scheduler. Use the full https://calendly.com link.')
                                            ->rule(function () {
                                                return function (string $attribute, mixed $value, \Closure $fail): void {
                                                    if (! is_string($value) || trim($value) === '') {
                                                        return;
                                                    }

                                                    if (! preg_match('#\Ahttps://calendly\.com/[A-Za-z0-9][A-Za-z0-9_./-]{0,200}\z#', trim($value))) {
                                                        $fail('Enter a Calendly meeting link that starts with https://calendly.com/.');
                                                    }
                                                };
                                            }),

                                        TextInput::make('calendly_api_token')
                                            ->label('Calendly API Token')
                                            ->autocomplete('off')
                                            ->maxLength(4000)
                                            ->helperText('The saved token is shown here. Replace it to store a new one.'),
                                    ]),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $calendly = app(\App\Services\Calendly\CalendlySettings::class);
        $calendly->storeMeetingUrl($data['calendly_meeting_url'] ?? null);
        $calendly->storeApiToken($data['calendly_api_token'] ?? null);
        $this->data['calendly_api_token'] = $calendly->apiToken() ?? '';

        // Process Spatie Media ingestion for settings media keys
        $mediaKeys = ['logo', 'favicon', 'apple_touch_icon', 'og_image', 'twitter_image'];

        $mediaDisk = config('media-library.disk_name', 'media');

        foreach ($mediaKeys as $key) {
            $record = WebsiteSetting::firstOrCreate(['key' => $key], ['group' => 'media']);
            $input = $data[$key] ?? null;

            if (is_array($input)) {
                $input = array_values($input)[0] ?? null;
            }

            if (empty($input)) {
                $record->clearMediaCollection($key);
            } elseif ($input instanceof \Illuminate\Http\UploadedFile) {
                $uniqueName = MediaHelper::getUniqueFileName($input->getClientOriginalName(), $key);
                $record->clearMediaCollection($key);
                $record->addMedia($input)->usingFileName($uniqueName)->toMediaCollection($key);
            } elseif (is_string($input)) {
                $existingPath = $record->getFirstMedia($key)?->getPathRelativeToRoot();
                if ($input !== $existingPath && (Storage::disk($mediaDisk)->exists($input) || file_exists(Storage::disk($mediaDisk)->path($input)))) {
                    $uniqueName = MediaHelper::getUniqueFileName(basename($input), $key);
                    $record->clearMediaCollection($key);
                    $adder = $record->addMediaFromDisk($input, $mediaDisk)->usingFileName($uniqueName);

                    if (MediaAsset::query()->where('disk', $mediaDisk)->where('path', $input)->exists()) {
                        $adder->preservingOriginal();
                    }

                    $adder->toMediaCollection($key);
                }
            }
        }

        // Key to Group mapping
        $settingsMap = [
            'site_name'                 => 'general',
            'logo_url'                  => 'general',
            'favicon_url'               => 'general',
            'apple_touch_icon_url'      => 'general',
            'contact_email'             => 'contact',
            'contact_phone'             => 'contact',
            'contact_address'           => 'contact',
            'social_linkedin'           => 'social',
            'social_facebook'           => 'social',
            'social_instagram'          => 'social',
            'social_twitter'            => 'social',
            'social_youtube'            => 'social',

            'seo_default_title'         => 'seo',
            'seo_default_description'   => 'seo',
            'seo_default_author'        => 'seo',
            'seo_default_publisher'     => 'seo',
            'seo_default_language'      => 'seo',
            'seo_default_charset'       => 'seo',
            'seo_default_viewport'      => 'seo',
            'seo_theme_color'           => 'seo',
            'seo_xfn_profile'           => 'seo',
            'seo_apple_mobile_web_app_title' => 'seo',

            'og_site_name'              => 'seo',
            'og_locale'                 => 'seo',
            'og_type'                   => 'seo',
            'og_default_image_url'      => 'seo',
            'og_default_image_alt'      => 'seo',
            'og_image_width'            => 'seo',
            'og_image_height'           => 'seo',

            'twitter_card_type'         => 'seo',
            'twitter_site'              => 'seo',
            'twitter_creator'           => 'seo',
            'twitter_default_image_url' => 'seo',
            'twitter_default_image_alt' => 'seo',
            'twitter_label1'            => 'seo',
            'twitter_data1'             => 'seo',
            'twitter_label2'            => 'seo',
            'twitter_data2'             => 'seo',

            'robots_default_index'      => 'seo',
            'robots_default_follow'     => 'seo',
            'robots_max_snippet'        => 'seo',
            'robots_max_video_preview'  => 'seo',
            'robots_max_image_preview'  => 'seo',
            'robots_txt'                => 'seo',
            'sitemap_xml'               => 'seo',
            'llms_txt'                  => 'seo',
            'sitemap_enabled'           => 'seo',
            'sitemap_robots_directive'  => 'seo',
            'sitemap_include_lastmod'   => 'seo',
            'sitemap_include_changefreq'=> 'seo',
            'sitemap_include_priority'  => 'seo',
            'sitemap_cache_ttl'         => 'seo',
            'sitemap_content_types'     => 'seo',
            'sitemap_custom_urls'       => 'seo',

            'google_analytics_id'       => 'analytics',
            'google_tag_manager_id'     => 'analytics',
            'google_site_verification'  => 'analytics',
            'bing_site_verification'    => 'analytics',
            'custom_head_code'          => 'analytics',
            'custom_body_end_code'      => 'analytics',
        ];

        $sitemapBoolKeys = [
            'sitemap_enabled',
            'sitemap_robots_directive',
            'sitemap_include_lastmod',
            'sitemap_include_changefreq',
            'sitemap_include_priority',
        ];

        foreach ($sitemapBoolKeys as $boolKey) {
            $data[$boolKey] = SitemapSettings::resolveToggleValue($data[$boolKey] ?? false, false) ? '1' : '0';
        }

        $registryKeys = array_keys(config('sitemap.content_types', []));
        $contentTypeRows = $data['sitemap_content_types'] ?? [];
        $contentTypesForStore = [];
        if (is_array($contentTypeRows)) {
            foreach ($contentTypeRows as $index => $row) {
                if (! is_array($row)) {
                    continue;
                }

                $typeKey = (string) ($row['key'] ?? $registryKeys[$index] ?? '');
                if ($typeKey === '') {
                    continue;
                }

                $contentTypesForStore[$typeKey] = [
                    'enabled' => SitemapSettings::resolveToggleValue($row['enabled'] ?? false, false),
                    'changefreq' => (string) ($row['changefreq'] ?? 'weekly'),
                    'priority' => (string) ($row['priority'] ?? '0.5'),
                ];
            }
        }
        $data['sitemap_content_types'] = json_encode($contentTypesForStore);

        $customUrlRows = $data['sitemap_custom_urls'] ?? [];
        $customUrlsForStore = [];
        if (is_array($customUrlRows)) {
            foreach ($customUrlRows as $row) {
                if (! is_array($row) || trim((string) ($row['url'] ?? '')) === '') {
                    continue;
                }

                $customUrlsForStore[] = [
                    'url' => trim((string) $row['url']),
                    'enabled' => SitemapSettings::resolveToggleValue($row['enabled'] ?? false, false),
                    'lastmod' => $row['lastmod'] ?? null,
                    'changefreq' => $row['changefreq'] ?? null,
                    'priority' => $row['priority'] ?? null,
                ];
            }
        }
        $data['sitemap_custom_urls'] = json_encode($customUrlsForStore);

        foreach ($settingsMap as $key => $group) {
            if (array_key_exists($key, $data)) {
                WebsiteSetting::set($key, $data[$key] ?? null, $group);
            }
        }

        foreach ($mediaKeys as $key) {
            WebsiteSetting::flushSettingsCache($key);
        }

        app(SitemapService::class)->flushCache();

        $this->form->fill(array_merge($data, app(SitemapSettings::class)->toFormDefaults()));

        Notification::make()
            ->title('Website & SEO settings saved successfully')
            ->success()
            ->send();
    }
}
