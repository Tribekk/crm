<?php

namespace App\Http\Controllers\Api\Directory;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Organization\CreateOrganizationRequest;
use App\Http\Requests\Organization\UpdateOrganizationRequest;
use App\Http\Resources\Organization\OrganizationResource;
use App\Models\Organization;
use App\Service\Organization\OrganizationService;
use Illuminate\Http\JsonResponse;

class OrganizationController extends Controller
{
    public function __construct(
        private readonly OrganizationService $service
    )
    {
    }

    public function index(): JsonResponse
    {
        return ApiResponse::success(OrganizationResource::collection($this->service->all()));
    }

    public function create(CreateOrganizationRequest $request): JsonResponse
    {
        return ApiResponse::success($this->service->create($request));
    }

    public function update(Organization $organization, UpdateOrganizationRequest $request): JsonResponse
    {
        return ApiResponse::success($this->service->update($organization, $request));
    }

    public function delete(Organization $organization): JsonResponse
    {
        $this->service->delete($organization);
        return ApiResponse::success();
    }
}
