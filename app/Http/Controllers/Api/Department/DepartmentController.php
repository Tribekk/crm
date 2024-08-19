<?php

namespace App\Http\Controllers\Api\Department;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Department\CreateDepartmentRequest;
use App\Http\Requests\Department\UpdateDepartmentRequest;
use App\Http\Resources\Department\DepartmentResource;
use App\Models\Department;
use App\Repository\Department\DepartmentRepository;
use App\Service\Department\DepartmentService;
use Illuminate\Http\JsonResponse;

class DepartmentController extends Controller
{
    public function index(DepartmentRepository $repository): JsonResponse
    {
        $list = $repository->all();

        return ApiResponse::success(DepartmentResource::collection($list));
    }

    public function create(CreateDepartmentRequest $request, DepartmentService $departmentService): JsonResponse
    {
        $department = $departmentService->create($request->toCreateDepartmentDto());

        return ApiResponse::success(new DepartmentResource($department));
    }

    public function update(Department $department, UpdateDepartmentRequest $request, DepartmentService $departmentService): JsonResponse
    {
        $department = $departmentService->update($department, $request->toUpdateDepartmentDto());

        return ApiResponse::success(new DepartmentResource($department));
    }

    public function delete(Department $department, DepartmentService $departmentService): JsonResponse
    {
        $departmentService->delete($department);

        return ApiResponse::success();
    }

}
