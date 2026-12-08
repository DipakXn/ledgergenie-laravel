<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceActionLog extends Model
{
    public const ACTION_APPLICATION_CACHE = 'application_cache';

    public const ACTION_COMPILED_VIEWS = 'compiled_views';

    public const ACTION_SITEMAP_CACHE = 'sitemap_cache';

    public const ACTION_ROUTE_CACHE = 'route_cache';

    public const ACTION_CONFIG_CACHE = 'config_cache';

    public const ACTION_CLEAR_ALL_APPLICATION_CACHE = 'clear_all_application_cache';

    public const ACTION_PUBLIC_MAINTENANCE_ENABLED = 'public_maintenance_enabled';

    public const ACTION_PUBLIC_MAINTENANCE_DISABLED = 'public_maintenance_disabled';

    public const ACTION_QUEUE_RETRY_FAILED = 'queue_retry_failed';

    public const ACTION_QUEUE_FORGET_FAILED = 'queue_forget_failed';

    public const ACTION_QUEUE_RETRY_ALL_FAILED = 'queue_retry_all_failed';

    public const ACTION_QUEUE_FLUSH_FAILED = 'queue_flush_failed';

    public const ACTION_QUEUE_CLEAR_PENDING = 'queue_clear_pending';

    public const ACTION_QUEUE_RESTART_WORKERS = 'queue_restart_workers';

    protected $fillable = [
        'action',
        'user_id',
        'user_email',
        'environment',
        'ip_address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
