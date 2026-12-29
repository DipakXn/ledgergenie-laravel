<?php

namespace App\Filament\Resources;

use App\Enums\UserRole;
use App\Filament\Concerns\AuthorizesAdminModule;
use App\Filament\Forms\ArticleContentBuilder;
use App\Filament\Forms\SlugFields;
use App\Filament\Forms\MediaLibraryPicker;
use App\Filament\Resources\CaseStudyResource\Pages\CreateCaseStudy;
use App\Filament\Resources\CaseStudyResource\Pages\EditCaseStudy;
use App\Filament\Resources\CaseStudyResource\Pages\ListCaseStudies;
use App\Filament\Support\AdminUi;
use App\Filament\Support\SeoSpatieMediaUpload;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Modules\Common\TaxonomyType;
use App\Support\CaseStudyTemplates;
use Filament\Actions\Action;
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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class CaseStudyResource extends Resource
{
    use AuthorizesAdminModule;

    protected static string $adminAbility = 'cms.case_studies';

    protected static ?string $model = CaseStudy::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Case Studies';

    protected static ?string $modelLabel = 'case study';

    protected static ?string $pluralModelLabel = 'Case Studies';

    protected static string|\UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 3;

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
                Tabs::make('case study')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('General')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        SlugFields::configureSourceField(
                                            TextInput::make('title')
                                                ->required()
                                                ->maxLength(255),
                                        ),

                                        ...SlugFields::schema(
                                            publicUrlLabel: fn (Get $get): string => SlugFields::caseStudyPublicUrlLabel($get),
                                        ),

                                        Select::make('template')
                                            ->label('Template')
                                            ->options(fn (): array => CaseStudyTemplates::postOptions())
                                            ->default(CaseStudyTemplates::DEFAULT_POST)
                                            ->required()
                                            ->searchable()
                                            ->native(false)
                                            ->live()
                                            ->helperText(function (Get $get): string {
                                                $description = CaseStudyTemplates::descriptionFor($get('template'));
                                                $suffix = $description ? " {$description}" : '';

                                                return 'Frontend layout lives in this Blade template, shared by posts that select it.'.$suffix.' Add templates in config/case-study-templates.php and resources/views/case-studies/.';
                                            }),

                                        Textarea::make('excerpt')
                                            ->maxLength(500)
                                            ->rows(3)
                                            ->columnSpanFull()
                                            ->helperText('Short summary for the listing card and the meta description when no SEO override is set.'),

                                        ArticleContentBuilder::section(),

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
                                                ->helperText('Shown on the listing card and at the top of the post.'),
                                        ),

                                        Select::make('author_id')
                                            ->label('Author')
                                            ->relationship(
                                                name: 'author',
                                                titleAttribute: 'name',
                                                modifyQueryUsing: fn (Builder $query): Builder => $query->whereIn('role', UserRole::values()),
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
                                            ->createOptionForm(SlugFields::taxonomyCreateOptionSchema(TaxonomyType::CASE_STUDY))
                                            ->columnSpanFull(),

                                        Select::make('tags')
                                            ->relationship('tags', 'name')
                                            ->multiple()
                                            ->preload()
                                            ->searchable()
                                            ->createOptionForm(SlugFields::taxonomyCreateOptionSchema(TaxonomyType::CASE_STUDY))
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
                                            ->helperText('Specify only if the canonical URL differs from /case-study/{slug}/. Also used as og:url.'),

                                        Textarea::make('meta_description')
                                            ->label('Meta Description (Override)')
                                            ->maxLength(500)
                                            ->rows(3)
                                            ->placeholder('Inherits the excerpt')
                                            ->columnSpanFull()
                                            ->helperText('Also used for og:description and twitter:description. Leave empty to use the excerpt.'),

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
                                                ->helperText('Custom social share image. Falls back to the featured image, then the global OG image.'),
                                        ),

                                        Textarea::make('schema_markup')
                                            ->label('Custom JSON-LD Schema / Script Markup')
                                            ->placeholder('<script type="application/ld+json">...</script>')
                                            ->rows(5)
                                            ->columnSpanFull()
                                            ->helperText('Optional override. Leave empty to generate Article schema automatically. Appended alongside the global Organization schema.'),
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
                    ->formatStateUsing(fn (?string $state, CaseStudy $record): string => $record->byline())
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
                    ->relationship('author', 'name', fn (Builder $query): Builder => $query->whereIn('role', UserRole::values())),
            ])
            ->recordActions(AdminUi::recordActions([
                EditAction::make(),
                static::viewAction(),
                static::previewAction(),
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
            'index' => ListCaseStudies::route('/'),
            'create' => CreateCaseStudy::route('/create'),
            'edit' => EditCaseStudy::route('/{record}/edit'),
        ];
    }

    public static function viewAction(): Action
    {
        return Action::make('viewPublic')
            ->label('View')
            ->icon('heroicon-o-arrow-top-right-on-square')
            ->visible(fn (CaseStudy $record): bool => $record->isPublished())
            ->url(fn (CaseStudy $record): string => $record->publicUrl(), shouldOpenInNewTab: true);
    }

    public static function previewAction(): Action
    {
        return Action::make('preview')
            ->label('Preview')
            ->icon('heroicon-o-eye')
            ->visible(fn (CaseStudy $record): bool => ! $record->isPublished())
            ->url(fn (CaseStudy $record): string => $record->previewUrl(), shouldOpenInNewTab: true);
    }

    protected static function featuredImageColumn(): SpatieMediaLibraryImageColumn
    {
        $column = SpatieMediaLibraryImageColumn::make('featured_image')
            ->label('Thumbnail')
            ->collection('featured_image')
            ->circular();

        if (CaseStudy::mediaConversionsEnabled()) {
            $column->conversion('thumbnail');
        }

        return $column;
    }
}
