<?php

namespace App\Modules\Common\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphToMany;

interface TaggableInterface
{
    /**
     * Get all tags assigned to the model.
     */
    public function tags(): MorphToMany;
}
