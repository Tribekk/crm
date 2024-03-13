<?php

namespace App\Listeners\Notification;

use App\Models\User;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Service\Broadcast\BroadcastCentrifugoService;
use App\Service\Broadcast\BroadcastNotificationService;
use App\Service\Notification\NotificationService;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Facades\Log;

class ListenerNotificationSent
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param NotificationSent $event
     *
     * @return void
     */
    public function handle(NotificationSent $event): void
    {
        if ($event->channel !== 'database') {
            return;
        }

        /** @var User $user */
        $user = $event->notifiable;
        Log::debug('уведомление для ' . $user->email);
        BroadcastNotificationService::notificationsNotify($user);

        if (is_a($event->notification, ChangeBidStatusNotification::class) && auth()->check()) {
            /** @var ChangeBidStatusNotification $notification */
            $notification = $event->notification;
            BroadcastNotificationService::bidPassedCountNotify($notification->getBid());
        }
    }
}
