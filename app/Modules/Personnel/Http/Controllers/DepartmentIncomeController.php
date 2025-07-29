<?php

namespace App\Modules\Personnel\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Personnel\Http\Requests\UpdateDepartmentIncomeRequest;
use App\Modules\Personnel\Http\Requests\UpdateSalaryRequest;
use App\Modules\Personnel\Models\DepartmentIncome;
use App\Modules\Personnel\Models\Salary;
use App\Modules\Personnel\Services\DepartmentIncomeCalculateService;
use App\Modules\Personnel\Services\SalaryCalculateService;
use Illuminate\Http\JsonResponse;

class DepartmentIncomeController extends Controller
{
    public function __construct(
        private readonly DepartmentIncomeCalculateService $service
    )
    {
    }

    /**
     * @param DepartmentIncome              $departmentIncome
     * @param UpdateDepartmentIncomeRequest $request
     *
     * @return JsonResponse
     */
    public function update(DepartmentIncome $departmentIncome, UpdateDepartmentIncomeRequest $request): JsonResponse
    {
        return ApiResponse::success($this->service->updateIncomePlan($departmentIncome, $request->income_plan));
    }
}
