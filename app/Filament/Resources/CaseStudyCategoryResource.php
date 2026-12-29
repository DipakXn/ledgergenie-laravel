<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesAdminModule;
use App\Filament\Support\AdminUi;
use App\Filament\Forms\SlugFields;
use App\Filament\Resources\CaseStudyCategoryResource\Pages\CreateCaseStudyCategory;
use App\Filament\Resources\CaseStudyCategoryResource\Pages\EditCaseStudyCategory;
use App\Filament\Resources\CaseStudyCategoryResource\Pages\ListCaseStudyCategories;
use App\Modules\Common\Models\Category;
use App\Modules\Common\TaxonomyType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class CaseStudyCategoryResource extends Resource
{
    use AuthorizesAdminModule;

    protected static string $adminAbility = 'cms.case_study_categories';

    protected static ?string $model = Category::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationLabel = 'Case Study Categories';

    protected static string|\UnitEnum|null $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 1;

    public static function getNavigationParentItem(): ?string
    {
        return CaseStudyResource::getNavigationLabel();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->forCaseStudy();
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'slug'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                SlugFields::configureSourceField(
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    trackPublishState: false,
                ),

                ...SlugFields::schema(
                    sourceField: 'name',
                    trackPublishState: false,
                    slugInputExtra: fn (TextInput $field): mixed => $field->unique(
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('type', TaxonomyType::CASE_STUDY),
                    ),
                ),

                Textarea::make('description')
                    ->maxLength(1000)
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('case_studies_count')
                    ->counts('caseStudies')
                    ->label('Case studies'),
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

    public static function getPages(): array
    {
        return [
            'index' => ListCaseStudyCategories::route('/'),
            'create' => CreateCaseStudyCategory::route('/create'),
            'edit' => EditCaseStudyCategory::route('/{record}/edit'),
        ];
    }
}
