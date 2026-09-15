<?php

namespace App\Enums;

enum SmtpEncryption: string
{
    case None = 'none';
    case Tls = 'tls';
    case Ssl = 'ssl';

    public function label(): string
    {
        return match ($this) {
            self::None => 'None',
            self::Tls => 'TLS / STARTTLS',
            self::Ssl => 'SSL',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [$case->value => $case->label()])
            ->all();
    }
}
