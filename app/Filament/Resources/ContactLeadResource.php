<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactLeadResource\Pages;
use App\Models\ContactLead;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;

class ContactLeadResource extends Resource
{
    protected static ?string $model = ContactLead::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Contact Leads';

    protected static ?string $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::unread()->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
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
                                    $phoneUtil = \libphonenumber\PhoneNumberUtil::getInstance();
                                    $phoneNumberProto = $phoneUtil->parse($state, null);
                                    $countryCode = $phoneNumberProto->getCountryCode();
                                    $nationalNumber = $phoneNumberProto->getNationalNumber();
                                    return '+' . $countryCode . ' ' . $nationalNumber;
                                } catch (\Throwable $e) {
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
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('company')
                    ->label('Company')
                    ->placeholder('—')
                    ->searchable(),

                Tables\Columns\TextColumn::make('source_page')
                    ->label('Source')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\IconColumn::make('is_read')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-envelope')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\Filter::make('unread')
                    ->label('Unread Only')
                    ->query(fn ($query) => $query->where('is_read', false))
                    ->toggle(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Action::make('mark_read')
                    ->label('Mark as Read')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->hidden(fn (ContactLead $record) => $record->is_read)
                    ->action(fn (ContactLead $record) => $record->markAsRead()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('mark_all_read')
                        ->label('Mark as Read')
                        ->icon('heroicon-o-check-circle')
                        ->action(fn ($records) => $records->each->markAsRead())
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactLeads::route('/'),
            'view'  => Pages\ViewContactLead::route('/{record}'),
        ];
    }
}
