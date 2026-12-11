<?php

return [
    'items' => [
        [
            'label' => 'Blog',
            'route' => 'blogs.index',
            'active' => ['blogs.index', 'blog.show'],
            'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v10a2 2 0 01-2 2z',
        ],
        [
            'label' => 'Case Studies',
            'route' => 'case-studies.index',
            'active' => ['case-studies.index', 'case-study.show'],
            'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        ],
    ],
];
