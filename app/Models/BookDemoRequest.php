<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookDemoRequest extends Model
{
    use HasFactory;

    protected $table = 'book_demo_requests';

    protected $fillable = [
        'region',
        'user_type',
        'plan',
        'preferred_date',
        'preferred_time',
        'name',
        'email',
        'company',
        'phone',
        'message',
        'calendly_invitee_uri',
        'ip_address',
        'is_read',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'is_read'        => 'boolean',
        'email'          => 'encrypted',
        'phone'          => 'encrypted',
    ];

    /**
     * Scope to filter unread demo requests.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Mark this demo request as read.
     */
    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }
}
