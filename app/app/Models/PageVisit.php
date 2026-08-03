<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class PageVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'visited_page',
        'ip_address',
        'country',
        'user_agent',
        'referrer',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope to filter visits for today.
     */
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('created_at', Carbon::today());
    }

    /**
     * Scope to filter visits within a date range.
     */
    public function scopeDateBetween(Builder $query, $startDate, $endDate): Builder
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope to filter visits for a specific page.
     */
    public function scopeForPage(Builder $query, string $page): Builder
    {
        if ($page === 'all' || $page === '' || $page === '*') {
            return $query;
        }

        return $query->where('visited_page', $page);
    }
}
