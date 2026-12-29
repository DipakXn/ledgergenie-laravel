<?php

namespace App\Modules\KnowledgeBase\Models;

use App\Modules\Common\Contracts\CategorizableInterface;
use App\Modules\Common\Contracts\PublishableInterface;
use App\Modules\Common\Models\Categorizable;
use App\Modules\Common\Models\Category;
use App\Modules\Common\TaxonomyType;
use Database\Factories\KbArticleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class KbArticle extends Model implements CategorizableInterface, PublishableInterface
{
    /** @use HasFactory<KbArticleFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'status',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected static function newFactory(): KbArticleFactory
    {
        return KbArticleFactory::new();
    }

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

    public function isPublished(): bool
    {
        return $this->status === 'published' ||
            ($this->status === 'scheduled' && $this->published_at && $this->published_at->isPast());
    }

    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'categorizable')
            ->using(Categorizable::class)
            ->where('categories.type', TaxonomyType::KNOWLEDGE_BASE);
    }
}