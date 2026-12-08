<?php

namespace App\Modules\Newsletter\Models;

use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = [
        'email',
        'is_active',
        'subscribed_at',
        'is_read',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'subscribed_at' => 'datetime',
        'is_read' => 'boolean',
    ];

    /**
     * Scope to filter unread subscribers.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Mark this subscriber as read.
     */
    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }
}
