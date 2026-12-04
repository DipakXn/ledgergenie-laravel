<?php

namespace App\Filament\Resources;

use App\Enums\UserRole;
use App\Filament\Concerns\AuthorizesAdminModule;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Filament\Support\AdminUi;
use App\Models\User;
use App\Policies\UserPolicy;
use App\Support\Admin\AdminCapabilities;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserResource extends Resource
{
    use AuthorizesAdminModule;

    protected static ?string $model = User::class;

    protected static string $adminAbility = 'admin.users';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Users';

    protected static string | \UnitEnum | null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email'];
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->can('update', $record) ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->can('delete', $record) ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('view', $record) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Select::make('role')
                            ->options(fn (): array => AdminCapabilities::assignableRoleOptionsFor(
                                auth()->user() instanceof User ? auth()->user() : null,
                            ))
                            ->required()
                            ->default(UserRole::Admin->value)
                            ->in(fn (): array => AdminCapabilities::assignableRoleValuesFor(
                                auth()->user() instanceof User ? auth()->user() : null,
                            )),

                        Toggle::make('is_active')
                            ->label('Account active')
                            ->default(true)
                            ->inline(false),

                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context) => $context === 'create')
                            ->rule(fn (string $context) => $context === 'create'
                                ? Password::defaults()
                                : ['nullable', Password::defaults()])
                            ->same('password_confirmation')
                            ->maxLength(255)
                            ->label(fn (string $context) => $context === 'create' ? 'Password' : 'New Password (leave blank to keep current)'),

                        TextInput::make('password_confirmation')
                            ->password()
                            ->revealable()
                            ->dehydrated(false)
                            ->required(fn (string $context, $get) => $context === 'create' || filled($get('password')))
                            ->maxLength(255)
                            ->label(fn (string $context) => $context === 'create' ? 'Confirm Password' : 'Confirm New Password'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                AdminUi::nameColumn(),

                TextColumn::make('email')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->color(fn (UserRole|string|null $state): string => static::roleBadgeColor($state))
                    ->formatStateUsing(fn (UserRole|string|null $state) => static::roleLabel($state)),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('role')
                    ->options(UserRole::options()),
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

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $actor = auth()->user();

        if ($actor instanceof User) {
            $query->visibleTo($actor);
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit'   => EditUser::route('/{record}/edit'),
        ];
    }

    public static function assertAssignableRole(UserRole|string $role): void
    {
        $actor = auth()->user();

        if (! $actor instanceof User) {
            throw ValidationException::withMessages(['role' => 'You are not authorized to assign roles.']);
        }

        $value = $role instanceof UserRole ? $role->value : (string) $role;
        $enum = UserRole::tryFrom($value);

        $policy = app(UserPolicy::class);

        if ($enum === null || ! $policy->assignRole($actor, $enum)) {
            throw ValidationException::withMessages(['role' => 'You are not authorized to assign this role.']);
        }
    }

    public static function roleLabel(UserRole|string|null $state): string
    {
        if ($state instanceof UserRole) {
            return $state->label();
        }

        return UserRole::tryFrom((string) $state)?->label() ?? (string) $state;
    }

    public static function roleBadgeColor(UserRole|string|null $state): string
    {
        if ($state instanceof UserRole) {
            return $state->badgeColor();
        }

        return UserRole::tryFrom((string) $state)?->badgeColor() ?? 'gray';
    }
}