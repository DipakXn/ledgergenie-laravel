<?php

namespace App\Models\Concerns;

use App\Support\Slug\SlugGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

trait HasAutoSlug
{
    public static function bootHasAutoSlug(): void
    {
        static::saving(function (Model $model): void {
            /** @var self&Model $model */
            $model->applyAutoSlugOnSave();
        });
    }

    /**
     * Attribute used to generate the slug when unlocked (e.g. title, name).
     */
    protected function slugSourceAttribute(): string
    {
        return 'title';
    }

    /**
     * @return array<string, scalar|null>
     */
    protected function slugUniqueScope(): array
    {
        return [];
    }

    protected function slugEmptyFallback(): string
    {
        return 'item';
    }

    /**
     * Statuses that prevent slug changes after the record exists (pages, articles).
     *
     * @return list<string>
     */
    public function slugImmutableStatuses(): array
    {
        return [];
    }

    public function isSlugImmutableForStatus(?string $status = null): bool
    {
        if (! $this->exists) {
            return false;
        }

        $statuses = $this->slugImmutableStatuses();

        if ($statuses === []) {
            return false;
        }

        $resolved = is_string($status) && $status !== ''
            ? $status
            : (string) ($this->status ?? '');

        return in_array($resolved, $statuses, true);
    }

    protected function applyAutoSlugOnSave(): void
    {
        if ($this->slugIsImmutable()) {
            $this->guardImmutableSlug();

            return;
        }

        $generator = app(SlugGenerator::class);
        $ignoreId = $this->exists ? (int) $this->getKey() : null;
        $scope = $this->slugUniqueScope();
        $locked = (bool) ($this->slug_is_locked ?? false);
        $source = (string) ($this->{$this->slugSourceAttribute()} ?? '');

        if ($locked) {
            $slug = $this->resolveLockedSlug($generator, $source, $ignoreId, $scope);
        } else {
            $slug = $this->generateUnlockedSlug($generator, $source, $ignoreId, $scope);
        }

        $slug = $this->finalizeSlug($slug, $generator);
        $this->assertSlugNotReserved($slug);

        $this->slug = $slug;
    }

    protected function slugIsImmutable(): bool
    {
        if (! $this->exists) {
            return false;
        }

        $statuses = $this->slugImmutableStatuses();

        if ($statuses === []) {
            return false;
        }

        $status = (string) ($this->status ?? '');

        return in_array($status, $statuses, true);
    }

    protected function guardImmutableSlug(): void
    {
        if (! $this->isDirty('slug')) {
            return;
        }

        throw ValidationException::withMessages([
            'slug' => 'The slug cannot be changed while this record is published or scheduled. Set status to Draft first.',
            'data.slug' => 'The slug cannot be changed while this record is published or scheduled. Set status to Draft first.',
        ]);
    }

    /**
     * @param  array<string, scalar|null>  $scope
     */
    protected function resolveLockedSlug(SlugGenerator $generator, string $source, ?int $ignoreId, array $scope): string
    {
        $slugInput = trim((string) ($this->slug ?? ''));

        if ($slugInput === '') {
            $base = $generator->fromSource($source, $this->slugEmptyFallback());

            return $generator->ensureUnique($this, $base, $ignoreId, $scope);
        }

        $slug = $generator->normalizeManual($slugInput);
        $generator->assertAvailable($this, $slug, $ignoreId, $scope);

        return $slug;
    }

    /**
     * @param  array<string, scalar|null>  $scope
     */
    protected function generateUnlockedSlug(SlugGenerator $generator, string $source, ?int $ignoreId, array $scope): string
    {
        $base = $generator->fromSource($source, $this->slugEmptyFallback());

        return $generator->ensureUnique($this, $base, $ignoreId, $scope);
    }

    protected function finalizeSlug(string $slug, SlugGenerator $generator): string
    {
        return $slug;
    }

    protected function assertSlugNotReserved(string $slug): void
    {
        if (! method_exists($this, 'assertPageSlugNotReserved')) {
            return;
        }

        $this->assertPageSlugNotReserved($slug);
    }

    public function autoSlugFromSource(): string
    {
        $generator = app(SlugGenerator::class);
        $source = (string) ($this->{$this->slugSourceAttribute()} ?? '');

        return $generator->fromSource($source, $this->slugEmptyFallback());
    }

    public static function isSlugFormImmutable(?Model $record, mixed $status): bool
    {
        if ($record === null) {
            return false;
        }

        if (! in_array(HasAutoSlug::class, class_uses_recursive($record), true)) {
            return false;
        }

        /** @var Model&HasAutoSlug $record */
        return $record->isSlugImmutableForStatus(is_string($status) ? $status : null);
    }
}