<?php

namespace App\Providers;

use App\Events\Tasks\TaskCommentAdded;
use App\Events\Tasks\TaskCreated;
use App\Events\Tasks\TaskUpdated;
use App\Listeners\Auth\LogFailedAuthenticationAttempt;
use App\Listeners\Notification\ListenerNotificationSent;
use App\Listeners\Tasks\LogEvent as LogTaskEvent;
use App\Listeners\Tasks\NotifyOnCreate as NotifyOnCreateTask;
use App\Listeners\Tasks\NotifyRelatedUsersOnComment as NotifyRelatedTaskUsersOnComment;
use App\Models\AgentUser;
use App\Models\Task;
use App\Observers\AgentUserObserver;
use App\Observers\TaskObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Notifications\Events\NotificationSent;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        NotificationSent::class => [
            ListenerNotificationSent::class,
        ],
        'Illuminate\Auth\Events\Failed' => [
            LogFailedAuthenticationAttempt::class,
        ],
        TaskCreated::class => [
            LogTaskEvent::class,
            NotifyOnCreateTask::class,
        ],
        TaskUpdated::class => [
            LogTaskEvent::class,
        ],
        TaskCommentAdded::class => [
            NotifyRelatedTaskUsersOnComment::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        AgentUser::observe(AgentUserObserver::class);
        Task::observe(TaskObserver::class);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
