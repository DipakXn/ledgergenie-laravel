<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RedirectStatus: int implements HasLabel
{
    case Permanent = 301;
    case Found = 302;
    case Temporary = 307;
    case Gone = 410;
    case Legal = 451;

    public function getLabel(): string
    {
        return match ($this) {
            self::Permanent => '301 Permanent Move',
            self::Found => '302 Temporary Move',
            self::Temporary => '307 Temporary Redirect',
            self::Gone => '410 Content Deleted',
            self::Legal => '451 Content Unavailable for Legal Reasons',
        };
    }

    public function requiresDestination(): bool
    {
        return match ($this) {
            self::Gone, self::Legal => false,
            default => true,
        };
    }

    public static function tryParse(mixed $value): ?self
    {
        if ($value instanceof self) {
            return $value;
        }

        if ($value === null || $value === '') {
            return null;
        }

        return self::tryFrom((int) $value);
    }
}
