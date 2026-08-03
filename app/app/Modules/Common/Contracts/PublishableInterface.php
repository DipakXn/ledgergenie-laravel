<?php

namespace App\Modules\Common\Contracts;

use Illuminate\Database\Eloquent\Builder;

interface PublishableInterface
{
    /**
     * Scope to filter published/active records.
     */
    public function scopePublished(Builder $query): Builder;

    /**
     * Determine if the record is currently live/active.
     */
    public function isPublished(): bool;
}
