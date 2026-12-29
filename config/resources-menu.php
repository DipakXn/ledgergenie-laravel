<?php

return [
    'items' => [
        [
            'title' => 'Blog',
            'description' => 'Insights, updates, and guides for accounting teams.',
            'route' => 'blogs.index',
            'active' => ['blogs.index', 'blog.show'],
            'icon' => 'document',
            'tone' => 'blue',
        ],
        [
            'title' => 'Case Studies',
            'description' => 'Real results from firms automating bookkeeping with LedgerGenie.',
            'route' => 'case-studies.index',
            'active' => ['case-studies.index', 'case-study.show'],
            'icon' => 'shield',
            'tone' => 'green',
        ],
    ],
];