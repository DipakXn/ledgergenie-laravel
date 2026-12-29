<?php

namespace App\Models;

use App\Models\Concerns\HasAutoSlug;
use App\Modules\Media\Services\MediaCatalog;
use App\Modules\Common\Contracts\PublishableInterface;
use App\Services\Cms\Scaffold\PageAssetScaffolder;
use App\Support\PageTemplates;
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
     * Set while the create flow saves the row before its files exist.
     */
    public bool $deferPublishAssetCheck = false;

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
        static::saved(function (Page $page): void {
            app(\App\Services\Sitemap\SitemapService::class)->flushCache();
            app(MediaCatalog::class)->syncAttachedMediaUsages($page);
        });
        static::deleted(fn () => app(\App\Services\Sitemap\SitemapService::class)->flushCache());

        static::saving(function (Page $page) {
            if ($page->status === 'published' && empty($page->published_at)) {
                $page->published_at = now();
            }

            $page->assertPublishableAssets();
        });
    }

    public function publicUrl(): string
    {
        $slug = (string) ($this->slug ?? '');

        if ($slug === '' || $slug === '/') {
            return url('/');
        }

        return url('/'.$slug.'/');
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

        if ($this->slugContainsUnsafePath($slugInput)) {
            throw ValidationException::withMessages([
                'slug' => 'The slug may contain only lowercase letters, numbers, and hyphens.',
                'data.slug' => 'The slug may contain only lowercase letters, numbers, and hyphens.',
            ]);
        }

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
        if ($slug !== '/' && ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) {
            throw ValidationException::withMessages([
                'slug' => 'The slug may contain only lowercase letters, numbers, and hyphens.',
                'data.slug' => 'The slug may contain only lowercase letters, numbers, and hyphens.',
            ]);
        }

        if (in_array($slug, config('slugs.reserved', []), true)) {
            throw ValidationException::withMessages([
                'slug' => 'The slug is reserved for the blog.',
                'data.slug' => 'The slug is reserved for the blog.',
            ]);
        }

        if ($this->exists && (string) $this->getOriginal('slug') === $slug) {
            return;
        }

        if (in_array($slug, PageTemplates::reservedNewSlugs(), true)) {
            throw ValidationException::withMessages([
                'slug' => 'The slug is reserved.',
                'data.slug' => 'The slug is reserved.',
            ]);
        }
    }

    public function assertPublishableAssets(): void
    {
        if ($this->deferPublishAssetCheck) {
            return;
        }

        if (! in_array($this->status, ['published', 'scheduled'], true)) {
            return;
        }

        $template = $this->template;

        if (! filled($template) || PageTemplates::isRegistryKey($template)) {
            if (filled($template) && PageTemplates::isRegistryKey($template) && PageTemplates::resolveView($this) === null) {
                $this->failPublish('The Blade template for this page is missing.');
            }

            return;
        }

        if (PageTemplates::resolveView($this) === null) {
            $this->failPublish('Publish this page after its Blade file exists.');
        }

        $assets = app(PageAssetScaffolder::class);

        if (! $assets->cssExists((string) $template)) {
            $this->failPublish('Publish this page after its CSS file exists.');
        }

        if ($assets->builtCssRequired() && ! $assets->cssIsBuilt((string) $template)) {
            $this->failPublish('Run npm run build and deploy the assets before publishing this page.');
        }
    }

    protected function slugContainsUnsafePath(string $slug): bool
    {
        if ($slug === '/') {
            return false;
        }

        return str_contains($slug, '..')
            || str_contains($slug, '\\')
            || str_contains($slug, '/')
            || str_contains($slug, "\0");
    }

    protected function failPublish(string $message): void
    {
        throw ValidationException::withMessages([
            'status' => $message,
            'data.status' => $message,
        ]);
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
