<?php

namespace App\Models;

use App\Enums\RedirectStatus;
use App\Services\Redirects\RedirectMatcher;
use App\Services\Redirects\UrlRedirectValidator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class UrlRedirect extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'destination_url',
        'status_code',
        'is_active',
        'hit_count',
        'last_accessed_at',
    ];

    protected $casts = [
        'status_code' => RedirectStatus::class,
        'is_active' => 'boolean',
        'hit_count' => 'integer',
        'last_accessed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        $forget = static function (): void {
            RedirectMatcher::forget();
        };

        static::restoring(function (UrlRedirect $redirect): void {
            app(UrlRedirectValidator::class)->assertRestorable($redirect);
        });

        static::saved($forget);
        static::deleted($forget);
        static::restored($forget);
        static::forceDeleted($forget);
    }

    public function sources(): HasMany
    {
        return $this->hasMany(UrlRedirectSource::class);
    }

    public function statusCode(): ?RedirectStatus
    {
        $status = $this->status_code;

        return $status instanceof RedirectStatus ? $status : RedirectStatus::tryParse($status);
    }
}
