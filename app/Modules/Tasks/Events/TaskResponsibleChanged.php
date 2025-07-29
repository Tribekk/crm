<?php

namespace App\Modules\Tasks\Events;

use App\Events\Contracts\ModelEventInterface;
use App\Modules\Tasks\Listeners\NotifyOnResponsibleChanged;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * @see LogTaskUpdated
 * @see NotifyOnResponsibleChanged
 */
class TaskResponsibleChanged extends TaskChanged implements ModelEventInterface
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
}
