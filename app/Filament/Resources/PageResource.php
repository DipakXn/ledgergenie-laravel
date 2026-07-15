<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Pages';

    protected static ?string $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Page Settings')
                    ->columnSpanFull()
                    ->tabs([
                        // GENERAL TAB
                        Forms\Components\Tabs\Tab::make('General')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('title')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => 
                                                $operation === 'create' ? $set('slug', Str::slug($state)) : null
                                            ),

                                        Forms\Components\TextInput::make('slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->helperText('The URL slug (e.g. "pricing" or "why-us"). Use "/" for the homepage.'),
                                    ]),
                            ]),

                        // PUBLISHING TAB
                        Forms\Components\Tabs\Tab::make('Publishing')
                            ->icon('heroicon-o-arrow-path')
                            ->schema([
                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\Select::make('status')
                                            ->options([
                                                'draft' => 'Draft',
                                                'published' => 'Published',
                                                'scheduled' => 'Scheduled',
                                            ])
                                            ->required()
                                            ->live()
                                            ->default('draft'),

                                        Forms\Components\DateTimePicker::make('published_at')
                                            ->label('Publish Date & Time')
                                            ->required(fn (Forms\Get $get) => $get('status') === 'scheduled')
                                            ->disabled(fn (Forms\Get $get) => $get('status') === 'draft')
                                            ->dehydrated(fn ($state) => filled($state))
                                            ->helperText('For scheduled status, select when this page should go live.'),
                                    ]),
                            ]),

                        // SEO TAB
                        Forms\Components\Tabs\Tab::make('SEO & Metadata')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('meta_title')
                                            ->label('Meta Title')
                                            ->maxLength(255)
                                            ->placeholder('Defaults to page title'),

                                        Forms\Components\Select::make('robots_meta')
                                            ->label('Robots Meta')
                                            ->options([
                                                'index, follow' => 'Index, Follow',
                                                'noindex, nofollow' => 'No Index, No Follow',
                                                'index, nofollow' => 'Index, No Follow',
                                                'noindex, follow' => 'No Index, Follow',
                                            ])
                                            ->default('index, follow')
                                            ->required(),

                                        Forms\Components\TextInput::make('canonical_url')
                                            ->label('Canonical URL')
                                            ->url()
                                            ->maxLength(255)
                                            ->placeholder('Defaults to current page URL')
                                            ->columnSpanFull(),

                                        Forms\Components\Textarea::make('meta_description')
                                            ->label('Meta Description')
                                            ->maxLength(500)
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        Forms\Components\FileUpload::make('og_image')
                                            ->label('Open Graph (Social Share) Image')
                                            ->image()
                                            ->directory('pages/og')
                                            ->columnSpanFull(),

                                        Forms\Components\Textarea::make('schema_markup')
                                            ->label('Custom JSON-LD Schema / Script Markup')
                                            ->placeholder('<script type="application/ld+json">...</script>')
                                            ->rows(5)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'danger' => 'draft',
                        'warning' => 'scheduled',
                        'success' => 'published',
                    ])
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Published At')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'scheduled' => 'Scheduled',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
