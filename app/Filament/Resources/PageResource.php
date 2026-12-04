<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesAdminModule;
use App\Filament\Forms\MediaLibraryPicker;
use App\Filament\Forms\SlugFields;
use App\Filament\Resources\PageResource\Pages\CreatePage;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Filament\Resources\PageResource\Pages\ListPages;
use App\Filament\Support\SeoSpatieMediaUpload;
use App\Models\Page;
use App\Support\PageTemplates;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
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
                                            afterAutoSlug: function (?string $source, Set $set, Get $get): void {
                                                if (filled($get('template'))) {
                                                    return;
                                                }

                                                $key = PageTemplates::keyForSlug(Str::slug((string) $source));
                                                if ($key) {
                                                    $set('template', $key);
                                                }
                                            },
                                        ),

                                        ...SlugFields::schema(
                                            allowHomeSlug: true,
                                            publicUrlLabel: fn (Get $get): string => SlugFields::pagePublicUrlLabel($get),
                                            slugInputExtra: function (TextInput $field): void {
                                                $field->rule(function (): \Closure {
                                                    return function (string $attribute, mixed $value, \Closure $fail): void {
                                                        $slug = trim((string) $value);

                                                        if ($slug === '/' || $slug === 'home') {
                                                            return;
                                                        }

                                                        if (in_array(Str::slug($slug), config('slugs.reserved', []), true)) {
                                                            $fail('The slug is reserved for the blog.');
                                                        }
                                                    };
                                                });
                                            },
                                            onSlugBlur: function (mixed $state, Set $set, Get $get): void {
                                                if (filled($get('template'))) {
                                                    return;
                                                }

                                                $key = PageTemplates::keyForSlug((string) $state);
                                                if ($key) {
                                                    $set('template', $key);
                                                }
                                            },
                                        ),

                                        Select::make('template')
                                            ->label('Template')
                                            ->options(fn () => PageTemplates::options())
                                            ->required()
                                            ->searchable()
                                            ->native(false)
                                            ->live()
                                            ->helperText(function (Get $get): string {
                                                $description = PageTemplates::descriptionFor($get('template'));
                                                $suffix = $description ? " {$description}" : '';

                                                return 'Frontend content lives in this Blade template, not in the database.'.$suffix.' Add new templates in config/page-templates.php and resources/views/pages/.';
                                            }),

                                        SeoSpatieMediaUpload::apply(
                                            SpatieMediaLibraryFileUpload::make('featured_image')
                                                ->label('Featured Image')
                                                ->collection('featured_image')
                                                ->hintAction(MediaLibraryPicker::forCollection('featured_image'))
                                                ->image()
                                                ->responsiveImages()
                                                ->imageEditor()
                                                ->downloadable()
                                                ->openable()
                                                ->columnSpanFull()
                                                ->helperText('Upload a high-quality featured image for this page.'),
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
                                                ->hintAction(MediaLibraryPicker::forCollection('og_image'))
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
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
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
