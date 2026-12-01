<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages\CreateArticle;
use App\Filament\Resources\ArticleResource\Pages\EditArticle;
use App\Filament\Resources\ArticleResource\Pages\ListArticles;
use App\Modules\Blog\Models\Article;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Blog Posts';

    protected static ?string $modelLabel = 'blog post';

    protected static ?string $pluralModelLabel = 'blog posts';

    protected static string|\UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'slug'];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['author', 'categories']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Blog Post')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('General')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('title')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                                if ($operation !== 'create') {
                                                    return;
                                                }

                                                $set('slug', Str::slug((string) $state));
                                            }),

                                        TextInput::make('slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->helperText('Public URL is /blog/{slug}/. The slug is the one saved on this post.'),

                                        Textarea::make('excerpt')
                                            ->maxLength(500)
                                            ->rows(3)
                                            ->columnSpanFull()
                                            ->helperText('Short summary for the listing card and the meta description when no SEO override is set.'),

                                        RichEditor::make('content')
                                            ->columnSpanFull()
                                            ->toolbarButtons([
                                                ['bold', 'italic', 'link'],
                                                ['h2', 'h3'],
                                                ['blockquote', 'code', 'codeBlock', 'bulletList', 'orderedList'],
                                                ['table', 'attachFiles'],
                                                ['undo', 'redo'],
                                            ])
                                            ->required(fn (Get $get): bool => in_array($get('status'), ['published', 'scheduled'], true))
                                            ->rule(function (Get $get): \Closure {
                                                return function (string $attribute, mixed $value, \Closure $fail) use ($get): void {
                                                    if (! in_array($get('status'), ['published', 'scheduled'], true)) {
                                                        return;
                                                    }

                                                    $text = trim(strip_tags(is_string($value) ? $value : ''));

                                                    if ($text === '') {
                                                        $fail('Content is required when the post is published or scheduled.');
                                                    }
                                                };
                                            })
                                            ->helperText('Headings, lists, links, quotes, and images. HTML is sanitized when the post is saved.'),

                                        SpatieMediaLibraryFileUpload::make('featured_image')
                                            ->label('Featured Image')
                                            ->collection('featured_image')
                                            ->image()
                                            ->responsiveImages()
                                            ->imageEditor()
                                            ->downloadable()
                                            ->openable()
                                            ->columnSpanFull()
                                            ->helperText('Shown on the listing card and at the top of the post.'),

                                        Select::make('author_id')
                                            ->label('Author')
                                            ->relationship(
                                                name: 'author',
                                                titleAttribute: 'name',
                                                modifyQueryUsing: fn (Builder $query): Builder => $query->whereIn('role', ['admin', 'super_admin']),
                                            )
                                            ->searchable()
                                            ->preload()
                                            ->default(fn (): ?int => auth()->id()),

                                        TextInput::make('author_name')
                                            ->label('Author name')
                                            ->maxLength(255)
                                            ->helperText('Optional public byline. Leave empty to use the selected author’s name.'),

                                        Select::make('categories')
                                            ->relationship('categories', 'name')
                                            ->multiple()
                                            ->preload()
                                            ->searchable()
                                            ->createOptionForm([
                                                TextInput::make('name')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(fn (?string $state, Set $set): mixed => $set('slug', Str::slug((string) $state))),
                                                TextInput::make('slug')
                                                    ->maxLength(255)
                                                    ->unique('categories', 'slug'),
                                            ])
                                            ->columnSpanFull(),

                                        Select::make('tags')
                                            ->relationship('tags', 'name')
                                            ->multiple()
                                            ->preload()
                                            ->searchable()
                                            ->createOptionForm([
                                                TextInput::make('name')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(fn (?string $state, Set $set): mixed => $set('slug', Str::slug((string) $state))),
                                                TextInput::make('slug')
                                                    ->maxLength(255)
                                                    ->unique('tags', 'slug'),
                                            ])
                                            ->columnSpanFull(),
                                    ]),
                            ]),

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
                                            ->required(fn (Get $get): bool => $get('status') === 'scheduled')
                                            ->disabled(fn (Get $get): bool => $get('status') === 'draft')
                                            ->dehydrated(fn ($state): bool => filled($state))
                                            ->helperText('For scheduled status, select when this post should go live.'),
                                    ]),
                            ]),

                        Tab::make('SEO & Metadata (Overrides)')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->label('Meta Title (Override)')
                                            ->maxLength(255)
                                            ->placeholder('Inherits from the post title')
                                            ->helperText('Also used for og:title and twitter:title. Leave empty to use the post title.'),

                                        Select::make('robots_meta')
                                            ->label('Robots Meta (Override)')
                                            ->options([
                                                'index, follow' => 'Index, Follow',
                                                'noindex, nofollow' => 'No Index, No Follow',
                                                'index, nofollow' => 'Index, No Follow',
                                                'noindex, follow' => 'No Index, Follow',
                                            ])
                                            ->default('index, follow')
                                            ->helperText('Index/follow override. Global max-snippet, max-image-preview, and max-video-preview from Website Settings are always appended.'),

                                        TextInput::make('canonical_url')
                                            ->label('Canonical URL (Override)')
                                            ->url()
                                            ->maxLength(255)
                                            ->placeholder('Defaults to this post URL')
                                            ->columnSpanFull()
                                            ->helperText('Specify only if the canonical URL differs from /blog/{slug}/. Also used as og:url.'),

                                        Textarea::make('meta_description')
                                            ->label('Meta Description (Override)')
                                            ->maxLength(500)
                                            ->rows(3)
                                            ->placeholder('Inherits the excerpt')
                                            ->columnSpanFull()
                                            ->helperText('Also used for og:description and twitter:description. Leave empty to use the excerpt.'),

                                        SpatieMediaLibraryFileUpload::make('og_image')
                                            ->label('Open Graph (Social Share) Image Override')
                                            ->collection('og_image')
                                            ->image()
                                            ->responsiveImages()
                                            ->imageEditor()
                                            ->downloadable()
                                            ->openable()
                                            ->columnSpanFull()
                                            ->helperText('Custom social share image. Falls back to the featured image, then the global OG image.'),

                                        Textarea::make('schema_markup')
                                            ->label('Custom JSON-LD Schema / Script Markup')
                                            ->placeholder('<script type="application/ld+json">...</script>')
                                            ->rows(5)
                                            ->columnSpanFull()
                                            ->helperText('Optional override. Leave empty to generate BlogPosting schema automatically. Appended alongside the global Organization schema.'),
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
                    ->searchable(['title', 'slug', 'excerpt'])
                    ->sortable(),

                TextColumn::make('slug')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('author.name')
                    ->label('Author')
                    ->formatStateUsing(fn (?string $state, Article $record): string => $record->byline())
                    ->searchable(),

                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'danger' => 'draft',
                        'warning' => 'scheduled',
                        'success' => 'published',
                    ])
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),

                TextColumn::make('published_at')
                    ->label('Published At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'scheduled' => 'Scheduled',
                    ]),
                SelectFilter::make('categories')
                    ->label('Category')
                    ->relationship('categories', 'name'),
                SelectFilter::make('author')
                    ->label('Author')
                    ->relationship('author', 'name', fn (Builder $query): Builder => $query->whereIn('role', ['admin', 'super_admin'])),
            ])
            ->recordActions([
                EditAction::make(),
                static::viewAction(),
                static::previewAction(),
                static::publishAction(),
                static::unpublishAction(),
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
            'index' => ListArticles::route('/'),
            'create' => CreateArticle::route('/create'),
            'edit' => EditArticle::route('/{record}/edit'),
        ];
    }

    public static function publishAction(): Action
    {
        return Action::make('publish')
            ->label('Publish')
            ->icon('heroicon-o-globe-alt')
            ->color('success')
            ->requiresConfirmation()
            ->visible(fn (Article $record): bool => $record->status !== 'published')
            ->action(function (Article $record): void {
                if (trim(strip_tags((string) $record->content)) === '') {
                    Notification::make()
                        ->title('Add content before publishing.')
                        ->danger()
                        ->send();

                    throw new Halt;
                }

                $record->status = 'published';

                if (blank($record->published_at)) {
                    $record->published_at = now();
                }

                $record->save();

                Notification::make()
                    ->title('Post published.')
                    ->success()
                    ->send();
            });
    }

    public static function unpublishAction(): Action
    {
        return Action::make('unpublish')
            ->label('Unpublish')
            ->icon('heroicon-o-x-circle')
            ->color('warning')
            ->requiresConfirmation()
            ->visible(fn (Article $record): bool => $record->status !== 'draft')
            ->action(function (Article $record): void {
                $record->status = 'draft';
                $record->save();

                Notification::make()
                    ->title('Post unpublished.')
                    ->success()
                    ->send();
            });
    }

    public static function viewAction(): Action
    {
        return Action::make('viewPublic')
            ->label('View')
            ->icon('heroicon-o-arrow-top-right-on-square')
            ->visible(fn (Article $record): bool => $record->isPublished())
            ->url(fn (Article $record): string => $record->publicUrl(), shouldOpenInNewTab: true);
    }

    public static function previewAction(): Action
    {
        return Action::make('preview')
            ->label('Preview')
            ->icon('heroicon-o-eye')
            ->visible(fn (Article $record): bool => ! $record->isPublished())
            ->url(fn (Article $record): string => $record->previewUrl(), shouldOpenInNewTab: true);
    }

    protected static function featuredImageColumn(): SpatieMediaLibraryImageColumn
    {
        $column = SpatieMediaLibraryImageColumn::make('featured_image')
            ->label('Thumbnail')
            ->collection('featured_image')
            ->circular();

        if (Article::mediaConversionsEnabled()) {
            $column->conversion('thumbnail');
        }

        return $column;
    }
}
