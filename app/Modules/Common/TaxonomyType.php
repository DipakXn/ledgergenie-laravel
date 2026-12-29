<?php

namespace App\Modules\Common;

/**
 * Categories and tags are partitioned by content type.
 * Blog posts use TaxonomyType::BLOG. Knowledge base articles use
 * TaxonomyType::KNOWLEDGE_BASE. Other modules, such as case studies or ebooks,
 * add their own type and keep separate category and tag records.
 */
final class TaxonomyType
{
    public const BLOG = 'blog';

    public const KNOWLEDGE_BASE = 'knowledge_base';

    public const CASE_STUDY = 'case_study';
}
