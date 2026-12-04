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
    | Named route slugs (admin warnings)
    |--------------------------------------------------------------------------
    */
    'named_route_slugs' => array_values(array_unique($namedRouteSlugs)),

];