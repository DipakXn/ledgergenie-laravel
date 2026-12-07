<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RedirectMatchType: string implements HasLabel
{
    case Exact = 'exact';
    case Contains = 'contains';
    case StartsWith = 'starts_with';
    case EndsWith = 'ends_with';
    case Regex = 'regex';

    public function getLabel(): string
    {
        return match ($this) {
            self::Exact => 'Exact',
            self::Contains => 'Contains',
            self::StartsWith => 'Starts With',
            self::EndsWith => 'Ends With',
            self::Regex => 'Regex',
        };
    }

    public static function tryParse(mixed $value): ?self
    {
        if ($value instanceof self) {
            return $value;
        }

        if (! is_string($value) || $value === '') {
            return null;
        }

        return self::tryFrom($value);
    }
}
