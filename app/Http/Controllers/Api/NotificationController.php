<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\IndexRequest;
use App\Models\User;
use App\Service\Notification\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Получить уведомления пользователя
     *
     * @param IndexRequest        $request
     * @param NotificationService $service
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
            $request->search
        ));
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
