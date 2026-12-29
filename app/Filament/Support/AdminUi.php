<?php

namespace App\Filament\Support;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\Size;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\HtmlString;

class AdminUi
{
    public static function initials(?string $name): string
    {
        $parts = preg_split('/\s+/', trim((string) $name)) ?: [];
        $parts = array_values(array_filter($parts));

        if ($parts === []) {
            return '?';
        }

        $first = mb_strtoupper(mb_substr($parts[0], 0, 1));
        $last = count($parts) > 1
            ? mb_strtoupper(mb_substr($parts[array_key_last($parts)], 0, 1))
            : '';

        return $first.$last;
    }

    public static function personCell(?string $name, ?string $email = null): HtmlString
    {
        $displayName = filled($name) ? $name : 'Unknown';
        $initials = e(static::initials($displayName));
        $safeName = e($displayName);
        $emailHtml = filled($email)
            ? '<span class="lg-person-email">'.e($email).'</span>'
            : '';

        return new HtmlString(
            '<div class="lg-person-cell">'.
                '<span class="lg-avatar" aria-hidden="true">'.$initials.'</span>'.
                '<span class="lg-person-meta">'.
                    '<span class="lg-person-name">'.$safeName.'</span>'.
                    $emailHtml.
                '</span>'.
            '</div>'
        );
    }

    public static function nameColumn(string $nameAttribute = 'name', string $emailAttribute = 'email'): TextColumn
    {
        return TextColumn::make($nameAttribute)
            ->label('Name')
            ->html()
            ->searchable()
            ->sortable()
            ->formatStateUsing(function ($state, $record) use ($nameAttribute, $emailAttribute) {
                return static::personCell(
                    $record->{$nameAttribute} ?? $state,
                    $record->{$emailAttribute} ?? null,
                );
            });
    }

    public static function readStatusColumn(string $attribute = 'is_read'): TextColumn
    {
        return TextColumn::make($attribute)
            ->label('Status')
            ->badge()
            ->formatStateUsing(fn ($state): string => $state ? 'Read' : 'Unread')
            ->color(fn ($state): string => $state ? 'success' : 'warning');
    }

    /**
     * @param  array<Action>  $actions
     * @return array<ActionGroup>
     */
    public static function recordActions(array $actions): array
    {
        if ($actions === []) {
            return [];
        }

        return [
            ActionGroup::make($actions)
                ->label('Actions')
                ->icon(Heroicon::EllipsisVertical)
                ->iconPosition(IconPosition::Before)
                ->button()
                ->outlined()
                ->color('gray')
                ->size(Size::Small)
                ->extraAttributes(['class' => 'lg-ta-record-actions']),
        ];
    }
}
