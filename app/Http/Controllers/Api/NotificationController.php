<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Resources\Notification\NotificationSettingsResource;
use App\Models\Bids\Bid;
use App\Models\User;
use App\Service\Notification\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\IndexRequest;
use App\Http\Requests\Notification\UpdateRequest;
use App\Notifications\Events\ChangeBidStatusNotification;

use function request;

/**
 * Class NotificationController
 *
 * @package App\Http\Controllers
 */
class NotificationController extends Controller
{
    /**
     * @return JsonResponse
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
     * @return JsonResponse
     */
    public function getNotificationSettings(): JsonResponse
    {
        $user = Auth::user();
        return ApiResponse::success((new NotificationSettingsResource($user)));
    }

    /**
     * Получить уведомления пользователя
     *
     * @param IndexRequest $request
     *
     * @return JsonResponse
     */
    public function index(IndexRequest $request, NotificationService $service): JsonResponse
    {
        if (!Auth::user()) {
            return ApiResponse::notFound();
        }

        /** @var User $user */
        $user = Auth::user();

        if ($request->has('fields') && $request->fields === 'unreadCount') {
            return ApiResponse::success(['unreadCount' => $service->getUnreadCountByUser($user)]);
        }

        return ApiResponse::success($service->getAllByUser(
            $user,
            $request->count ?? 20,
            $request->offset ?? 0,
            $request->search,
            $request->tag
        ));
    }

    /**
     * Обновить настройки уведомлений
     *
     * @param \App\Http\Requests\Notification\UpdateRequest $request
     *
     * @return JsonResponse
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
     * @return JsonResponse
     */
    public function markRead(): JsonResponse
    {
        foreach (Auth::user()->unreadNotifications()->get() as $notification) {
            $notification->markAsRead();
        }
        return ApiResponse::success();
    }
}
