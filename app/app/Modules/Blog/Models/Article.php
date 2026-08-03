<?php

namespace App\Modules\Blog\Models;

use App\Modules\Common\Contracts\CategorizableInterface;
use App\Modules\Common\Contracts\PublishableInterface;
use App\Modules\Common\Contracts\TaggableInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Article extends Model implements PublishableInterface, CategorizableInterface, TaggableInterface
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'status',
        'published_at',
        'author_id', // References Author model (future step)
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Scope to filter published blog posts.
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
     * Determine if article is published.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published' || 
            ($this->status === 'scheduled' && $this->published_at && $this->published_at->isPast());
    }

    /**
     * Polymorphic relation to Categories.
     */
    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'categorizable');
    }

    /**
     * Polymorphic relation to Tags.
     */
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
}
