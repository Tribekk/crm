<?php

namespace App\Http\Controllers\Api\Users;

use App\Http\ApiResponse;
use App\Http\Requests\User\AddYearProductionRateRequest;
use App\Http\Requests\User\UpdateProductionRateRequest;
use App\Models\User;
use App\Service\User\UserProductionRateService;
use Illuminate\Http\JsonResponse;

/**
 * Class UserController
 *
 * @package App\Http\Controllers\Admin
 */
final class UserProductionRateController
{
    /**
     * UserController constructor.
     *
     * @param UserProductionRateService $service
     */
    public function __construct(
        private UserProductionRateService $service
    )
    {
    }

    /**
     * Получить нормативы пользователя
     *
     * @param User $user
     *
     * @return JsonResponse
     */
    public function get(User $user): JsonResponse
    {
        return ApiResponse::success($this->service->get($user));
    }

    /**
     * @param User                         $user
     * @param AddYearProductionRateRequest $request
     *
     * @return JsonResponse
     */
    public function addYear(User $user, AddYearProductionRateRequest $request): JsonResponse
    {
        $this->service->addYear($user, $request->year);
        return ApiResponse::success($user->productionRates);
    }

    /**
     * @param User                        $user
     * @param UpdateProductionRateRequest $request
     *
     * @return JsonResponse
     */
    public function update(User $user, UpdateProductionRateRequest $request): JsonResponse
    {
        $this->service->update($request->id, $request->value);
        $user->refresh();
        return ApiResponse::success($user->productionRates);
    }
}
