<?php

namespace App\Modules\Common\Models;

use App\Models\Concerns\HasAutoSlug;
use App\Modules\Blog\Models\Article;
use App\Modules\Common\TaxonomyType;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Modules\KnowledgeBase\Models\KbArticle;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasAutoSlug, HasFactory;

    protected $fillable = [
        'type',
        'name',
        'slug',
        'slug_is_locked',
        'description',
    ];

    protected $attributes = [
        'type' => TaxonomyType::BLOG,
    ];

    protected $casts = [
        'slug_is_locked' => 'boolean',
    ];

    protected static function newFactory(): CategoryFactory
    {
        return CategoryFactory::new();
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category): void {
            $category->type = filled($category->type) ? $category->type : TaxonomyType::BLOG;
        });
    }

    protected function slugSourceAttribute(): string
    {
        return 'name';
    }

    protected function slugEmptyFallback(): string
    {
        return 'category';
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

    public function scopeForKnowledgeBase(Builder $query): Builder
    {
        return $query->where($query->getModel()->getTable().'.type', TaxonomyType::KNOWLEDGE_BASE);
    }

    public function scopeForCaseStudy(Builder $query): Builder
    {
        return $query->where($query->getModel()->getTable().'.type', TaxonomyType::CASE_STUDY);
    }

    public function articles(): MorphToMany
    {
        return $this->morphedByMany(Article::class, 'categorizable')->using(Categorizable::class);
    }

    public function kbArticles(): MorphToMany
    {
        return $this->morphedByMany(KbArticle::class, 'categorizable')->using(Categorizable::class);
    }

    public function caseStudies(): MorphToMany
    {
        return $this->morphedByMany(CaseStudy::class, 'categorizable')->using(Categorizable::class);
    }

}
