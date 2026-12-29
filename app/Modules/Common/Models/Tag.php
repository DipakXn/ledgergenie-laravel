<?php

namespace App\Modules\Common\Models;

use App\Models\Concerns\HasAutoSlug;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Modules\Common\TaxonomyType;
use Database\Factories\TagFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
class Tag extends Model
{
    /** @use HasFactory<TagFactory> */
    use HasAutoSlug, HasFactory;

    protected $fillable = [
        'type',
        'name',
        'slug',
        'slug_is_locked',
    ];

    protected $attributes = [
        'type' => TaxonomyType::BLOG,
    ];

    protected $casts = [
        'slug_is_locked' => 'boolean',
    ];

    protected static function newFactory(): TagFactory
    {
        return TagFactory::new();
    }

    protected static function booted(): void
    {
        static::saving(function (Tag $tag): void {
            $tag->type = filled($tag->type) ? $tag->type : TaxonomyType::BLOG;
        });
    }

    protected function slugSourceAttribute(): string
    {
        return 'name';
    }

    protected function slugEmptyFallback(): string
    {
        return 'tag';
    }

    /**
     * @return array<string, scalar|null>
     */
    protected function slugUniqueScope(): array
    {
        return ['type' => filled($this->type) ? $this->type : TaxonomyType::BLOG];
    }

    public function scopeForBlog(Builder $query): Builder
    {
        return $query->where($query->getModel()->getTable().'.type', TaxonomyType::BLOG);
    }

    public function scopeForCaseStudy(Builder $query): Builder
    {
        return $query->where($query->getModel()->getTable().'.type', TaxonomyType::CASE_STUDY);
    }

    public function articles(): MorphToMany
    {
        return $this->morphedByMany(Article::class, 'taggable')->using(Taggable::class);
    }

    public function caseStudies(): MorphToMany
    {
        return $this->morphedByMany(CaseStudy::class, 'taggable')->using(Taggable::class);
    }

}
