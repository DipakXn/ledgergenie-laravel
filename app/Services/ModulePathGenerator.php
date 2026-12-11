<?php

namespace App\Services;

use App\Models\BookDemoRequest;
use App\Models\ContactLead;
use App\Models\Page;
use App\Models\SignInRequest;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Modules\Media\Models\MediaAsset;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class ModulePathGenerator implements PathGenerator
{
    /**
     * Get the path for the given media, relative to the root storage path.
     */
    public function getPath(Media $media): string
    {
        return $this->getBasePath($media).'/';
    }

    /**
     * Get the path for conversions of the given media.
     */
    public function getPathForConversions(Media $media): string
    {
        return $this->getBasePath($media).'/conversions/';
    }

    /**
     * Get the path for responsive images of the given media.
     */
    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getBasePath($media).'/responsive-images/';
    }

    /**
     * Get the base directory path for media organized cleanly by module and media purpose.
     */
    protected function getBasePath(Media $media): string
    {
        $prefix = config('media-library.prefix', '');
        $folder = $this->determineFolder($media);

        $path = match (true) {
            is_a($media->model_type, MediaAsset::class, true),
            is_a($media->model_type, Article::class, true),
            is_a($media->model_type, Page::class, true) => $folder,
            default => $folder.'/'.$media->getKey(),
        };

        if (! empty($prefix)) {
            $path = rtrim($prefix, '/').'/'.$path;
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
        if (is_a($modelType, WebsiteSetting::class, true)) {
            return match ($collection) {
                'logo' => 'logos/website',
                'favicon' => 'logos/branding',
                'apple_touch_icon' => 'logos/branding',
                'og_image' => 'seo/og-images',
                'twitter_image' => 'seo/social-share',
                default => 'logos/branding',
            };
        }

        // 2. Page Model
        if (is_a($modelType, Page::class, true)) {
            $page = $media->model;
            $slug = 'general';
            if ($page && ! empty($page->slug)) {
                $slug = $page->slug === '/' ? 'home' : trim($page->slug, '/');
            }

            return match ($collection) {
                'og_image' => "pages/{$slug}/seo",
                'featured_image' => "pages/{$slug}",
                default => "pages/{$slug}",
            };
        }

        // 3. User Model
        if (is_a($modelType, User::class, true)) {
            return match ($collection) {
                'avatar', 'avatars' => 'users/avatars',
                'profile' => 'users/profiles',
                default => 'users/profiles',
            };
        }

        // 4. ContactLead Model
        if (is_a($modelType, ContactLead::class, true)) {
            return 'contact/attachments';
        }

        // 5. SignInRequest Model
        if (is_a($modelType, SignInRequest::class, true)) {
            return 'sign-in';
        }

        // 6. BookDemoRequest Model
        if (is_a($modelType, BookDemoRequest::class, true)) {
            return 'book-demo';
        }

        // 7. Blog posts
        if (is_a($modelType, Article::class, true)) {
            $article = $media->model;
            $slug = ($article && ! empty($article->slug)) ? trim($article->slug, '/') : 'general';

            return match ($collection) {
                'og_image' => "blogs/{$slug}/seo",
                'featured_image' => "blogs/{$slug}",
                default => "blogs/{$slug}",
            };
        }

        if (is_a($modelType, MediaAsset::class, true)) {
            $asset = $media->model;
            $slug = 'library';

            if ($asset instanceof MediaAsset && $asset->folder) {
                $slug = trim($asset->folder->slug, '/') ?: 'library';
            }

            return 'media-library/'.$slug;
        }

        // 8. Case studies
        if (is_a($modelType, CaseStudy::class, true)) {
            $caseStudy = $media->model;
            $slug = ($caseStudy && ! empty($caseStudy->slug)) ? trim($caseStudy->slug, '/') : 'general';

            return match ($collection) {
                'og_image' => "case-studies/{$slug}/seo",
                'featured_image' => "case-studies/{$slug}",
                default => "case-studies/{$slug}",
            };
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
