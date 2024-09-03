<?php

namespace App\Modules\Tasks\ServiceProvider;

use App\Models\Task;
use App\Modules\Tasks\Events\TaskCommentAdded;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Events\TaskReturned;
use App\Modules\Tasks\Events\TaskReturnedBack;
use App\Modules\Tasks\Events\TaskUpdated;
use App\Modules\Tasks\Listeners\LogEvent;
use App\Modules\Tasks\Listeners\NotifyOnCreate;
use App\Modules\Tasks\Listeners\NotifyOnComment;
use App\Modules\Tasks\Listeners\NotifyOnReturn;
use App\Modules\Tasks\Listeners\NotifyOnReturnBack;
use App\Modules\Tasks\Observers\TaskObserver;
use App\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TaskCreated::class => [
            LogEvent::class,
            NotifyOnCreate::class,
        ],
        TaskUpdated::class => [
            LogEvent::class,
        ],
        TaskCommentAdded::class => [
            NotifyOnComment::class,
        ],
        TaskReturned::class => [
            NotifyOnReturn::class,
        ],
        TaskReturnedBack::class => [
            NotifyOnReturnBack::class,
        ]
    ];

    public function boot(): void
    {
        Task::observe(TaskObserver::class);
    }
}
