<?php

return [

    'listing' => [
        'label' => 'Case study listing',
        'view' => 'case-studies.index',
        'kind' => 'listing',
        'description' => 'Public index of published case studies, with cards and pagination.',
    ],

    'post' => [
        'label' => 'Case study',
        'view' => 'case-studies.show',
        'kind' => 'post',
        'description' => 'Shared case study layout: hero, featured image, content, tags, share links, and related studies.',
    ],

];