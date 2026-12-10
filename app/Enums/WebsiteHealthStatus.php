<?php

namespace App\Enums;

enum WebsiteHealthStatus: string
{
    case Healthy = 'healthy';
    case Warning = 'warning';
    case Unhealthy = 'unhealthy';
    case Skipped = 'skipped';

    public function label(): string
    {
        return match ($this) {
            self::Healthy => 'Healthy',
            self::Warning => 'Warning',
            self::Unhealthy => 'Unhealthy',
            self::Skipped => 'Skipped',
        };
    }

    public function isWorseThan(self $other): bool
    {
        return $this->severity() > $other->severity();
    }

    public function severity(): int
    {
        return match ($this) {
            self::Healthy => 0,
            self::Skipped => 1,
            self::Warning => 2,
            self::Unhealthy => 3,
        };
    }
}