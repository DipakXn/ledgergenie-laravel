<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesAdminModule;
use App\Filament\Resources\SignInRequestResource\Pages\ListSignInRequests;
use App\Filament\Resources\SignInRequestResource\Pages\ViewSignInRequest;
use App\Filament\Support\AdminUi;
use App\Models\SignInRequest;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use libphonenumber\PhoneNumberUtil;
use Throwable;

class SignInRequestResource extends Resource
{
    use AuthorizesAdminModule;

    protected static string $adminAbility = 'crm.sign_in_requests';

    protected static ?string $model = SignInRequest::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user-plus';

    protected static ?string $navigationLabel = 'Sign In Requests';

    protected static string | \UnitEnum | null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::unread()->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Onboarding Details (Step 1)')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('region')->label('Region / Country')->placeholder('—'),
                        TextEntry::make('user_type')->label('User Type')->badge(),
                        TextEntry::make('plan')
                            ->label('Selected Plan')
                            ->formatStateUsing(fn (?string $state, SignInRequest $record) => $record->planDisplayLabel()),
                        TextEntry::make('created_at')->label('Submitted At')->dateTime(),
                    ]),
                Section::make('Contact Details (Step 2)')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')->label('Full Name'),
                        TextEntry::make('email')->label('Email Address')->copyable(),
                        TextEntry::make('company')->label('Company Name')->placeholder('—'),
                        TextEntry::make('phone')
                            ->label('Contact Number')
                            ->placeholder('—')
                            ->formatStateUsing(function (?string $state) {
                                if (blank($state)) {
                                    return $state;
                                }
                                try {
                                    $phoneUtil = PhoneNumberUtil::getInstance();
                                    $phoneNumberProto = $phoneUtil->parse($state, null);
                                    $countryCode = $phoneNumberProto->getCountryCode();
                                    $nationalNumber = $phoneNumberProto->getNationalNumber();
                                    return '+' . $countryCode . ' ' . $nationalNumber;
                                } catch (Throwable $e) {
                                    return $state;
                                }
                            }),
                    ]),
                Section::make('Message / Requirements')
                    ->schema([
                        TextEntry::make('message')->label('')->placeholder('No message provided.')->columnSpanFull(),
                    ]),
                Section::make('Meta')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('ip_address')->label('IP Address')->placeholder('—'),
                        TextEntry::make('is_read')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (bool $state) => $state ? 'Read' : 'Unread')
                            ->color(fn (bool $state) => $state ? 'success' : 'danger'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                AdminUi::nameColumn(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('user_type')
                    ->label('User Type')
                    ->badge()
                    ->color(fn (string $state) => $state === 'CPA' ? 'primary' : 'success'),

                TextColumn::make('plan')
                    ->label('Plan')
                    ->limit(30)
                    ->formatStateUsing(fn (?string $state, SignInRequest $record) => $record->planDisplayLabel())
                    ->tooltip(fn (SignInRequest $record) => $record->planDisplayLabel()),

                TextColumn::make('region')
                    ->label('Region')
                    ->sortable(),

                AdminUi::readStatusColumn(),

                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Filter::make('unread')
                    ->label('Unread Only')
                    ->query(fn ($query) => $query->where('is_read', false))
                    ->toggle(),
                SelectFilter::make('user_type')
                    ->options([
                        'CPA' => 'CPA',
                        'Business' => 'Business',
                    ]),
            ])
            ->recordActions(AdminUi::recordActions([
                ViewAction::make(),
                Action::make('mark_read')
                    ->label('Mark as Read')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->hidden(fn (SignInRequest $record) => $record->is_read)
                    ->action(fn (SignInRequest $record) => $record->markAsRead()),
            ]))
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('mark_all_read')
                        ->label('Mark as Read')
                        ->icon('heroicon-o-check-circle')
                        ->action(fn ($records) => $records->each->markAsRead())
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSignInRequests::route('/'),
            'view'  => ViewSignInRequest::route('/{record}'),
        ];
    }
}
