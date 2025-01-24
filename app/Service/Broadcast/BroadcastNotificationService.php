<?php

namespace App\Service\Broadcast;

use App\Enums\BidStatusEnum;
use App\Models\Bids\Bid;
use App\Models\User;
use App\Repository\Bid\BidStatistic\BidStatusesStatisticRepository;
use App\Service\Notification\NotificationService;
use Spatie\Permission\Models\Role;

/**
 * Class BroadcastNotificationService
 *
 * @package App\Service\Broadcast
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BroadcastNotificationService
{
    /**
     * Сокет: уведомления пользователя
     *
     * @param User $user
     *
     * @return void
     */
   public static function notificationsNotify(User $user): void
   {
       (new BroadcastCentrifugoService())->sendPrivateToFront(
           $user->id,
           [
               'mutation' => 'user/setNotifications',
               'data' => (new NotificationService())->getAllByUser($user),
           ]
       );
   }
}
