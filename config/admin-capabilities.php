<?php

use App\Enums\UserRole;

return [

    /*
    |--------------------------------------------------------------------------
    | Ability → roles allowed
    |--------------------------------------------------------------------------
    |
    | Each ability maps to the list of UserRole values that may perform it.
    |
    */

    'abilities' => [
        'panel.access' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
            UserRole::Author->value,
        ],
        'dashboard.view' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
            UserRole::Author->value,
        ],
        'dashboard.crm_widgets' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'crm.contact_leads' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'crm.sign_in_requests' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'crm.book_demo_requests' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'crm.subscribers' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'cms.articles' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
            UserRole::Author->value,
        ],
        'cms.case_studies' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
            UserRole::Author->value,
        ],
        'cms.case_study_categories' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
            UserRole::Author->value,
        ],
        'cms.case_study_tags' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
            UserRole::Author->value,
        ],
        'cms.categories' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
            UserRole::Author->value,
        ],
        'cms.tags' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
            UserRole::Author->value,
        ],
        'cms.pages' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'cms.media_library' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
            UserRole::Author->value,
        ],
        'admin.website_settings' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'admin.redirects' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'admin.website_settings_maintenance' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'admin.smtp' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'admin.system_logs' => [
            UserRole::SuperAdmin->value,
        ],
        'admin.queue_monitor' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'admin.website_health' => [
            UserRole::SuperAdmin->value,
            UserRole::Admin->value,
        ],
        'admin.users' => [
            UserRole::SuperAdmin->value,
        ],
        'admin.users.manage_super_admin' => [
            UserRole::SuperAdmin->value,
        ],
    ],

];