<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceActionLog extends Model
{
    public const ACTION_APPLICATION_CACHE = 'application_cache';

    public const ACTION_COMPILED_VIEWS = 'compiled_views';

    public const ACTION_PUBLIC_MAINTENANCE_ENABLED = 'public_maintenance_enabled';

    public const ACTION_PUBLIC_MAINTENANCE_DISABLED = 'public_maintenance_disabled';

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
