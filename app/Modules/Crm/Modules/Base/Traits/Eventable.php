<?php

namespace App\Modules\Crm\Modules\Base\Traits;

use App\Modules\Crm\Models\CrmEvent;
use App\Modules\Crm\Modules\Deal\Events\LoggableEventInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @mixin Model
 *
 * @property-read Model $eventable
 */
trait Eventable
{
    public array $crmEvents = [];

    public function events(): MorphMany
    {
        return $this->morphMany(CrmEvent::class, 'eventable');
    }

    public function eventable(): MorphTo
    {
        return $this->morphTo(__FUNCTION__);
    }

    public function stackEvent(LoggableEventInterface $event): void
    {
        $this->crmEvents[$event::class] = $event;
    }

    public function hasEvent(string $className): bool
    {
        return isset($this->crmEvents[$className]);
    }

    /**
     * @template T
     * @param class-string<T> $className
     *
     * @return T
     */
    public function pullEvent(string $className): LoggableEventInterface
    {
        $event = $this->crmEvents[$className];

        unset($this->crmEvents[$className]);
        return $event;
    }

}
