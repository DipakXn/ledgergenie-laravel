<?php

namespace App\Services\Seo\Traits;

trait HasSeo
{
    /**
     * Get custom page-level Meta Title override.
     */
    public function getSeoTitle(): ?string
    {
        return !empty($this->meta_title) ? $this->meta_title : ($this->title ?? null);
    }

    /**
     * Get custom page-level Meta Description override.
     */
    public function getSeoDescription(): ?string
    {
        return !empty($this->meta_description) ? $this->meta_description : null;
    }

    /**
     * Get custom page-level Canonical URL override.
     */
    public function getSeoCanonicalUrl(): ?string
    {
        return !empty($this->canonical_url) ? $this->canonical_url : null;
    }

    /**
     * Get custom page-level Robots Meta override.
     */
    public function getSeoRobots(): ?string
    {
        return !empty($this->robots_meta) ? $this->robots_meta : null;
    }

    /**
     * Get custom page-level Open Graph Image URL.
     */
    public function getSeoOgImageUrl(): ?string
    {
        if (method_exists($this, 'hasMedia') && $this->hasMedia('og_image')) {
            return $this->getFirstMediaUrl('og_image');
        }

        if (!empty($this->og_image)) {
            $disk = \Illuminate\Support\Facades\Storage::disk(config('media-library.disk_name', 'media'));
            return $disk->url($this->og_image);
        }

        return null;
    }

    /**
     * Get custom page-level Open Graph Image Alt description.
     */
    public function getSeoOgImageAlt(): ?string
    {
        if (!empty($this->og_image_alt)) {
            return $this->og_image_alt;
        }

        $title = trim((string) ($this->title ?? ''));
        if ($title !== '' && ! in_array(strtolower($title), ['home', 'homepage'], true)) {
            return $title;
        }

        return null;
    }

    /**
     * Get custom page-level JSON-LD Schema markup.
     */
    public function getSeoSchemaMarkup(): ?string
    {
        return !empty($this->schema_markup) ? $this->schema_markup : null;
    }

    /**
     * Get article published time ISO string (if applicable).
     */
    public function getSeoPublishedTime(): ?string
    {
        $publishedAt = $this->published_at ?? $this->created_at ?? null;

        if ($publishedAt) {
            return is_string($publishedAt)
                ? date('c', strtotime($publishedAt))
                : $publishedAt->toIso8601String();
        }

        return null;
    }

    /**
     * Get article modified time ISO string (if applicable).
     */
    public function getSeoModifiedTime(): ?string
    {
        if (isset($this->updated_at) && $this->updated_at) {
            return is_string($this->updated_at)
                ? date('c', strtotime($this->updated_at))
                : $this->updated_at->toIso8601String();
        }

        return null;
    }
}
