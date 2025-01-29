<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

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
