<?php

namespace App\Modules\Crm\Modules\Deal\Events;

use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use Illuminate\Database\Eloquent\Model;

interface LoggableEventInterface
{
    public function getCauserUserId(): string;

    public function getSlug(): string;

    public function getContent(): array;

    public function getEventable(): EventableInterface|Model;
}
