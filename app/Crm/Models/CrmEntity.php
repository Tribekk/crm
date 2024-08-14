<?php

namespace App\Crm\Models;

use App\Crm\Modules\Base\Contracts\EventableInterface;
use App\Crm\Modules\Base\Traits\Eventable;
use App\Models\Entity\Entity;
use Illuminate\Support\Collection;

/**
 * @property-read Collection<CrmEvent> $events
 */
class CrmEntity extends Entity implements EventableInterface
{
    use Eventable;
}
