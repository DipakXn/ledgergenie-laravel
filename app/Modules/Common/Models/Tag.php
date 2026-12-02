<?php

namespace App\Modules\Common\Models;

use App\Modules\Blog\Models\Article;
use App\Modules\Common\TaxonomyType;
use Database\Factories\TagFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Tag extends Model
{
    /** @use HasFactory<TagFactory> */
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'slug',
    ];

    protected $attributes = [
        'type' => TaxonomyType::BLOG,
    ];

    protected static function newFactory(): TagFactory
    {
        return TagFactory::new();
    }

    protected static function booted(): void
    {
        static::saving(function (Tag $tag): void {
            $tag->type = filled($tag->type) ? $tag->type : TaxonomyType::BLOG;
            $tag->slug = static::normalizeSlug($tag->slug, $tag->name, $tag->id, 'tag', $tag->type);
        });
    }

    public function scopeForBlog(Builder $query): Builder
    {
        return $query->where($query->getModel()->getTable().'.type', TaxonomyType::BLOG);
    }

    public function articles(): MorphToMany
    {
        return $this->morphedByMany(Article::class, 'taggable')->using(Taggable::class);
    }

    protected static function normalizeSlug(mixed $slug, mixed $fallback, mixed $ignoreId, string $emptyFallback, string $type): string
    {
        $ignore = is_numeric($ignoreId) ? (int) $ignoreId : null;
        $provided = Str::slug(trim((string) $slug));

        if ($provided !== '') {
            static::assertSlugAvailable($provided, $ignore, $type);

            return $provided;
        }

        $generated = Str::slug(trim((string) $fallback));

        return static::withNumericSuffix($generated !== '' ? $generated : $emptyFallback, $ignore, $type);
    }

    protected static function assertSlugAvailable(string $slug, ?int $ignoreId, string $type): void
    {
        $taken = static::query()
            ->where('type', $type)
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();

        if ($taken) {
            throw ValidationException::withMessages([
                'slug' => 'The slug has already been taken.',
                'data.slug' => 'The slug has already been taken.',
            ]);
        }
    }

    protected static function withNumericSuffix(string $slug, ?int $ignoreId, string $type): string
    {
        $original = $slug;
        $counter = 1;

        while (static::query()
            ->where('type', $type)
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$original}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
