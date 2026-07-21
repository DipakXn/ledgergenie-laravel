<?php

namespace App\Models;

use App\Modules\Common\Contracts\PublishableInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Page extends Model implements PublishableInterface
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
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
     * Booted method to handle model events.
     */
    protected static function booted(): void
    {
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
