<?php

namespace App\Modules\Tasks\Service;

use App\Service\Broadcast\BroadcastCentrifugoService;

readonly class NotificationManager
{
    /**
     * Отправить сокет
     *
     * @param string $userId
     *
     * @return void
     */
    public static function send(string $userId): void
    {
        $service = new BroadcastCentrifugoService();
        $service->sendPrivateToFront($userId, ['action' => 'common/loadNonViewedTasks']);
    }
}
