<?php

namespace App\Models\Traits;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @mixin Model
 */
trait Contactable
{
    public function contactable(): MorphTo
    {
        return $this->morphTo(__FUNCTION__);
    }

    public function contacts(): MorphMany
    {
        return $this->morphMany(Contact::class, 'contactable');
    }
}
