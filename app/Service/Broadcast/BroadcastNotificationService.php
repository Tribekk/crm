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
     * Сокет: количество направленных заявок
     *
     * @param Bid $bid
     *
     * @return void
     */
   public static function bidPassedCountNotify(Bid $bid): void
   {
       $statisticRepository = new BidStatusesStatisticRepository();
       $item = $statisticRepository->filter($request->filter ?? [])->getAll()
            ->first(fn ($item) => $item['status'] === BidStatusEnum::PASSED_TO_BANK()->getValue());

       $service = new BroadcastCentrifugoService();
       $data = [
           'mutation' => 'common/setBidPassedCount',
           'data' => $item->amount ?? 0,
       ];

       // Обновить у менеджера
       if ($manager = $bid->getManager()) {
           $service->sendPrivateToFront($manager->id, $data);
       }

       // Обновить у администраторов
       Role::findByName('Администратор +', 'web')->users->each(function (User $user) use ($service, $data) {
           $service->sendPrivateToFront($user->id, $data);
       });
       Role::findByName('Администратор', 'web')->users->each(function (User $user) use ($service, $data) {
           $service->sendPrivateToFront($user->id, $data);
       });
   }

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
