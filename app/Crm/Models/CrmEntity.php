<?php

namespace App\Crm\Models;

use App\Crm\Modules\Base\Contracts\EventableInterface;
use App\Crm\Modules\Base\Traits\Eventable;
use App\Models\Contact;
use App\Models\Entity\Entity;
use App\Models\Traits\Contactable;
use Illuminate\Support\Collection;

/**
 * @property-read Collection<CrmEvent> $events
 * @property-read Collection<Contact> $contacts
 */
class CrmEntity extends Entity implements EventableInterface
{
    use Eventable;
    use Contactable;
}
