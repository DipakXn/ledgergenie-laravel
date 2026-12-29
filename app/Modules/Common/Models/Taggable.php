<?php

namespace App\Modules\Common\Models;

use App\Modules\Common\TaxonomyLink;
use Illuminate\Database\Eloquent\Relations\MorphPivot;

class Taggable extends MorphPivot
{
    protected $table = 'taggables';

    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function (Taggable $link): void {
            TaxonomyLink::assertCompatibleTag(
                Tag::query()->find($link->tag_id),
                $link->taggable_type,
                'tags',
            );
        });
    }
}
