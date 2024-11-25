<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\IndexRequest;
use App\Http\Requests\Notification\UpdateRequest;
use App\Http\Requests\Setting\UpdateSettingRequest;
use App\Http\Resources\Notification\NotificationSettingsResource;
use App\Models\Bids\Bid;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\Events\ChangeBidStatusNotification;
use App\Service\Notification\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use function request;

/**
 * Class SettingController
 *
 * @package App\Http\Controllers\Api
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class SettingController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $settings = collect(Setting::orderBy('created_at')->get())
            ->keyBy('name')
            ->map(fn(Setting $setting) => $setting->value);
        return ApiResponse::success($settings);
    }

    /**
     * @param UpdateSettingRequest $request
     *
     * @return JsonResponse
     */
    public function update(UpdateSettingRequest $request): JsonResponse
    {
        $setting = Setting::updateOrCreate([
            'name' => $request->name
        ], [
            'name' => $request->name,
            'value' => $request->value,
        ]);
        return ApiResponse::success($setting);
    }
}
