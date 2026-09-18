<?php

namespace App\Filament\Resources;

use App\Enums\EmailLogStatus;
use App\Filament\Clusters\SmtpSettings\SmtpSettingsCluster;
use App\Filament\Resources\EmailLogResource\Pages\ListEmailLogs;
use App\Filament\Resources\EmailLogResource\Pages\ViewEmailLog;
use App\Models\EmailLog;
use App\Services\Mail\EmailResender;
use App\Services\Mail\MailErrorSanitizer;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use RuntimeException;
use Throwable;

class EmailLogResource extends Resource
{
    protected static ?string $model = EmailLog::class;

    protected static ?string $cluster = SmtpSettingsCluster::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Email Logs';

    protected static ?string $modelLabel = 'Email Log';

    protected static ?string $slug = 'email-logs';

    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user !== null && in_array($user->role ?? null, ['super_admin', 'admin'], true);
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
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
                Section::make('Message')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('subject')->label('Subject')->columnSpanFull(),
                        TextEntry::make('recipient')->label('Recipient')->copyable(),
                        TextEntry::make('sender')->label('Sender')->copyable(),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (EmailLogStatus $state) => $state->label())
                            ->color(fn (EmailLogStatus $state) => $state->color()),
                        TextEntry::make('created_at')->label('Date & Time')->dateTime(),
                    ]),
                Section::make('Connection')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('mailer')->label('Mailer')->placeholder('—'),
                        TextEntry::make('connection_summary')->label('SMTP server / connection')->placeholder('—')->columnSpanFull(),
                        TextEntry::make('smtp_host')->label('SMTP host')->placeholder('—'),
                        TextEntry::make('smtp_port')->label('SMTP port')->placeholder('—'),
                        TextEntry::make('encryption')->label('Encryption')->placeholder('—'),
                        TextEntry::make('mailable')->label('Mailable')->placeholder('—'),
                    ]),
                Section::make('Email body')
                    ->schema([
                        TextEntry::make('body')
                            ->hiddenLabel()
                            ->html()
                            ->formatStateUsing(function (?string $state): ?HtmlString {
                                if (! filled($state)) {
                                    return null;
                                }

                                $preview = str_contains($state, '<')
                                    ? $state
                                    : '<pre style="white-space:pre-wrap;font-family:inherit;margin:0">'.e($state).'</pre>';

                                return new HtmlString(
                                    '<iframe class="lg-smtp-email-frame" title="Email body preview" sandbox="allow-same-origin" referrerpolicy="no-referrer" style="display:block;width:100%;min-height:32rem;height:36rem;border:0;background:#fff" srcdoc="'.e($preview).'"></iframe>'
                                );
                            })
                            ->placeholder('No body was stored for this message.')
                            ->columnSpanFull()
                            ->extraAttributes(['class' => 'lg-smtp-email-body']),
                    ]),
                Section::make('Failure details')
                    ->schema([
                        TextEntry::make('error_message')
                            ->label('Error message')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ])
                    ->visible(fn (EmailLog $record) => $record->status === EmailLogStatus::Failed),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subject')
                    ->label('Subject')
                    ->searchable()
                    ->limit(48)
                    ->sortable(),
                TextColumn::make('recipient')
                    ->label('Recipient')
                    ->searchable()
                    ->limit(36),
                TextColumn::make('sender')
                    ->label('Sender')
                    ->searchable()
                    ->limit(36)
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (EmailLogStatus $state) => $state->label())
                    ->color(fn (EmailLogStatus $state) => $state->color()),
                TextColumn::make('mailer')
                    ->label('Mailer')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Date & Time')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->searchPlaceholder('Search subject, recipient, or sender')
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(25)
            ->recordUrl(fn (EmailLog $record): string => static::getUrl('view', ['record' => $record]))
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(EmailLogStatus::options()),
                Filter::make('created_at')
                    ->schema([
                        DatePicker::make('from')->label('From'),
                        DatePicker::make('until')->label('Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn (Builder $inner, $date) => $inner->whereDate('created_at', '>=', $date))
                            ->when($data['until'] ?? null, fn (Builder $inner, $date) => $inner->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('resend')
                    ->label('Resend')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn (EmailLog $record) => $record->canResend())
                    ->requiresConfirmation()
                    ->modalHeading('Resend this email?')
                    ->modalDescription('A new send will create exactly one new Email Log entry.')
                    ->action(function (EmailLog $record) {
                        try {
                            app(EmailResender::class)->resend($record);

                            Notification::make()
                                ->title('Email resent')
                                ->success()
                                ->send();
                        } catch (RuntimeException $e) {
                            Notification::make()
                                ->title('Resend unavailable')
                                ->body($e->getMessage())
                                ->warning()
                                ->send();
                        } catch (Throwable $e) {
                            Notification::make()
                                ->title('Resend failed')
                                ->body(app(MailErrorSanitizer::class)->sanitize($e))
                                ->danger()
                                ->send();
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmailLogs::route('/'),
            'view' => ViewEmailLog::route('/{record}'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            \App\Filament\Resources\EmailLogResource\Widgets\EmailLogStats::class,
        ];
    }
}
