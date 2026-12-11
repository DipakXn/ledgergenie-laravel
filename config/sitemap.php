<?php

return [

    'changefreq_options' => [
        'always',
        'hourly',
        'daily',
        'weekly',
        'monthly',
        'yearly',
        'never',
    ],

    'defaults' => [
        'enabled' => true,
        'robots_directive' => true,
        'include_lastmod' => true,
        'include_changefreq' => true,
        'include_priority' => true,
        'cache_ttl' => 3600,
    ],

    /*
    |--------------------------------------------------------------------------
    | Content type registry (extensible)
    |--------------------------------------------------------------------------
    */
    'content_types' => [
        'page' => [
            'label' => 'Pages',
            'filename' => 'page-sitemap.xml',
            'default_changefreq' => 'weekly',
            'default_priority' => '0.8',
            'default_enabled' => true,
        ],
        'post' => [
            'label' => 'Blog posts',
            'filename' => 'post-sitemap.xml',
            'default_changefreq' => 'weekly',
            'default_priority' => '0.6',
            'default_enabled' => true,
        ],
        'case_study' => [
            'label' => 'Case studies',
            'filename' => 'case-study-sitemap.xml',
            'default_changefreq' => 'weekly',
            'default_priority' => '0.6',
            'default_enabled' => true,
        ],
        'custom' => [
            'label' => 'Custom URLs',
            'filename' => 'custom-sitemap.xml',
            'default_changefreq' => 'monthly',
            'default_priority' => '0.5',
            'default_enabled' => true,
        ],
    ],

];