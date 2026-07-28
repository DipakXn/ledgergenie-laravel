<?php

namespace App\Http\Controllers;

use App\Models\Page;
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

        // Query the page checking published scopes
        $page = Page::published()
            ->where('slug', $slug)
            ->firstOrFail();

        // Determine hybrid layout template
        $viewMap = [
            '/' => 'pages.home',
            'privacy-policy' => 'pages.privacy',
            'terms-and-conditions' => 'pages.terms-and-conditions',
        ];

        $viewName = $viewMap[$slug] ?? ('pages.' . str_replace('/', '.', $slug));

        if (view()->exists($viewName)) {
            return view($viewName, compact('page'));
        }

        abort(404);
    }
}
