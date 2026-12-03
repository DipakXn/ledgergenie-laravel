<?php

namespace App\Models;

use App\Modules\Common\Contracts\PublishableInterface;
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
    use HasFactory, HasSeo;
    use HasStandardMediaConversions, InteractsWithMedia {
        HasStandardMediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    protected $fillable = [
        'title',
        'slug',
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
            // Clean slug input
            $slugInput = trim($page->slug ?? '');

            if (empty($slugInput)) {
                if (Str::slug($page->title ?? '') === 'home' || empty($page->title)) {
                    $page->slug = '/';
                } else {
                    $page->slug = static::generateUniqueSlug($page->title);
                }
            } elseif ($slugInput === '/' || $slugInput === 'home') {
                $page->slug = '/';
            } else {
                $page->slug = Str::slug($slugInput);
            }

            if (in_array($page->slug, ['blog', 'blogs'], true)) {
                throw ValidationException::withMessages([
                    'slug' => 'The slug is reserved for the blog.',
                    'data.slug' => 'The slug is reserved for the blog.',
                ]);
            }

            // Set published_at if status changes to published and it is not already set
            if ($page->status === 'published' && empty($page->published_at)) {
                $page->published_at = now();
            }
        });
    }

    /**
     * Generate a unique slug for a page.
     */
    protected static function generateUniqueSlug(string $title): string
    {
        $slug = Str::slug($title);
        if (empty($slug)) {
            $slug = 'page';
        }

        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        return $slug;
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
