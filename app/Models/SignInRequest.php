<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignInRequest extends Model
{
    use HasFactory;

    protected $table = 'sign_in_requests';

    protected $fillable = [
        'region',
        'user_type',
        'plan',
        'preferred_date',
        'name',
        'email',
        'company',
        'phone',
        'message',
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
     * Scope to filter unread onboarding requests.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Mark this onboarding request as read.
     */
    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }

    public function isEnterpriseSalesRequest(): bool
    {
        return $this->plan === config('ledgergenie.enterprise_plan_code', 'biz_enterprise')
            && filled($this->message);
    }

    public function planDisplayLabel(): string
    {
        if ($this->plan === config('ledgergenie.enterprise_plan_code', 'biz_enterprise')) {
            return config('ledgergenie.enterprise_plan_label', 'Enterprise') . ' (' . $this->plan . ')';
        }

        return (string) $this->plan;
    }
}
