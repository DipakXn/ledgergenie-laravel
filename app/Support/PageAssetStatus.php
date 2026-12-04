<?php

namespace App\Support;

use App\Models\Page;
use App\Services\Cms\Scaffold\PageAssetScaffolder;

final class PageAssetStatus
{
    public function __construct(
        public readonly bool $bladeAvailable,
        public readonly bool $cssAvailable,
    ) {}

    public static function for(?Page $page): self
    {
        if ($page === null || ! filled($page->template)) {
            return new self(false, false);
        }

        return new self(
            PageTemplates::resolveView($page) !== null,
            app(PageAssetScaffolder::class)->cssExists((string) $page->template),
        );
    }

    public function label(bool $available): string
    {
        return $available ? 'Available' : 'Missing';
    }
}
