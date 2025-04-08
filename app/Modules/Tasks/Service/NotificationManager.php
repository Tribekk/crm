<?php

namespace App\Modules\Tasks\Service;

use App\Modules\Tasks\Models\Task;
use App\Service\Broadcast\BroadcastCentrifugoService;

readonly class NotificationManager
{
    /**
     * Отправить сокеты
     *
     * @param Task $task
     *
     * @return void
     */
    public static function send(Task $task): void
    {
//        $centrifugoService = new BroadcastCentrifugoService();
//        foreach ($task->user_chain as $userId) {
//            $centrifugoService->sendPrivateToFront($userId, ['action' => 'deal/loadDealHistory']);
//        }
    }
}
