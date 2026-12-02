<?php

namespace App\Modules\Common\Models;

use App\Modules\Blog\Models\Article;
use App\Modules\Common\TaxonomyType;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    protected $fillable = [
        'type',
        'name',
        'slug',
        'description',
    ];

    protected $attributes = [
        'type' => TaxonomyType::BLOG,
    ];

    protected static function newFactory(): CategoryFactory
    {
        return CategoryFactory::new();
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category): void {
            $category->type = filled($category->type) ? $category->type : TaxonomyType::BLOG;
            $category->slug = static::normalizeSlug($category->slug, $category->name, $category->id, 'category', $category->type);
        });
    }

    public function scopeForBlog(Builder $query): Builder
    {
        return $query->where($query->getModel()->getTable().'.type', TaxonomyType::BLOG);
    }

    public function articles(): MorphToMany
    {
        return $this->morphedByMany(Article::class, 'categorizable')->using(Categorizable::class);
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
