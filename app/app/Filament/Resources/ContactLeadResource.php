<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use libphonenumber\PhoneNumberUtil;
use Throwable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\Filter;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\ContactLeadResource\Pages\ListContactLeads;
use App\Filament\Resources\ContactLeadResource\Pages\ViewContactLead;
use App\Filament\Resources\ContactLeadResource\Pages;
use App\Models\ContactLead;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactLeadResource extends Resource
{
    protected static ?string $model = ContactLead::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Contact Leads';

    protected static string | \UnitEnum | null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 1;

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
                Section::make('Contact Information')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')->label('Name'),
                        TextEntry::make('email')->label('Email')->copyable(),
                        TextEntry::make('company')->label('Company')->placeholder('—'),
                        TextEntry::make('phone')
                            ->label('Phone')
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
                        TextEntry::make('source_page')->label('Source Page')->badge(),
                        TextEntry::make('created_at')->label('Submitted At')->dateTime(),
                    ]),
                Section::make('Message')
                    ->schema([
                        TextEntry::make('message')->label('')->columnSpanFull(),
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
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('company')
                    ->label('Company')
                    ->placeholder('—')
                    ->searchable(),

                TextColumn::make('source_page')
                    ->label('Source')
                    ->badge()
                    ->color('gray'),

                IconColumn::make('is_read')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-envelope')
                    ->trueColor('success')
                    ->falseColor('danger'),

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
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('mark_read')
                    ->label('Mark as Read')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->hidden(fn (ContactLead $record) => $record->is_read)
                    ->action(fn (ContactLead $record) => $record->markAsRead()),
            ])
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
            'index' => ListContactLeads::route('/'),
            'view'  => ViewContactLead::route('/{record}'),
        ];
    }
}
