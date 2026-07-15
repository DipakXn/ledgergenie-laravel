<?php

namespace App\Modules\Common\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphToMany;

interface CategorizableInterface
{
    /**
     * Get all categories assigned to the model.
     */
    public function categories(): MorphToMany;
}
