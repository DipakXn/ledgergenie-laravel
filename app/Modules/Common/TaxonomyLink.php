<?php

namespace App\Modules\Common;

use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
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
        TaxonomyType::CASE_STUDY => CaseStudy::class,
    ];

    /**
     * @var array<string, class-string>
     */
    private const TAG_OWNERS = [
        TaxonomyType::BLOG => Article::class,
        TaxonomyType::CASE_STUDY => CaseStudy::class,
    ];

    public static function assertBlogExclusive(?Model $taxonomy, ?string $relatedType, string $field): void
    {
        self::assertCompatibleTag($taxonomy, $relatedType, $field);
    }

    public static function assertCompatibleTag(?Model $tag, ?string $taggableType, string $field): void
    {
        if (! $tag) {
            return;
        }

        $type = $tag->getAttribute('type');
        $expectedModel = self::TAG_OWNERS[$type] ?? null;
        $registeredOwners = array_values(self::TAG_OWNERS);
        $isRegisteredOwner = in_array($taggableType, $registeredOwners, true);

        if ($expectedModel !== null) {
            if ($taggableType !== $expectedModel) {
                throw ValidationException::withMessages([
                    $field => self::tagMismatchMessage($type),
                ]);
            }

            return;
        }

        if ($isRegisteredOwner) {
            throw ValidationException::withMessages([
                $field => self::tagMismatchMessage($type),
            ]);
        }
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

        if ($type === TaxonomyType::CASE_STUDY) {
            return 'Case study categories can only be used on case studies.';
        }

        return 'Categories can only be used on matching content types.';
    }

    private static function tagMismatchMessage(mixed $type): string
    {
        if ($type === TaxonomyType::BLOG) {
            return 'Blog categories and tags can only be used on blog posts.';
        }

        if ($type === TaxonomyType::CASE_STUDY) {
            return 'Case study tags can only be used on case studies.';
        }

        return 'Tags can only be used on matching content types.';
    }
}