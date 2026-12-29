<?php

namespace App\Modules\Common\Models;

use App\Modules\Common\TaxonomyLink;
use Illuminate\Database\Eloquent\Relations\MorphPivot;

class Categorizable extends MorphPivot
{
    protected $table = 'categorizables';

    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function (Categorizable $link): void {
            TaxonomyLink::assertCompatibleCategory(
                Category::query()->find($link->category_id),
                $link->categorizable_type,
                'categories',
            );
        });
    }
}
