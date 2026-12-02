<?php

namespace App\Modules\Common;

use App\Modules\Blog\Models\Article;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

final class TaxonomyLink
{
    public static function assertBlogExclusive(?Model $taxonomy, ?string $relatedType, string $field): void
    {
        if (! $taxonomy) {
            return;
        }

        $isBlogTaxonomy = ($taxonomy->getAttribute('type') === TaxonomyType::BLOG);
        $isArticle = $relatedType === Article::class;

        if ($isBlogTaxonomy === $isArticle) {
            return;
        }

        throw ValidationException::withMessages([
            $field => 'Blog categories and tags can only be used on blog posts.',
        ]);
    }
}
