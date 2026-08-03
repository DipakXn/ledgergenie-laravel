<?php

namespace App\Services\Seo\Contracts;

interface SeoableInterface
{
    /**
     * Get custom page-level Meta Title override.
     */
    public function getSeoTitle(): ?string;

    /**
     * Get custom page-level Meta Description override.
     */
    public function getSeoDescription(): ?string;

    /**
     * Get custom page-level Canonical URL override.
     */
    public function getSeoCanonicalUrl(): ?string;

    /**
     * Get custom page-level Robots Meta override.
     */
    public function getSeoRobots(): ?string;

    /**
     * Get custom page-level Open Graph Image URL.
     */
    public function getSeoOgImageUrl(): ?string;

    /**
     * Get custom page-level Open Graph Image Alt description.
     */
    public function getSeoOgImageAlt(): ?string;

    /**
     * Get custom page-level JSON-LD Schema markup.
     */
    public function getSeoSchemaMarkup(): ?string;

    /**
     * Get article published time ISO string (if applicable).
     */
    public function getSeoPublishedTime(): ?string;

    /**
     * Get article modified time ISO string (if applicable).
     */
    public function getSeoModifiedTime(): ?string;
}
