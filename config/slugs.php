<?php

$namedRouteSlugs = [];

foreach (config('page-templates', []) as $template) {
    foreach ($template['slugs'] ?? [] as $slug) {
        $normalized = $slug === '/' ? '/' : \Illuminate\Support\Str::slug((string) $slug);
        if ($normalized !== '') {
            $namedRouteSlugs[] = $normalized;
        }
    }
}

return [

    /*
    |--------------------------------------------------------------------------
    | Reserved slugs (hard block on pages)
    |--------------------------------------------------------------------------
    */
    'reserved' => [
        'blog',
        'blogs',
    ],

    /*
    |--------------------------------------------------------------------------
    | System path prefixes a new page slug must not use
    |--------------------------------------------------------------------------
    |
    | Registry template keys, view names, and their public slugs are reserved
    | as well. An existing page may keep its current slug.
    |
    */
    'system' => [
        'sign-in',
        'book-demo',
        'sitemap',
        'robots',
        'llms',
        'up',
        'lg-admin',
        'livewire',
        'storage',
        'api',
        'admin',
    ],

    /*
    |--------------------------------------------------------------------------
    | Named route slugs (admin warnings)
    |--------------------------------------------------------------------------
    */
    'named_route_slugs' => array_values(array_unique($namedRouteSlugs)),

];