<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Blog Templates
    |--------------------------------------------------------------------------
    |
    | Blog records share Blade templates the same way Pages do. The listing
    | and each post pick a view from this file. Post body HTML still lives
    | on the article; the template is the shared page around that content.
    |
    | To add a post template later:
    |   1. Create resources/views/blogs/{name}.blade.php (@extends layouts.app)
    |   2. Register it here with kind "post", a unique key, label, and view
    |   3. Select it on the blog post in Filament
    |
    */

    'listing' => [
        'label' => 'Blog listing',
        'view' => 'blogs.index',
        'kind' => 'listing',
        'description' => 'Public index of published posts, with cards and pagination.',
    ],

    'post' => [
        'label' => 'Blog post',
        'view' => 'blogs.show',
        'kind' => 'post',
        'description' => 'Shared article layout: hero, featured image, content, tags, share links, and related posts.',
    ],

];
