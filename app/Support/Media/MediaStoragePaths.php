<?php

namespace App\Support\Media;

use Illuminate\Support\Str;

/**
 * Resolves media disk paths for the split docroot layout used on LedgerGenie servers.
 *
 * Laravel runs outside public_html, while browsers load uploads from public_html (or public_html/stg).
 */
final class MediaStoragePaths
{
    public const STAGING_UPLOAD_ROOT = '/home/ledgergenie/public_html/stg/uploads';

    public const PRODUCTION_UPLOAD_ROOT = '/home/ledgergenie/public_html/uploads';

    public const DEFAULT_RELATIVE_ROOT = 'public/uploads';

    public const DEFAULT_URL = '/uploads';

    public static function root(): string
    {
        $explicit = env('MEDIA_ROOT');

        if (is_string($explicit) && $explicit !== '') {
            return self::resolveExplicitRoot($explicit);
        }

        return self::defaultRootForEnvironment();
    }

    public static function url(): string
    {
        $explicit = env('MEDIA_URL');

        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }

        return self::DEFAULT_URL;
    }

    private static function resolveExplicitRoot(string $root): string
    {
        if (self::isAbsolutePath($root)) {
            return $root;
        }

        $normalized = str_replace('\\', '/', $root);

        if (
            in_array(self::applicationEnvironment(), ['staging', 'production'], true)
            && $normalized === self::DEFAULT_RELATIVE_ROOT
        ) {
            return self::defaultRootForEnvironment();
        }

        return base_path($root);
    }

    private static function defaultRootForEnvironment(): string
    {
        return match (self::applicationEnvironment()) {
            'staging' => self::STAGING_UPLOAD_ROOT,
            'production' => self::PRODUCTION_UPLOAD_ROOT,
            default => base_path(self::DEFAULT_RELATIVE_ROOT),
        };
    }

    private static function applicationEnvironment(): string
    {
        try {
            return (string) config('app.env', 'production');
        } catch (\Throwable) {
            return (string) env('APP_ENV', 'production');
        }
    }

    private static function isAbsolutePath(string $path): bool
    {
        return Str::startsWith($path, ['/', '\\']) || (bool) preg_match('/^[a-zA-Z]:[\\\\\/]/', $path);
    }
}