<?php

namespace App\Service\Notification;

use App\Enums\NotificationTagEnum;
use App\Http\Resources\Notification\NotificationResources;
use App\Models\User;
use App\Notifications\Events\BidReleasedNotification;
use App\Notifications\Events\ChangeAgentStatusNotification;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Notifications\Events\NewMessageInChatNotification;
use App\Notifications\Events\ResetPasswordNotification;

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
     * @param string|null $tag
     *
     * @return array
     */
    public function getAllByUser(
        User $user,
        int  $limit = 20,
        int  $offset = 0,
        ?string $search = null,
        ?string $tag = null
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

        if ($tag && $tag !== NotificationTagEnum::TAG_ALL()->getValue()) {
            $types = match ($tag) {
                NotificationTagEnum::TAG_NEW_MESSAGE()->getValue() => [NewMessageInChatNotification::class],
                NotificationTagEnum::TAG_BID_STATUS()->getValue() => [ChangeBidStatusNotification::class],
                NotificationTagEnum::TAG_BID_RELEASED()->getValue() => [BidReleasedNotification::class],
                NotificationTagEnum::TAG_MAIN()->getValue() => [ResetPasswordNotification::class, ChangeAgentStatusNotification::class],
                default => []
            };
            $notifications->whereIn('type', $types);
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
