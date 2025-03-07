<?php

namespace App\Modules\Crm\Modules\Deal\Events;

use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Queue\SerializesModels;

abstract class AbstractEvent implements LoggableEventInterface
{
    use Queueable, SerializesModels;

    public function __construct(
        public EventableInterface|Model $eventable,
        public string                   $userId,
    )
    {
    }

    public function getCauserUserId(): string
    {
        return $this->userId;
    }

    public function getEventable(): EventableInterface|Model
    {
        return $this->eventable;
    }

    public function getContent(): array
    {
        return [];
    }
}
