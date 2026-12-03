<?php

namespace App\Support\Slug;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SlugGenerator
{
    public function fromSource(string $source, string $fallback = 'item'): string
    {
        $slug = Str::slug(trim($source));

        return $slug !== '' ? $slug : $fallback;
    }

    public function normalizeManual(string $raw): string
    {
        return Str::slug(trim($raw));
    }

    /**
     * @param  array<string, scalar|null>  $scope
     */
    public function ensureUnique(Model $model, string $base, ?int $ignoreId = null, array $scope = []): string
    {
        $slug = $base !== '' ? $base : 'item';
        $original = $slug;
        $counter = 1;

        while ($this->queryExists($model, $slug, $ignoreId, $scope)) {
            $slug = "{$original}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * @param  array<string, scalar|null>  $scope
     */
    public function assertAvailable(Model $model, string $slug, ?int $ignoreId = null, array $scope = []): void
    {
        if ($this->queryExists($model, $slug, $ignoreId, $scope)) {
            throw ValidationException::withMessages([
                'slug' => 'The slug has already been taken.',
                'data.slug' => 'The slug has already been taken.',
            ]);
        }
    }

    public function isReserved(string $slug): bool
    {
        $normalized = $slug === '/' ? '/' : $this->normalizeManual($slug);

        return in_array($normalized, config('slugs.reserved', []), true);
    }

    /**
     * @param  array<string, scalar|null>  $scope
     */
    protected function queryExists(Model $model, string $slug, ?int $ignoreId, array $scope): bool
    {
        /** @var Builder $query */
        $query = $model->newQuery()->where($model->getTable().'.slug', $slug);

        foreach ($scope as $column => $value) {
            $query->where($column, $value);
        }

        if ($ignoreId !== null) {
            $query->where($model->getQualifiedKeyName(), '!=', $ignoreId);
        }

        return $query->exists();
    }
}