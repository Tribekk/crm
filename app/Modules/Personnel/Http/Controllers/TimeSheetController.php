<?php

namespace App\Modules\Personnel\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Personnel\Http\Repository\TimeSheetRepository;
use App\Modules\Personnel\Http\Requests\UpdateTimeSheetRequest;
use Illuminate\Http\JsonResponse;

class TimeSheetController extends Controller
{
    public function __construct(private readonly TimeSheetRepository $repository)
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
        $result = $this->repository->getByYearAndMonth($year, $month)
            ->groupBy('user_id')
            ->map(function ($items) {
                return collect($items)->keyBy('date')->map(fn($item) => [
                    'type' => $item->type,
                    'hours' => $item->hours
                ]);
            });
        return ApiResponse::success($result);
    }

    /**
     * @param UpdateTimeSheetRequest $request
     *
     * @return JsonResponse
     */
    public function update(UpdateTimeSheetRequest $request): JsonResponse
    {
        $this->repository->update(
            $request->userId,
            $request->date,
            $request->type,
            $request->hours
        );
        return ApiResponse::success();
    }
}
