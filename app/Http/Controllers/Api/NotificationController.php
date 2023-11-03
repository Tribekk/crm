<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Resources\Notification\NotificationSettingsResource;
use App\Models\Bids\Bid;
use Illuminate\Http\JsonResponse;
use App\Enums\NotificationTagEnum;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\IndexRequest;
use App\Http\Requests\Notification\UpdateRequest;
use App\Notifications\Events\BidReleasedNotification;
use App\Notifications\Events\ResetPasswordNotification;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Http\Resources\Notification\NotificationResources;
use App\Notifications\Events\NewMessageInChatNotification;
use App\Notifications\Events\ChangeAgentStatusNotification;

use function request;

/**
 * Class NotificationController
 *
 * @package App\Http\Controllers
 */
class NotificationController extends Controller
{
    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function create(): JsonResponse
    {
        // TODO: метод для тестов
        $bid = Bid::find(request()->bidId);
        $bid->notify(new ChangeBidStatusNotification($bid));
        return ApiResponse::success();
    }

    /**
     * Получить настройки уведомлений пользователя
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNotificationSettings(): JsonResponse
    {
        $user = Auth::user();
        return ApiResponse::success(new NotificationSettingsResource($user));
    }

    /**
     * Получить уведомления пользователя
     *
     * @param \App\Http\Requests\Notification\IndexRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(IndexRequest $request): JsonResponse
    {
        if (!Auth::user()) {
            return ApiResponse::notFound();
        }
        if ($request->has('fields') && $request->fields === 'unreadCount') {
            return ApiResponse::success(['unreadCount' => Auth::user()->unreadNotifications()->count()]);
        }

        $notifications = Auth::user()->notifications();

        $notifications->limit($request->count ?? 20);
        if (!empty($request->search)) {
            $words = explode(' ', str_replace(',', ' ', $request->search));
            $notifications->where(function ($query) use ($words) {
                foreach ($words as $word) {
                    $query->where('data', 'ILIKE', '%' . $word . '%');
                }
            });
        }

        if (!empty($request->tag) && $request->tag !== NotificationTagEnum::TAG_ALL()->getValue()) {
            $types = match ($request->tag) {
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

        $offset = $request['offset'] ?? 0;
        $count = $request['count'] ?? 15;
        $notifications->offset($offset);
        $notifications->limit($count);
        $page = $offset > 0 ? ceil($offset / $count) : 1;

        return ApiResponse::success([
            'offset' => $offset,
            'currentPage' => $page,
            'lastPage' => ceil($totalCount / $count),
            'total' => $totalCount,
            'unreadCount' => Auth::user()->unreadNotifications()->count(),
            'list' => NotificationResources::collection($notifications->get()),
        ]);
    }

    /**
     * Обновить настройки уведомлений
     *
     * @param \App\Http\Requests\Notification\UpdateRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateRequest $request): JsonResponse
    {
        $user = Auth::user();

        if ($request->field === 'receive_email') {
            $user->receive_email = $request->value;
        } elseif ($request->field === 'receive_email_sub') {
            $user->receive_email_sub = $request->value;
        } else {
            $data = $user->notification_settings;
            $data[$request->field] = $request->value;
            $user->notification_settings = $data;
        }
        $user->save();

        return ApiResponse::success();
    }

    /**
     * Пометить уведомления как прочитанные
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function markRead(): JsonResponse
    {
        foreach (Auth::user()->unreadNotifications()->get() as $notification) {
            $notification->markAsRead();
        }
        return ApiResponse::success();
    }
}
