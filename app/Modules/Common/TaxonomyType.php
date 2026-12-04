<?php

namespace App\Modules\Common;

/**
 * Categories and tags are partitioned by content type.
 * Blog posts use TaxonomyType::BLOG. A later module, such as case studies
 * or ebooks, adds its own type and keeps its own category and tag records.
 */
final class TaxonomyType
{
    public const BLOG = 'blog';
}
