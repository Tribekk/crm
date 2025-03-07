<?php

namespace App\Modules\Crm\Modules\Base\Traits;

use App\Modules\Crm\Models\CrmComment;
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
