<?php

namespace App\Modules\Personnel\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Personnel\Enums\TimeSheetType;
use App\Modules\Personnel\Http\Repository\TimeSheetRepository;
use App\Modules\Personnel\Http\Requests\UpdateVacationRequest;
use Illuminate\Http\JsonResponse;

class VacationController extends Controller
{
    public function __construct(
        private readonly TimeSheetRepository $repository
    )
    {
    }

    /**
     * @param int $year
     * @param int $month
     *
     * @return JsonResponse
     */
    public function get(int $year, int $month): JsonResponse
    {
        $result = $this->repository->getByYearAndMonthAndType($year, $month, TimeSheetType::VACATION->value)
            ->groupBy('user_id')
            ->map(function ($items) {
                return collect($items)->map(fn($item) => $item->date);
            });
        return ApiResponse::success($result);
    }

    /**
     * @param UpdateVacationRequest $request
     *
     * @return JsonResponse
     */
    public function add(UpdateVacationRequest $request): JsonResponse
    {
        $this->repository->update($request->userId, $request->date, TimeSheetType::VACATION->value, null);
        return ApiResponse::success();
    }

    /**
     * @param UpdateVacationRequest $request
     *
     * @return JsonResponse
     */
    public function remove(UpdateVacationRequest $request): JsonResponse
    {
        $this->repository->remove($request->userId, $request->date, TimeSheetType::VACATION->value);
        return ApiResponse::success();
    }
}
