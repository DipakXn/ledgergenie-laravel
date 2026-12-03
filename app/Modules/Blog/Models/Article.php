<?php

namespace App\Modules\Blog\Models;

use App\Models\User;
use App\Modules\Common\Contracts\CategorizableInterface;
use App\Modules\Common\Contracts\PublishableInterface;
use App\Modules\Common\Contracts\TaggableInterface;
use App\Modules\Common\Models\Categorizable;
use App\Modules\Common\Models\Category;
use App\Modules\Common\Models\Tag;
use App\Modules\Common\Models\Taggable;
use App\Modules\Common\TaxonomyType;
use App\Modules\Media\Services\MediaCatalog;
use App\Services\Seo\Contracts\SeoableInterface;
use App\Services\Seo\Traits\HasSeo;
use App\Support\BlogTemplates;
use App\Support\Content\AsContentBlocks;
use App\Support\Content\ContentBlocks;
use App\Traits\HasStandardMediaConversions;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Article extends Model implements CategorizableInterface, HasMedia, PublishableInterface, SeoableInterface, TaggableInterface
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory, HasSeo;

    use HasStandardMediaConversions, InteractsWithMedia {
        HasStandardMediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    protected $fillable = [
        'title',
        'slug',
        'template',
        'excerpt',
        'content',
        'author_id',
        'author_name',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
        'canonical_url',
        'robots_meta',
        'schema_markup',
        'additional_css',
        'additional_js',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'content' => AsContentBlocks::class,
    ];

    protected static function newFactory(): ArticleFactory
    {
        return ArticleFactory::new();
    }

    public function registerMediaCollections(): void
    {
        $mediaDisk = config('media-library.disk_name', 'media');

        $this->addMediaCollection('og_image')
            ->singleFile()
            ->useDisk($mediaDisk);

        $this->addMediaCollection('featured_image')
            ->singleFile()
            ->useDisk($mediaDisk);
    }

    protected static function booted(): void
    {
        static::saved(fn () => app(\App\Services\Sitemap\SitemapService::class)->flushCache());
        static::deleted(fn () => app(\App\Services\Sitemap\SitemapService::class)->flushCache());

        static::saving(function (Article $article): void {
            $css = ContentBlocks::pageStyle($article->additional_css);
            $js = ContentBlocks::pageScript($article->additional_js);
            $article->additional_css = $css === '' ? null : $css;
            $article->additional_js = $js === '' ? null : $js;

            $article->template = BlogTemplates::postKey($article->template);
            $article->slug = static::normalizeSlug($article->slug, $article->title, $article->id);

            if ($article->status === 'published' && empty($article->published_at)) {
                $article->published_at = now();
            }
        });

        static::saved(function (Article $article): void {
            if (! $article->wasRecentlyCreated && ! $article->wasChanged('content')) {
                return;
            }

            ContentBlocks::deleteAbandonedFiles(
                $article->getRawOriginal('content'),
                $article->content,
                $article->id,
            );
            app(MediaCatalog::class)->syncArticleContent($article);
        });

        static::deleted(function (Article $article): void {
            ContentBlocks::deleteAbandonedFiles(
                $article->getRawOriginal('content') ?: $article->content,
                [],
                $article->id,
            );
            app(MediaCatalog::class)->forgetArticleContent($article);
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'categorizable')
            ->using(Categorizable::class)
            ->where('categories.type', TaxonomyType::BLOG);
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable')
            ->using(Taggable::class)
            ->where('tags.type', TaxonomyType::BLOG);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where(function (Builder $query): void {
            $query->where('status', 'published')
                ->orWhere(function (Builder $scheduled): void {
                    $scheduled->where('status', 'scheduled')
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', now());
                });
        });
    }

    public function scopeForListing(Builder $query): Builder
    {
        return $query->select([
            'id',
            'title',
            'slug',
            'excerpt',
            'content',
            'author_id',
            'author_name',
            'status',
            'published_at',
            'created_at',
        ]);
    }

    public function isPublished(): bool
    {
        if ($this->status === 'published') {
            return true;
        }

        return $this->status === 'scheduled'
            && $this->published_at
            && $this->published_at->isPast();
    }

    public function byline(): string
    {
        $name = trim((string) ($this->author_name ?? ''));

        if ($name !== '') {
            return $name;
        }

        $userName = trim((string) ($this->author?->name ?? ''));

        return $userName !== '' ? $userName : 'LedgerGenie';
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/u', $this->byline(), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $letters = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $letters !== '' ? $letters : 'LG';
    }

    public function readingTimeMinutes(): int
    {
        $words = str_word_count(ContentBlocks::plainText($this->content));

        return max(1, (int) ceil($words / 200));
    }

    public function readingTimeLabel(): string
    {
        $minutes = $this->readingTimeMinutes();

        return $minutes === 1 ? '1 minute' : "{$minutes} minutes";
    }

    public function readingTimeShortLabel(): string
    {
        $minutes = $this->readingTimeMinutes();

        return $minutes === 1 ? '1 min read' : "{$minutes} min read";
    }

    public function publicUrl(): string
    {
        return route('blog.show', ['slug' => $this->slug]);
    }

    public function previewUrl(): string
    {
        return URL::temporarySignedRoute(
            'blog.preview',
            now()->addHours(2),
            ['slug' => $this->slug]
        );
    }

    /**
     * Canonical public URL for the featured image (original file, not a conversion).
     * Pass a conversion name only for admin thumbnails or listing performance.
     */
    public function getFeaturedImageUrl(string $conversion = ''): ?string
    {
        if ($this->hasMedia('featured_image')) {
            return $this->getFirstMediaUrl('featured_image', $conversion);
        }

        return null;
    }

    public function getSeoDescription(): ?string
    {
        if (! empty($this->meta_description)) {
            return $this->meta_description;
        }

        $excerpt = trim((string) ($this->excerpt ?? ''));

        return $excerpt !== '' ? $excerpt : null;
    }

    public function getSeoOgImageUrl(): ?string
    {
        if ($this->hasMedia('og_image')) {
            return $this->getFirstMediaUrl('og_image');
        }

        if ($this->hasMedia('featured_image')) {
            return $this->getFirstMediaUrl('featured_image');
        }

        return null;
    }

    public function getSeoSchemaMarkup(): ?string
    {
        if (filled(trim((string) $this->schema_markup))) {
            return $this->schema_markup;
        }

        return $this->blogPostingSchema();
    }

    /**
     * @return Collection<int, static>
     */
    public function relatedPosts(int $limit = 3): Collection
    {
        $base = static::query()
            ->published()
            ->whereKeyNot($this->getKey())
            ->forListing()
            ->with(['author', 'categories', 'media'])
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $categoryIds = $this->categories->pluck('id');

        if ($categoryIds->isNotEmpty()) {
            $related = (clone $base)
                ->whereHas('categories', fn (Builder $query) => $query->whereIn('categories.id', $categoryIds))
                ->limit($limit)
                ->get();

            if ($related->isNotEmpty()) {
                return $related;
            }
        }

        return $base->limit($limit)->get();
    }

    protected function blogPostingSchema(): string
    {
        $canonical = $this->getSeoCanonicalUrl() ?: $this->publicUrl();
        $image = $this->absoluteUrl($this->getSeoOgImageUrl());
        $description = $this->getSeoDescription();

        $data = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $this->title,
            'description' => $description,
            'image' => $image,
            'author' => [
                '@type' => 'Person',
                'name' => $this->byline(),
            ],
            'publisher' => [
                '@type' => 'Organization',
                '@id' => rtrim((string) config('app.url'), '/').'/#organization',
            ],
            'datePublished' => $this->getSeoPublishedTime(),
            'dateModified' => $this->getSeoModifiedTime(),
            'mainEntityOfPage' => $canonical,
        ], fn (mixed $value): bool => $value !== null && $value !== '');

        $json = json_encode(
            $data,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR
        );

        return '<script type="application/ld+json">'.$json.'</script>';
    }

    protected function absoluteUrl(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $url) === 1) {
            return $url;
        }

        return url($url);
    }

    protected static function normalizeSlug(mixed $slug, mixed $title, mixed $ignoreId): string
    {
        $ignore = is_numeric($ignoreId) ? (int) $ignoreId : null;
        $provided = Str::slug(trim((string) $slug));

        if ($provided !== '') {
            static::assertSlugAvailable($provided, $ignore);

            return $provided;
        }

        $generated = Str::slug(trim((string) $title));

        return static::withNumericSuffix($generated !== '' ? $generated : 'post', $ignore);
    }

    protected static function assertSlugAvailable(string $slug, ?int $ignoreId): void
    {
        $taken = static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
            ->exists();

        if ($taken) {
            throw ValidationException::withMessages([
                'slug' => 'The slug has already been taken.',
                'data.slug' => 'The slug has already been taken.',
            ]);
        }
    }

    protected static function withNumericSuffix(string $slug, ?int $ignoreId): string
    {
        $original = $slug;
        $counter = 1;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$original}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
