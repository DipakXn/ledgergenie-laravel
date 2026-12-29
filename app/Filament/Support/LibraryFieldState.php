<?php

namespace App\Filament\Support;

final class LibraryFieldState
{
    public static function token(int $assetId): string
    {
        return 'library:'.$assetId;
    }

    /**
     * @return array<string, string>
     */
    public static function state(int $assetId): array
    {
        $token = self::token($assetId);

        return [$token => $token];
    }

    public static function assetId(mixed $value): ?int
    {
        if (! is_string($value) || ! preg_match('/^library:(\d+)$/', $value, $matches)) {
            return null;
        }

        $assetId = (int) $matches[1];

        return $assetId > 0 ? $assetId : null;
    }
}
