<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Page Templates
    |--------------------------------------------------------------------------
    |
    | Hand-built marketing templates. These six pages keep the Blade files
    | listed here and use resources/css/app.css. Creating a page in the CMS
    | does not add a key to this file. The new page's template key is its
    | slug, and the scaffolder writes resources/views/pages/{key}.blade.php
    | and resources/css/pages/{key}.css once.
    |
    | To add another shared marketing template by hand:
    |   1. Create resources/views/pages/{name}.blade.php (@extends layouts.app)
    |   2. Register it here with a unique key, label, and view name
    |   3. The public page still needs a Page row whose template is that key
    |
    */

    'home' => [
        'label' => 'Home',
        'view' => 'pages.home',
        'slugs' => ['/', 'home'],
        'description' => 'Marketing homepage with hero, product sections, and lead form.',
    ],

    'pricing' => [
        'label' => 'Pricing',
        'view' => 'pages.pricing',
        'slugs' => ['pricing'],
        'description' => 'CPA and business pricing plans.',
    ],

    'why-us' => [
        'label' => 'Why Us',
        'view' => 'pages.why-us',
        'slugs' => ['why-us'],
        'description' => 'Why Ledger Genie trust and confidence page.',
    ],

    'contact' => [
        'label' => 'Contact Us',
        'view' => 'pages.contact',
        'slugs' => ['contact-us'],
        'description' => 'Contact form and support details.',
    ],

    'privacy' => [
        'label' => 'Privacy Policy',
        'view' => 'pages.privacy',
        'slugs' => ['privacy-policy'],
        'description' => 'Legal privacy policy layout.',
    ],

    'terms' => [
        'label' => 'Terms & Conditions',
        'view' => 'pages.terms-and-conditions',
        'slugs' => ['terms-and-conditions'],
        'description' => 'Legal terms and free-trial conditions layout.',
    ],

];
