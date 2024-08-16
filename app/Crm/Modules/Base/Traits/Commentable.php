<?php

namespace App\Crm\Modules\Base\Traits;

use App\Crm\Models\CrmComment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @mixin Model
 */
trait Commentable
{
    public function comments(): MorphMany
    {
        return $this->morphMany(CrmComment::class, 'commentable');
    }
}
