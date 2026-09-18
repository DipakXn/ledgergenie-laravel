<?php

return [

    'api_base_url' => env('LEDGERGENIE_API_BASE_URL', 'https://us.ledgergenie.ai/api'),

    'app_base_url' => env('LEDGERGENIE_APP_BASE_URL', 'https://us.ledgergenie.ai'),

    'signup_success_url' => env(
        'LEDGERGENIE_SIGNUP_SUCCESS_URL',
        'https://us.ledgergenie.ai/signup/complete?session_id={CHECKOUT_SESSION_ID}'
    ),

    'signup_cancel_url' => env(
        'LEDGERGENIE_SIGNUP_CANCEL_URL',
        'https://us.ledgergenie.ai/signup/canceled'
    ),

    'timeout' => (int) env('LEDGERGENIE_API_TIMEOUT', 30),

    'connect_timeout' => (int) env('LEDGERGENIE_API_CONNECT_TIMEOUT', 10),

    'plans_cache_ttl' => (int) env('LEDGERGENIE_PLANS_CACHE_TTL', 300),

    'trial_plan_codes' => [
        'cpa'      => 'cpa_monthly',
        'business' => 'biz_starter',
    ],

    'enterprise_plan_code'  => 'biz_enterprise',
    'enterprise_plan_label' => 'Enterprise',

    'allowed_redirect_hosts' => [
        'checkout.stripe.com',
        'billing.stripe.com',
        'us.ledgergenie.ai',
    ],

];
