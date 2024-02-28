<?php

namespace App\Providers;

use App\Listeners\Auth\LogFailedAuthenticationAttempt;
use App\Listeners\Notification\ListenerNotificationSent;
use App\Models\AgentUser;
use App\Observers\AgentUserObserver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Facades\Event;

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
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        AgentUser::observe(AgentUserObserver::class);
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
