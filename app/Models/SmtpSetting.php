<?php

namespace App\Models;

use App\Enums\SmtpAuthentication;
use App\Enums\SmtpEncryption;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SmtpSetting extends Model
{
    public const CACHE_KEY = 'smtp_settings.current';

    protected $fillable = [
        'enabled',
        'host',
        'port',
        'encryption',
        'authentication',
        'username',
        'password',
        'from_email',
        'from_name',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'port' => 'integer',
            'encryption' => SmtpEncryption::class,
            'authentication' => SmtpAuthentication::class,
            'password' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }

    public static function current(): self
    {
        return Cache::remember(self::CACHE_KEY, 3600, function () {
            return static::query()->first() ?? static::make([
                'enabled' => false,
                'encryption' => SmtpEncryption::Tls,
                'authentication' => SmtpAuthentication::Auto,
                'port' => 587,
            ]);
        });
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function hasStoredPassword(): bool
    {
        return filled($this->getRawOriginal('password'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toSafeArray(): array
    {
        return [
            'enabled' => (bool) $this->enabled,
            'host' => $this->host,
            'port' => $this->port,
            'encryption' => $this->encryption?->value,
            'authentication' => $this->authentication?->value,
            'username' => $this->username,
            'from_email' => $this->from_email,
            'from_name' => $this->from_name,
            'password_is_set' => $this->hasStoredPassword(),
        ];
    }
}
