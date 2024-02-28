<?php

namespace App\Listeners\Notification;

use App\Models\User;
use App\Service\Broadcast\BroadcastCentrifugoService;
use App\Service\Notification\NotificationService;
use Illuminate\Notifications\Events\NotificationSent;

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
        /** @var User $user */
        $user = $event->notifiable;
        $service = new NotificationService();
        (new BroadcastCentrifugoService())->sendPrivateToFront(
            $user->id,
            [
                'action' => 'user/setNotifications',
                'data' => $service->getAllByUser($user),
            ]
        );
    }
}
