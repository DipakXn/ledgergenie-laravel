<?php

namespace App\Support\Media;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

final class SeoMediaFileName
{
    public static function fromClientOriginalName(string $originalClientName): string
    {
        return self::candidate($originalClientName);
    }

    public static function forModel(string $originalClientName, HasMedia $model): string
    {
        $extension = strtolower(pathinfo($originalClientName, PATHINFO_EXTENSION));
        $base = self::sluggedBasename($originalClientName);

        $candidate = $extension !== '' ? "{$base}.{$extension}" : $base;
        $suffix = 2;

        while (self::existsForModel($model, $candidate)) {
            $candidate = $extension !== '' ? "{$base}-{$suffix}.{$extension}" : "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    public static function sluggedBasename(string $originalClientName): string
    {
        $base = Str::slug(pathinfo($originalClientName, PATHINFO_FILENAME));

        return $base === '' ? 'file' : $base;
    }

    private static function candidate(string $originalClientName): string
    {
        $extension = strtolower(pathinfo($originalClientName, PATHINFO_EXTENSION));
        $base = self::sluggedBasename($originalClientName);

        return $extension !== '' ? "{$base}.{$extension}" : $base;
    }

    private static function existsForModel(HasMedia $model, string $fileName): bool
    {
        if (! $model instanceof Model || ! $model->exists) {
            return false;
        }

        return Media::query()
            ->where('model_type', $model->getMorphClass())
            ->where('model_id', $model->getKey())
            ->where('file_name', $fileName)
            ->exists();
    }
}
