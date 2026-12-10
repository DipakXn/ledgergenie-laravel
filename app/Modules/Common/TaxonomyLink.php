<?php

namespace App\Modules\Common;

use App\Modules\Blog\Models\Article;
use App\Modules\KnowledgeBase\Models\KbArticle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

final class TaxonomyLink
{
    /**
     * @var array<string, class-string>
     */
    private const CATEGORY_OWNERS = [
        TaxonomyType::BLOG => Article::class,
        TaxonomyType::KNOWLEDGE_BASE => KbArticle::class,
    ];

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

    public static function assertCompatibleCategory(?Model $category, ?string $categorizableType, string $field): void
    {
        if (! $category) {
            return;
        }

        $type = $category->getAttribute('type');
        $expectedModel = self::CATEGORY_OWNERS[$type] ?? null;
        $registeredOwners = array_values(self::CATEGORY_OWNERS);
        $isRegisteredOwner = in_array($categorizableType, $registeredOwners, true);

        if ($expectedModel !== null) {
            if ($categorizableType !== $expectedModel) {
                throw ValidationException::withMessages([
                    $field => self::categoryMismatchMessage($type),
                ]);
            }

            return;
        }

        if ($isRegisteredOwner) {
            throw ValidationException::withMessages([
                $field => self::categoryMismatchMessage($type),
            ]);
        }
    }

    private static function categoryMismatchMessage(mixed $type): string
    {
        if ($type === TaxonomyType::BLOG) {
            return 'Blog categories and tags can only be used on blog posts.';
        }

        if ($type === TaxonomyType::KNOWLEDGE_BASE) {
            return 'Knowledge base categories can only be used on knowledge base articles.';
        }

        return 'Categories can only be used on matching content types.';
    }
}