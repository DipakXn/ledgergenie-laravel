<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\PageTemplates;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Resolve and render public dynamic pages.
     */
    public function show(?string $slug = null): View
    {
        // Detect slug from current request path if not supplied by route parameter
        if ($slug === null) {
            $slug = request()->path();
        }

        // Clean the slug: empty slug or '/' defaults to '/' homepage
        $slug = $slug ? trim($slug, '/') : '/';
        if ($slug === '') {
            $slug = '/';
        }

        $page = Page::published()
            ->with('media')
            ->where('slug', $slug)
            ->firstOrFail();

        return PageTemplates::render($page);
    }
}
