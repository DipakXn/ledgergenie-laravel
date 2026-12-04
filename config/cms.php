<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CMS view and CSS scaffolding
    |--------------------------------------------------------------------------
    |
    | Pages is the only module wired to the scaffolder. The directories below
    | are the files an administrator gets when creating a new page. Tests can
    | point them at a temporary folder. The six marketing templates stay on
    | resources/css/app.css and are not given generated CSS files.
    |
    */

    'scaffold' => [
        'pages' => [
            'views' => resource_path('views/pages'),
            'css' => resource_path('css/pages'),
        ],

        /*
         | null uses production and staging when the Vite dev server is not
         | running. Tests set this to true or false directly.
         */
        'require_built_assets' => null,

        'manifest' => public_path('build/manifest.json'),
    ],

];
