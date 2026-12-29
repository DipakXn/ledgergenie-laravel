<?php

namespace App\Modules\Newsletter\Models;

use App\Enums\NewsletterList;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = [
        'email',
        'newsletter_list',
        'is_active',
        'subscribed_at',
        'is_read',
    ];

    protected $casts = [
        'newsletter_list' => NewsletterList::class,
        'is_active' => 'boolean',
        'subscribed_at' => 'datetime',
        'is_read' => 'boolean',
    ];

    public function newsletterListLabel(): string
    {
        return $this->newsletter_list?->label() ?? NewsletterList::Blog->label();
    }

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
