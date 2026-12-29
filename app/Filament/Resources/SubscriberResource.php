<?php

namespace App\Filament\Resources;

use App\Enums\NewsletterList;
use App\Filament\Concerns\AuthorizesAdminModule;
use App\Filament\Support\AdminUi;
use App\Filament\Resources\SubscriberResource\Pages\ListSubscribers;
use App\Filament\Resources\SubscriberResource\Pages\ViewSubscriber;
use App\Modules\Newsletter\Models\Subscriber;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\Filter;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SubscriberResource extends Resource
{
    use AuthorizesAdminModule;

    protected static string $adminAbility = 'crm.subscribers';

    protected static ?string $model = Subscriber::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-envelope-open';

    protected static ?string $navigationLabel = 'Newsletter';

    protected static string|\UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'newsletter subscriber';

    protected static ?string $pluralModelLabel = 'newsletter subscribers';

    protected static ?string $recordTitleAttribute = 'email';

    public static function getGloballySearchableAttributes(): array
    {
        return ['email'];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::unread()->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subscription')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('email')
                            ->label('Email')
                            ->copyable(),
                        TextEntry::make('newsletter_list')
                            ->label('Newsletter')
                            ->badge()
                            ->formatStateUsing(fn (?NewsletterList $state): string => $state?->label() ?? NewsletterList::Blog->label())
                            ->color(fn (?NewsletterList $state): string => $state === NewsletterList::CaseStudy ? 'info' : 'primary'),
                        TextEntry::make('is_active')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                        TextEntry::make('subscribed_at')
                            ->label('Subscribed')
                            ->dateTime()
                            ->placeholder('—'),
                        TextEntry::make('created_at')
                            ->label('Received')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->label('Updated')
                            ->dateTime(),
                    ]),
                Section::make('Meta')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('is_read')
                            ->label('Review status')
                            ->badge()
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Read' : 'Unread')
                            ->color(fn (bool $state): string => $state ? 'success' : 'danger'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('newsletter_list')
                    ->label('Newsletter')
                    ->badge()
                    ->formatStateUsing(fn (?NewsletterList $state): string => $state?->label() ?? NewsletterList::Blog->label())
                    ->color(fn (?NewsletterList $state): string => $state === NewsletterList::CaseStudy ? 'info' : 'primary')
                    ->sortable(),
                TextColumn::make('is_active')
                    ->label('Subscription')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                AdminUi::readStatusColumn(),
                TextColumn::make('subscribed_at')
                    ->label('Subscribed')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('subscribed_at', 'desc')
            ->filters([
                Filter::make('unread')
                    ->label('Unread Only')
                    ->query(fn ($query) => $query->where('is_read', false))
                    ->toggle(),
                SelectFilter::make('is_active')
                    ->label('Subscription')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ]),
                SelectFilter::make('newsletter_list')
                    ->label('Newsletter')
                    ->options(collect(NewsletterList::cases())->mapWithKeys(
                        fn (NewsletterList $list): array => [$list->value => $list->label()]
                    )->all()),
            ])
            ->recordActions(AdminUi::recordActions([
                ViewAction::make(),
                Action::make('mark_read')
                    ->label('Mark as Read')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->hidden(fn (Subscriber $record) => $record->is_read)
                    ->action(fn (Subscriber $record) => $record->markAsRead()),
                DeleteAction::make(),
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
            'index' => ListSubscribers::route('/'),
            'view' => ViewSubscriber::route('/{record}'),
        ];
    }
}
