<?php

namespace App\Crm\Modules\Company\Http\Controllers;

use App\Crm\Models\CrmCompany;
use App\Crm\Modules\Company\Http\Requests\CreateCompanyRequest;
use App\Crm\Modules\Company\Http\Resources\CompanyResource;
use App\Crm\Modules\Company\Http\Resources\CreateCompanyResource;
use App\Crm\Modules\Company\Repository\CompanyRepository;
use App\Crm\Modules\Company\Service\CompanyService;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    public function store(CreateCompanyRequest $request, CompanyService $service): JsonResponse
    {
        $company = $service->create($request->toCreateCompanyDto(), $request->toCreateEntityDto());

        return ApiResponse::success(new CreateCompanyResource($company));
    }

    public function list(CompanyRepository $repository): JsonResponse
    {
        return ApiResponse::success(CompanyResource::collection($repository->getAllWithRelations()));
    }

    public function deleteCompany(CrmCompany $company, CompanyRepository $repository): JsonResponse
    {
        $repository->performDeleteById($company->id);

        return ApiResponse::success();
    }
}
