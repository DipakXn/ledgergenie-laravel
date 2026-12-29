<?php

return [

    /*
  |--------------------------------------------------------------------------
  | Health check URL
  |--------------------------------------------------------------------------
  |
  | Public URL probed for HTTP and SSL checks. Defaults to APP_URL when unset.
  |
  */

    'url' => env('WEBSITE_HEALTH_URL', env('APP_URL', 'http://localhost')),

    'http_timeout' => (int) env('WEBSITE_HEALTH_HTTP_TIMEOUT', 15),

    'scheduler_max_age_seconds' => (int) env('WEBSITE_HEALTH_SCHEDULER_MAX_AGE', 120),

    'queue_worker_max_age_seconds' => (int) env('WEBSITE_HEALTH_QUEUE_WORKER_MAX_AGE', 300),

    'ssl_warning_days' => (int) env('WEBSITE_HEALTH_SSL_WARNING_DAYS', 30),

    'disk_warning_free_percent' => (int) env('WEBSITE_HEALTH_DISK_WARNING_PERCENT', 15),

    'history_retention_days' => (int) env('WEBSITE_HEALTH_HISTORY_RETENTION_DAYS', 30),

    'manual_run_throttle_seconds' => (int) env('WEBSITE_HEALTH_MANUAL_THROTTLE', 60),

    'log_scan_max_entries' => (int) env('WEBSITE_HEALTH_LOG_SCAN_MAX', 500),

    'recent_errors_window_hours' => 1,

    /*
    |--------------------------------------------------------------------------
    | Enabled checks
    |--------------------------------------------------------------------------
    |
    | Set a check key to false to skip it (useful for local dev without TLS).
    |
    */

    'enabled_checks' => [
        'website' => (bool) env('WEBSITE_HEALTH_CHECK_WEBSITE', true),
        'database' => true,
        'storage' => true,
        'disk_space' => true,
        'scheduler' => true,
        'queue' => true,
        'ssl_certificate' => (bool) env('WEBSITE_HEALTH_CHECK_SSL', true),
        'environment' => true,
        'recent_errors' => true,
    ],

];