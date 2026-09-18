<?php

namespace App\Enums;

enum SmtpAuthentication: string
{
    case Auto = 'auto';
    case None = 'none';
    case Login = 'login';
    case Plain = 'plain';
    case CramMd5 = 'cram-md5';
    case Xoauth2 = 'xoauth2';

    public function label(): string
    {
        return match ($this) {
            self::Auto => 'Auto / Server Default',
            self::None => 'None',
            self::Login => 'LOGIN',
            self::Plain => 'PLAIN',
            self::CramMd5 => 'CRAM-MD5',
            self::Xoauth2 => 'XOAUTH2',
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
