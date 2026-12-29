<?php

namespace App\Filament\Resources;

use App\Enums\RedirectMatchType;
use App\Enums\RedirectStatus;
use App\Filament\Concerns\AuthorizesAdminModule;
use App\Filament\Resources\UrlRedirectResource\Pages\CreateUrlRedirect;
use App\Filament\Resources\UrlRedirectResource\Pages\EditUrlRedirect;
use App\Filament\Resources\UrlRedirectResource\Pages\ListUrlRedirects;
use App\Filament\Support\AdminUi;
use App\Models\UrlRedirect;
use App\Services\Redirects\UrlRedirectValidator;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UrlRedirectResource extends Resource
{
    use AuthorizesAdminModule;

    protected static string $adminAbility = 'admin.redirects';

    protected static ?string $model = UrlRedirect::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-uturn-right';

    protected static ?string $navigationLabel = 'Redirects';

    protected static ?string $modelLabel = 'Redirect';

    protected static ?string $pluralModelLabel = 'Redirects';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 22;

    protected static ?string $recordTitleAttribute = 'destination_url';

    public static function canRestore(Model $record): bool
    {
        return static::canDelete($record);
    }

    public static function canRestoreAny(): bool
    {
        return static::canDeleteAny();
    }

    public static function canForceDelete(Model $record): bool
    {
        return static::canDelete($record);
    }

    public static function canForceDeleteAny(): bool
    {
        return static::canDeleteAny();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('sources');
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $raw
     * @return array<string, mixed>
     */
    public static function validateFormData(array $data, array $raw, ?int $ignoreId = null): array
    {
        $payload = $data;
        $payload['sources'] = $raw['sources'] ?? $data['sources'] ?? [];

        $cleaned = app(UrlRedirectValidator::class)->validate($payload, $ignoreId);
        unset($cleaned['sources']);

        return $cleaned;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Source URLs')
                    ->description('Redirects run only when this path would otherwise return a 404. Live pages and existing routes stay in place.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('sources')
                            ->relationship()
                            ->hiddenLabel()
                            ->minItems(1)
                            ->defaultItems(1)
                            ->addActionLabel('Add another')
                            ->deleteAction(fn (Action $action): Action => $action->label('Remove')->link()->color('danger'))
                            ->schema([
                                TextInput::make('source_url')
                                    ->label('Source URL')
                                    ->placeholder('Enter the full source path')
                                    ->required()
                                    ->maxLength(2048)
                                    ->helperText('A site path such as /old-page/.'),

                                Select::make('match_type')
                                    ->label('Match')
                                    ->options(RedirectMatchType::class)
                                    ->default(RedirectMatchType::Exact->value)
                                    ->required()
                                    ->native(false),

                                Checkbox::make('ignore_case')
                                    ->label('Ignore Case')
                                    ->default(false),
                            ])
                            ->columnSpanFull(),
                    ]),

                Section::make('Destination')
                    ->description('301 responses are the default for permanent moves. 410 and 451 remove the URL without sending visitors somewhere else.')
                    ->columnSpanFull()
                    ->columns(1)
                    ->schema([
                        TextInput::make('destination_url')
                            ->label('Destination URL')
                            ->placeholder('/thank-you/ or https://example.com/thank-you/')
                            ->maxLength(2048)
                            ->columnSpanFull()
                            ->visible(fn (Get $get): bool => static::destinationRequired($get('status_code')))
                            ->required(fn (Get $get): bool => static::destinationRequired($get('status_code')))
                            ->helperText('A site path starting with /, or a full http(s) URL.'),

                        ToggleButtons::make('status_code')
                            ->label('Redirection Type')
                            ->options(RedirectStatus::class)
                            ->default(RedirectStatus::Permanent->value)
                            ->columns(['default' => 1, 'sm' => 2, 'xl' => 3])
                            ->columnSpanFull()
                            ->extraAttributes(['class' => 'lg-redirect-type-toggle'])
                            ->required()
                            ->live(),

                        ToggleButtons::make('is_active')
                            ->label('Status')
                            ->boolean('Activate', 'Deactivate')
                            ->default(true)
                            ->grouped()
                            ->columnSpanFull()
                            ->extraFieldWrapperAttributes(['class' => 'lg-redirect-status-field'])
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sources.source_url')
                    ->label('From')
                    ->listWithLineBreaks()
                    ->limitList(2)
                    ->searchable(),

                TextColumn::make('destination_url')
                    ->label('To')
                    ->placeholder('—')
                    ->searchable()
                    ->limit(60),

                TextColumn::make('status_code')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(function (RedirectStatus|int|string|null $state): string {
                        return RedirectStatus::tryParse($state)?->getLabel() ?? (string) $state;
                    }),

                TextColumn::make('hit_count')
                    ->label('Hits')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('last_accessed_at')
                    ->label('Last Accessed')
                    ->dateTime()
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions(AdminUi::recordActions([
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ]))
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUrlRedirects::route('/'),
            'create' => CreateUrlRedirect::route('/create'),
            'edit' => EditUrlRedirect::route('/{record}/edit'),
        ];
    }

    private static function destinationRequired(mixed $status): bool
    {
        return RedirectStatus::tryParse($status)?->requiresDestination() ?? true;
    }
}
