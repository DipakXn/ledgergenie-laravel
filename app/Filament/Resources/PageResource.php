<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\PageResource\Pages\ListPages;
use App\Filament\Resources\PageResource\Pages\CreatePage;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Pages';

    protected static string | \UnitEnum | null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 1;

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
                                        TextInput::make('title')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (string $operation, $state, Set $set) => 
                                                $operation === 'create' ? $set('slug', Str::slug($state)) : null
                                            ),

                                        TextInput::make('slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->helperText('The URL slug (e.g. "pricing" or "why-us"). Use "/" for the homepage.'),

                                        SpatieMediaLibraryFileUpload::make('featured_image')
                                            ->label('Featured Image')
                                            ->collection('featured_image')
                                            ->image()
                                            ->responsiveImages()
                                            ->imageEditor()
                                            ->downloadable()
                                            ->openable()
                                            ->columnSpanFull()
                                            ->helperText('Upload a high-quality featured image for this page.'),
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
                                            ->helperText('Leave empty to inherit default title from Website Settings.'),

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
                                            ->helperText('Leave empty to inherit global directives from Website Settings.'),

                                        TextInput::make('canonical_url')
                                            ->label('Canonical URL (Override)')
                                            ->url()
                                            ->maxLength(255)
                                            ->placeholder('Defaults to current request URL')
                                            ->columnSpanFull()
                                            ->helperText('Specify only if canonical URL differs from the actual page URL.'),

                                        Textarea::make('meta_description')
                                            ->label('Meta Description (Override)')
                                            ->maxLength(500)
                                            ->rows(3)
                                            ->placeholder('Inherits default description from Website Settings')
                                            ->columnSpanFull()
                                            ->helperText('Leave empty to inherit default meta description from Website Settings.'),

                                        SpatieMediaLibraryFileUpload::make('og_image')
                                            ->label('Open Graph (Social Share) Image Override')
                                            ->collection('og_image')
                                            ->image()
                                            ->responsiveImages()
                                            ->imageEditor()
                                            ->downloadable()
                                            ->openable()
                                            ->columnSpanFull()
                                            ->helperText('Custom social share image (recommended 1200x630px). Inherits global OG image if empty.'),

                                        Textarea::make('schema_markup')
                                            ->label('Custom JSON-LD Schema / Script Markup')
                                            ->placeholder('<script type="application/ld+json">...</script>')
                                            ->rows(5)
                                            ->columnSpanFull()
                                            ->helperText('Page-specific JSON-LD structured data. Appended alongside global Organization schema.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('featured_image')
                    ->label('Thumbnail')
                    ->collection('featured_image')
                    ->conversion('thumbnail')
                    ->circular(),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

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
}
