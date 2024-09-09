<?php

namespace App\Modules\Tasks\ServiceProvider;

use App\Modules\Tasks\Events\TaskCommentAdded;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Events\TaskResponsibleChanged;
use App\Modules\Tasks\Events\TaskReturned;
use App\Modules\Tasks\Events\TaskReturnedBack;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Listeners\LogStatusChangeEvent;
use App\Modules\Tasks\Listeners\LogTaskReturned;
use App\Modules\Tasks\Listeners\LogTaskUpdated;
use App\Modules\Tasks\Listeners\NotifyOnComment;
use App\Modules\Tasks\Listeners\NotifyOnCreate;
use App\Modules\Tasks\Listeners\NotifyOnResponsible;
use App\Modules\Tasks\Listeners\NotifyOnReturn;
use App\Modules\Tasks\Listeners\NotifyOnReturnBack;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Observers\TaskObserver;
use App\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TaskCreated::class => [
            LogStatusChangeEvent::class,
            NotifyOnCreate::class,
        ],
        TaskStatusChanged::class => [
            LogStatusChangeEvent::class,
        ],
        TaskCommentAdded::class => [
            NotifyOnComment::class,
        ],
        TaskReturned::class => [
            NotifyOnReturn::class,
            LogTaskReturned::class,
        ],
        TaskResponsibleChanged::class => [
            LogTaskUpdated::class,
            NotifyOnResponsible::class,
        ],
    ];

    public function boot(): void
    {
        Task::observe(TaskObserver::class);
    }
}
