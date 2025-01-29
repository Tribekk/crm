<?php

namespace App\Service\Notification;

use App\Http\Resources\Notification\NotificationResources;
use App\Models\User;

/**
 * Class NotificationService
 *
 * @package App\Service\Notification
 */
class NotificationService
{
    /**
     * Получить все сообщения пользователя
     *
     * @param User        $user
     * @param int         $limit
     * @param int         $offset
     * @param string|null $search
     *
     * @return array
     */
    public function getAllByUser(
        User $user,
        int  $limit = 20,
        int  $offset = 0,
        ?string $search = null
    ): array
    {
        $notifications = $user->notifications();

        $notifications->limit($limit);
        if ($search) {
            $words = explode(' ', str_replace(',', ' ', $search));
            $notifications->where(function ($query) use ($words) {
                foreach ($words as $word) {
                    $query->where('data', 'ILIKE', '%' . $word . '%');
                }
            });
        }

        $copyNotification = clone $notifications;
        $totalCount = $copyNotification->count();

        $notifications->offset($offset);
        $notifications->limit($limit);
        $page = $offset > 0 ? ceil($offset / $limit) : 1;

        return [
            'offset' => $offset,
            'currentPage' => $page,
            'lastPage' => ceil($totalCount / $limit),
            'total' => $totalCount,
            'unreadCount' => $this->getUnreadCountByUser($user),
            'list' => NotificationResources::collection($notifications->get()),
        ];
    }

    /**
     * Количество непрочитанных сообщений для пользователя
     *
     * @param User $user
     *
     * @return int
     */
    public function getUnreadCountByUser(User $user): int
    {
        return $user->unreadNotifications()->count();
    }
}
