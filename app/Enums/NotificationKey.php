<?php

namespace App\Enums;

enum NotificationKey: string
{
    case Default = 'default';
    case Contact = 'contact';
    case SignIn = 'sign_in';
    case BookDemo = 'book_demo';

    public function label(): string
    {
        return match ($this) {
            self::Default => 'Default admin notifications',
            self::Contact => 'Contact form',
            self::SignIn => 'Sign-in / onboarding',
            self::BookDemo => 'Book a demo',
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
