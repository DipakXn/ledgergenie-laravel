<?php

namespace App\Models;

use App\Enums\WebsiteHealthStatus;
use App\Enums\WebsiteHealthTrigger;
use Illuminate\Database\Eloquent\Model;

class WebsiteHealthCheck extends Model
{
    protected $fillable = [
        'checked_at',
        'trigger',
        'overall_status',
        'checks',
        'summary',
    ];

    protected function casts(): array
    {
        return [
            'checked_at' => 'datetime',
            'trigger' => WebsiteHealthTrigger::class,
            'overall_status' => WebsiteHealthStatus::class,
            'checks' => 'array',
        ];
    }

    public static function latestSnapshot(): ?self
    {
        return static::query()->orderByDesc('checked_at')->first();
    }
}