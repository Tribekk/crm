<?php

namespace App\Crm\Modules\Deal\Events;

use App\Crm\Modules\Base\Contracts\EventableInterface;
use Illuminate\Database\Eloquent\Model;

interface LoggableEventInterface
{
    public function getCauserUserId(): string;

    public function getSlug(): string;

    public function getContent(): array;

    public function getEventable(): EventableInterface|Model;
}
