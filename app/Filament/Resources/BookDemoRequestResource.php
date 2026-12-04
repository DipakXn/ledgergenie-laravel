<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AuthorizesAdminModule;
use App\Filament\Resources\BookDemoRequestResource\Pages\ListBookDemoRequests;
use App\Filament\Resources\BookDemoRequestResource\Pages\ViewBookDemoRequest;
use App\Filament\Support\AdminUi;
use App\Models\BookDemoRequest;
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

class BookDemoRequestResource extends Resource
{
    use AuthorizesAdminModule;

    protected static string $adminAbility = 'crm.book_demo_requests';

    protected static ?string $model = BookDemoRequest::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Book Demo Requests';

    protected static string | \UnitEnum | null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 3;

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
                Section::make('Schedule & Plan Details')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('region')->label('Region / Country'),
                        TextEntry::make('user_type')->label('User Type')->badge(),
                        TextEntry::make('plan')->label('Selected Plan'),
                        TextEntry::make('preferred_date')->label('Preferred Date')->date('d-M-Y'),
                        TextEntry::make('preferred_time')->label('Preferred Time')->badge()->color('success'),
                        TextEntry::make('created_at')->label('Submitted At')->dateTime(),
                    ]),
                Section::make('Contact Details')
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
                Section::make('Special Instructions / Message')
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
                        TextEntry::make('calendly_invitee_uri')
                            ->label('Source')
                            ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Calendly' : 'Website form'),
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
                    ->limit(25)
                    ->tooltip(fn (BookDemoRequest $record) => $record->plan),

                TextColumn::make('preferred_date')
                    ->label('Preferred Date')
                    ->date('d-M-Y')
                    ->sortable(),

                TextColumn::make('preferred_time')
                    ->label('Preferred Time')
                    ->badge()
                    ->color('success')
                    ->sortable(),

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
                    ->hidden(fn (BookDemoRequest $record) => $record->is_read)
                    ->action(fn (BookDemoRequest $record) => $record->markAsRead()),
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
            'index' => ListBookDemoRequests::route('/'),
            'view'  => ViewBookDemoRequest::route('/{record}'),
        ];
    }
}
