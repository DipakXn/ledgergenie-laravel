<?php

namespace App\Models;

use App\Models\Concerns\HasAutoSlug;
use App\Modules\Common\Contracts\PublishableInterface;
use App\Support\Slug\SlugGenerator;
use App\Services\Seo\Contracts\SeoableInterface;
use App\Services\Seo\Traits\HasSeo;
use App\Traits\HasStandardMediaConversions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Page extends Model implements HasMedia, PublishableInterface, SeoableInterface
{
    use HasAutoSlug, HasFactory, HasSeo {
        HasAutoSlug::generateUnlockedSlug as traitGenerateUnlockedSlug;
    }
    use HasStandardMediaConversions, InteractsWithMedia {
        HasStandardMediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    protected $fillable = [
        'title',
        'slug',
        'slug_is_locked',
        'template',
        'content',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
        'canonical_url',
        'og_image',
        'robots_meta',
        'schema_markup',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'slug_is_locked' => 'boolean',
    ];

    /**
     * Register Spatie Media collections for Page.
     */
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

    /**
     * Get Open Graph Image URL with conversion support and fallback to og_image column.
     */
    public function getOgImageUrl(string $conversion = ''): ?string
    {
        if ($this->hasMedia('og_image')) {
            return $this->getFirstMediaUrl('og_image', $conversion);
        }

        if ($this->og_image) {
            $disk = Storage::disk(config('media-library.disk_name', 'media'));

            return $disk->url($this->og_image);
        }

        return null;
    }

    /**
     * Get Featured Image URL with conversion support.
     */
    /**
     * Canonical public URL for the featured image (original file, not a conversion).
     */
    public function getFeaturedImageUrl(string $conversion = ''): ?string
    {
        if ($this->hasMedia('featured_image')) {
            return $this->getFirstMediaUrl('featured_image', $conversion);
        }

        return null;
    }

    /**
     * Booted method to handle model events.
     */
    protected static function booted(): void
    {
        static::saved(fn () => app(\App\Services\Sitemap\SitemapService::class)->flushCache());
        static::deleted(fn () => app(\App\Services\Sitemap\SitemapService::class)->flushCache());

        static::saving(function (Page $page) {
            if ($page->status === 'published' && empty($page->published_at)) {
                $page->published_at = now();
            }
        });
    }

    protected function slugEmptyFallback(): string
    {
        return 'page';
    }

    /**
     * @return list<string>
     */
    public function slugImmutableStatuses(): array
    {
        return ['published', 'scheduled'];
    }

    /**
     * @param  array<string, scalar|null>  $scope
     */
    protected function generateUnlockedSlug(SlugGenerator $generator, string $source, ?int $ignoreId, array $scope): string
    {
        if (trim($source) === '' || Str::slug($source) === 'home') {
            return '/';
        }

        return $this->traitGenerateUnlockedSlug($generator, $source, $ignoreId, $scope);
    }

    /**
     * @param  array<string, scalar|null>  $scope
     */
    protected function resolveLockedSlug(SlugGenerator $generator, string $source, ?int $ignoreId, array $scope): string
    {
        $slugInput = trim((string) ($this->slug ?? ''));

        if ($slugInput === '/' || $slugInput === 'home') {
            return '/';
        }

        if ($slugInput === '') {
            return $this->generateUnlockedSlug($generator, $source, $ignoreId, $scope);
        }

        $slug = $generator->normalizeManual($slugInput);
        $generator->assertAvailable($this, $slug, $ignoreId, $scope);

        return $slug;
    }

    protected function assertPageSlugNotReserved(string $slug): void
    {
        if (in_array($slug, config('slugs.reserved', []), true)) {
            throw ValidationException::withMessages([
                'slug' => 'The slug is reserved for the blog.',
                'data.slug' => 'The slug is reserved for the blog.',
            ]);
        }
    }

    /**
     * Scope to filter published pages.
     * Matches status === 'published' OR status === 'scheduled' and published_at <= now()
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('status', 'published')
                ->orWhere(function (Builder $sub) {
                    $sub->where('status', 'scheduled')
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', now());
                });
        });
    }

    /**
     * Check if a page is currently published/active.
     */
    public function isPublished(): bool
    {
        if ($this->status === 'published') {
            return true;
        }

        if ($this->status === 'scheduled' && $this->published_at && $this->published_at->isPast()) {
            return true;
        }

        return false;
    }
}
