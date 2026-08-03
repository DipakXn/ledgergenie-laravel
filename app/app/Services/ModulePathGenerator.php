<?php

namespace App\Services;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class ModulePathGenerator implements PathGenerator
{
    /**
     * Get the path for the given media, relative to the root storage path.
     */
    public function getPath(Media $media): string
    {
        return $this->getBasePath($media) . '/';
    }

    /**
     * Get the path for conversions of the given media.
     */
    public function getPathForConversions(Media $media): string
    {
        return $this->getBasePath($media) . '/conversions/';
    }

    /**
     * Get the path for responsive images of the given media.
     */
    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getBasePath($media) . '/responsive-images/';
    }

    /**
     * Get the base directory path for media organized cleanly by module and media purpose.
     */
    protected function getBasePath(Media $media): string
    {
        $prefix = config('media-library.prefix', '');
        $folder = $this->determineFolder($media);

        $path = $folder . '/' . $media->getKey();

        if (! empty($prefix)) {
            $path = rtrim($prefix, '/') . '/' . $path;
        }

        return $path;
    }

    /**
     * Determine subfolder path based on model type and collection name.
     */
    protected function determineFolder(Media $media): string
    {
        // Allow explicit custom property 'folder' override if specified
        if ($media->hasCustomProperty('folder')) {
            return trim($media->getCustomProperty('folder'), '/');
        }

        $modelType = $media->model_type;
        $collection = $media->collection_name;

        // 1. WebsiteSetting Model
        if (is_a($modelType, \App\Models\WebsiteSetting::class, true)) {
            return match ($collection) {
                'logo'              => 'logos/website',
                'favicon'           => 'logos/branding',
                'apple_touch_icon'  => 'logos/branding',
                'og_image'          => 'seo/og-images',
                'twitter_image'     => 'seo/social-share',
                default             => 'logos/branding',
            };
        }

        // 2. Page Model
        if (is_a($modelType, \App\Models\Page::class, true)) {
            $page = $media->model;
            $slug = 'general';
            if ($page && !empty($page->slug)) {
                $slug = $page->slug === '/' ? 'home' : trim($page->slug, '/');
            }

            return match ($collection) {
                'og_image'       => "pages/{$slug}/seo",
                'featured_image' => "pages/{$slug}",
                default          => "pages/{$slug}",
            };
        }

        // 3. User Model
        if (is_a($modelType, \App\Models\User::class, true)) {
            return match ($collection) {
                'avatar', 'avatars' => 'users/avatars',
                'profile'          => 'users/profiles',
                default            => 'users/profiles',
            };
        }

        // 4. ContactLead Model
        if (is_a($modelType, \App\Models\ContactLead::class, true)) {
            return 'contact/attachments';
        }

        // 5. SignInRequest Model
        if (is_a($modelType, \App\Models\SignInRequest::class, true)) {
            return 'sign-in';
        }

        // 6. BookDemoRequest Model
        if (is_a($modelType, \App\Models\BookDemoRequest::class, true)) {
            return 'book-demo';
        }

        // 7. Future Modules (Blogs, Case Studies, White Papers, etc.)
        if (str_contains($modelType, 'Blog')) {
            return 'blogs';
        }
        if (str_contains($modelType, 'CaseStudy')) {
            return 'case-studies';
        }
        if (str_contains($modelType, 'WhitePaper')) {
            return 'white-papers';
        }
        if (str_contains($modelType, 'LandingPage')) {
            return 'landing-pages';
        }
        if (str_contains($modelType, 'Newsletter')) {
            return 'newsletter';
        }
        if (str_contains($modelType, 'KnowledgeBase')) {
            return 'knowledge-base';
        }
        if (str_contains($modelType, 'CustomerDocument')) {
            return 'media/documents';
        }
        if (str_contains($modelType, 'MediaDownload')) {
            return 'media/downloads';
        }

        // Fallback: Chronological YYYY/MM for unmapped generic uploads
        $date = $media->created_at ? $media->created_at : now();
        return $date->format('Y/m');
    }
}
