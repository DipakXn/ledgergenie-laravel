<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesAdminModule;
use App\Filament\Forms\MediaLibraryPicker;
use App\Filament\Forms\SlugFields;
use App\Filament\Resources\PageResource\Pages\CreatePage;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Filament\Resources\PageResource\Pages\ListPages;
use App\Filament\Support\AdminUi;
use App\Filament\Support\SeoSpatieMediaUpload;
use App\Models\Page;
use App\Support\PageAssetStatus;
use App\Support\PageTemplates;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    use AuthorizesAdminModule;

    protected static string $adminAbility = 'cms.pages';

    protected static ?string $model = Page::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Pages';

    protected static string|\UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'slug'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Page Settings')
                    ->columnSpanFull()
                    ->tabs([
                        // GENERAL TAB
                        Tab::make('General')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        SlugFields::configureSourceField(
                                            TextInput::make('title')
                                                ->required()
                                                ->maxLength(255),
                                            allowHomeSlug: true,
                                        ),

                                        ...SlugFields::schema(
                                            allowHomeSlug: true,
                                            publicUrlLabel: fn (Get $get): string => SlugFields::pagePublicUrlLabel($get),
                                            slugInputExtra: function (TextInput $field): void {
                                                $field->rule(function (?Page $record): \Closure {
                                                    return function (string $attribute, mixed $value, \Closure $fail) use ($record): void {
                                                        $slug = trim((string) $value);

                                                        if ($slug === '/' || $slug === 'home') {
                                                            return;
                                                        }

                                                        $normalized = Str::slug($slug);

                                                        if (in_array($normalized, config('slugs.reserved', []), true)) {
                                                            $fail('The slug is reserved for the blog.');

                                                            return;
                                                        }

                                                        if ($record !== null && (string) $record->slug === $normalized) {
                                                            return;
                                                        }

                                                        if (in_array($normalized, PageTemplates::reservedNewSlugs(), true)) {
                                                            $fail('The slug is reserved.');
                                                        }
                                                    };
                                                });
                                            },
                                        ),

                                        Placeholder::make('template_preview')
                                            ->label('Template')
                                            ->visible(fn (?Page $record): bool => $record?->exists !== true)
                                            ->content(function (Get $get): string {
                                                $slug = trim((string) $get('slug'));

                                                if ($slug === '') {
                                                    return 'Set from the slug when you save. It stays the same if the slug is renamed later.';
                                                }

                                                if ($slug === '/' || $slug === 'home') {
                                                    return 'home';
                                                }

                                                $key = Str::slug($slug);

                                                return $key !== ''
                                                    ? $key
                                                    : 'Set from the slug when you save. It stays the same if the slug is renamed later.';
                                            }),

                                        Placeholder::make('template_key')
                                            ->label('Template')
                                            ->visible(fn (?Page $record): bool => (bool) $record?->exists)
                                            ->content(fn (?Page $record): string => filled($record?->template) ? (string) $record->template : '—'),

                                        Placeholder::make('blade_file')
                                            ->label('Blade file')
                                            ->visible(fn (?Page $record): bool => (bool) $record?->exists)
                                            ->content(function (?Page $record): HtmlString {
                                                $status = PageAssetStatus::for($record);
                                                $label = $status->label($status->bladeAvailable);
                                                $note = $status->bladeAvailable
                                                    ? ''
                                                    : '<br>The Blade file is missing. This page cannot be viewed or published until the file exists.';

                                                return new HtmlString(e($label).$note);
                                            }),

                                        Placeholder::make('css_file')
                                            ->label('CSS file')
                                            ->visible(fn (?Page $record): bool => (bool) $record?->exists)
                                            ->content(function (?Page $record): HtmlString {
                                                $status = PageAssetStatus::for($record);
                                                $label = $status->label($status->cssAvailable);
                                                $note = '';

                                                if ($record !== null && PageTemplates::isRegistryKey($record->template) && ! $status->cssAvailable) {
                                                    $note = '<br>This page uses the global stylesheet (resources/css/app.css). A separate page CSS file is optional.';
                                                } elseif ($record !== null && filled($record->template) && ! PageTemplates::isRegistryKey($record->template) && ! $status->cssAvailable) {
                                                    $note = '<br>The CSS file is missing. Publish stays unavailable until the file exists and assets are built.';
                                                }

                                                return new HtmlString(e($label).$note);
                                            }),

                                        SeoSpatieMediaUpload::apply(
                                            SpatieMediaLibraryFileUpload::make('featured_image')
                                                ->label('Featured Image')
                                                ->collection('featured_image')
                                                ->hintActions(MediaLibraryPicker::hintActionsForCollection('featured_image'))
                                                ->image()
                                                ->responsiveImages()
                                                ->imageEditor()
                                                ->downloadable()
                                                ->openable()
                                                ->columnSpanFull()
                                                ->helperText('Used for SEO, social sharing, and listings. It is not inserted as the in-page hero. The hero is written in the Blade file.'),
                                        ),
                                    ]),
                            ]),

                        // PUBLISHING TAB
                        Tab::make('Publishing')
                            ->icon('heroicon-o-arrow-path')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Select::make('status')
                                            ->options([
                                                'draft' => 'Draft',
                                                'published' => 'Published',
                                                'scheduled' => 'Scheduled',
                                            ])
                                            ->required()
                                            ->live()
                                            ->default('draft'),

                                        DateTimePicker::make('published_at')
                                            ->label('Publish Date & Time')
                                            ->required(fn (Get $get) => $get('status') === 'scheduled')
                                            ->disabled(fn (Get $get) => $get('status') === 'draft')
                                            ->dehydrated(fn ($state) => filled($state))
                                            ->helperText('For scheduled status, select when this page should go live.'),
                                    ]),
                            ]),

                        // SEO TAB (Page-Specific Overrides)
                        Tab::make('SEO & Metadata (Overrides)')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->label('Meta Title (Override)')
                                            ->maxLength(255)
                                            ->placeholder('Inherits from page title / Website Settings')
                                            ->helperText('Also used for og:title and twitter:title. Leave empty to inherit the global default.'),

                                        Select::make('robots_meta')
                                            ->label('Robots Meta (Override)')
                                            ->options([
                                                'index, follow' => 'Index, Follow',
                                                'noindex, nofollow' => 'No Index, No Follow',
                                                'index, nofollow' => 'Index, No Follow',
                                                'noindex, follow' => 'No Index, Follow',
                                            ])
                                            ->placeholder('Inherits global robots settings')
                                            ->nullable()
                                            ->helperText('Index/follow override. Global max-snippet, max-image-preview, and max-video-preview from Website Settings are always appended.'),

                                        TextInput::make('canonical_url')
                                            ->label('Canonical URL (Override)')
                                            ->url()
                                            ->maxLength(255)
                                            ->placeholder('Defaults to current request URL')
                                            ->columnSpanFull()
                                            ->helperText('Specify only if canonical URL differs from the actual page URL. Also used as og:url.'),

                                        Textarea::make('meta_description')
                                            ->label('Meta Description (Override)')
                                            ->maxLength(500)
                                            ->rows(3)
                                            ->placeholder('Inherits default description from Website Settings')
                                            ->columnSpanFull()
                                            ->helperText('Also used for og:description and twitter:description. Leave empty to inherit the global default.'),

                                        SeoSpatieMediaUpload::apply(
                                            SpatieMediaLibraryFileUpload::make('og_image')
                                                ->label('Open Graph (Social Share) Image Override')
                                                ->collection('og_image')
                                                ->hintActions(MediaLibraryPicker::hintActionsForCollection('og_image'))
                                                ->image()
                                                ->responsiveImages()
                                                ->imageEditor()
                                                ->downloadable()
                                                ->openable()
                                                ->columnSpanFull()
                                                ->helperText('Custom social share image for og:image and twitter:image. Width/height are detected from the file. Inherits the global OG image if empty.'),
                                        ),

                                        Textarea::make('schema_markup')
                                            ->label('Custom JSON-LD Schema / Script Markup')
                                            ->placeholder('<script type="application/ld+json">...</script>')
                                            ->rows(5)
                                            ->columnSpanFull()
                                            ->helperText('Page-specific JSON-LD structured data. Appended alongside global Organization schema. Article published/modified times are taken from the Publishing tab (published_at) and last updated timestamp.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                static::featuredImageColumn(),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('template')
                    ->label('Template')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(function (?string $state): string {
                        if (! filled($state)) {
                            return '—';
                        }

                        return PageTemplates::options()[$state] ?? Str::headline($state);
                    })
                    ->sortable(),

                TextColumn::make('blade_file')
                    ->label('Blade')
                    ->badge()
                    ->getStateUsing(fn (Page $record): string => PageAssetStatus::for($record)->label(PageAssetStatus::for($record)->bladeAvailable))
                    ->color(fn (string $state): string => $state === 'Available' ? 'success' : 'danger'),

                TextColumn::make('css_file')
                    ->label('CSS')
                    ->badge()
                    ->getStateUsing(fn (Page $record): string => PageAssetStatus::for($record)->label(PageAssetStatus::for($record)->cssAvailable))
                    ->color(fn (string $state): string => $state === 'Available' ? 'success' : 'danger'),

                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'danger' => 'draft',
                        'warning' => 'scheduled',
                        'success' => 'published',
                    ])
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->sortable(),

                TextColumn::make('published_at')
                    ->label('Published At')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'scheduled' => 'Scheduled',
                    ]),
                SelectFilter::make('template')
                    ->options(fn () => PageTemplates::options()),
            ])
            ->recordActions(AdminUi::recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]))
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }

    protected static function featuredImageColumn(): SpatieMediaLibraryImageColumn
    {
        $column = SpatieMediaLibraryImageColumn::make('featured_image')
            ->label('Thumbnail')
            ->collection('featured_image')
            ->circular();

        if (Page::mediaConversionsEnabled()) {
            $column->conversion('thumbnail');
        }

        return $column;
    }
}
