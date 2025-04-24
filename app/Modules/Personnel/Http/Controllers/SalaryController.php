<?php

namespace App\Modules\Personnel\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Personnel\Http\Requests\UpdateSalaryRequest;
use App\Modules\Personnel\Models\Salary;
use App\Modules\Personnel\Services\SalaryCalculateService;
use Illuminate\Http\JsonResponse;

class SalaryController extends Controller
{
    public function __construct(
        private readonly SalaryCalculateService $service
    )
    {
    }

    /**
     * @param Salary              $salary
     * @param UpdateSalaryRequest $request
     *
     * @return JsonResponse
     */
    public function update(Salary $salary, UpdateSalaryRequest $request): JsonResponse
    {
        return ApiResponse::success($this->service->calculateOnUpdate($salary, $request->toSalaryDto()));
    }
}
