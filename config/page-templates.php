<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Page Templates
    |--------------------------------------------------------------------------
    |
    | Each Pages CMS record selects one of these Blade templates. Frontend
    | content lives in the view file, not in the database. SEO, slug, status,
    | and publishing remain on the Page model.
    |
    | To add a template later:
    |   1. Create resources/views/pages/{name}.blade.php (@extends layouts.app)
    |   2. Register it here with a unique key, label, and view name
    |   3. Select it on the Page in Filament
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
