<?php

namespace App\Modules\Tasks\ServiceProvider;

use App\Modules\Tasks\Events\TaskCommentCreated;
use App\Modules\Tasks\Events\TaskCreated;
use App\Modules\Tasks\Events\TaskChanged;
use App\Modules\Tasks\Events\TaskResponsibleChanged;
use App\Modules\Tasks\Events\TaskStatusChanged;
use App\Modules\Tasks\Listeners\LogTaskCommentCreated;
use App\Modules\Tasks\Listeners\LogTaskCreated;
use App\Modules\Tasks\Listeners\LogStatusChangeEvent;
use App\Modules\Tasks\Listeners\LogTaskUpdated;
use App\Modules\Tasks\Listeners\NotifyOnComment;
use App\Modules\Tasks\Listeners\NotifyOnCreate;
use App\Modules\Tasks\Listeners\NotifyOnResponsibleChanged;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Observers\TaskObserver;
use App\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TaskCreated::class => [
            LogTaskCreated::class,
            NotifyOnCreate::class,
        ],
        TaskStatusChanged::class => [
            LogStatusChangeEvent::class,
        ],
        TaskCommentCreated::class => [
            LogTaskCommentCreated::class,
            NotifyOnComment::class,
        ],
        TaskChanged::class => [
            LogTaskUpdated::class,
        ],
        TaskResponsibleChanged::class => [
            LogTaskUpdated::class,
            NotifyOnResponsibleChanged::class,
        ],
    ];

    public function boot(): void
    {
        Task::observe(TaskObserver::class);
    }
}
