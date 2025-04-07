<?php

namespace App\Modules\Crm\Modules\Company\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Modules\Base\Http\Resources\History\HistoryRecordResource;
use App\Modules\Crm\Modules\Company\Http\Requests\AddCommentRequest;
use App\Modules\Crm\Modules\Company\Http\Requests\CompanyListRequest;
use App\Modules\Crm\Modules\Company\Http\Requests\UpdateCompanyRequest;
use App\Modules\Crm\Modules\Company\Http\Requests\SearchCompanyRequest;
use App\Modules\Crm\Modules\Company\Http\Resources\CompanyFullResource;
use App\Modules\Crm\Modules\Company\Http\Resources\CompanyResource;
use App\Modules\Crm\Modules\Company\Http\Resources\CreateCompanyResource;
use App\Modules\Crm\Modules\Company\Repository\CompanyRepository;
use App\Modules\Crm\Modules\Company\Service\CompanyService;
use App\Modules\Crm\Modules\Deal\Http\Resources\DealResource;
use App\Modules\Tasks\Http\Requests\CreateTaskRequest;
use App\Modules\Tasks\Http\Resources\TaskResource;
use App\Modules\Tasks\Service\TasksService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Throwable;

class CompanyController extends Controller
{
    public function list(CompanyListRequest $request, CompanyRepository $repository): JsonResponse
    {
        $result = $repository->paginateAllWithRelations(
            $request->filter,
            $request->sort,
            $request->page ?? null,
            $request->limit ?? null,
        );
        return ApiResponse::success([
            'items' => CompanyResource::collection($result),
            'perPage' => $result->perPage(),
            'currentPage' => $result->currentPage(),
            'total' => $result->total(),
            'lastPage' => $result->lastPage(),
        ]);
    }

    public function search(SearchCompanyRequest $request, CompanyRepository $repository): JsonResponse
    {
        return ApiResponse::success(CompanyFullResource::collection($repository->searchByNameAndInn($request->name)));
    }

    public function show(CrmCompany $company): JsonResponse
    {
        return ApiResponse::success(new CompanyFullResource($company));
    }

    public function store(UpdateCompanyRequest $request, CompanyService $service): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $company = $service->create($request->toCompanyDto(), $user);
        return ApiResponse::success(new CreateCompanyResource($company));
    }

    public function update(CrmCompany $company, UpdateCompanyRequest $request, CompanyService $service): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $service->update($company, $request->toCompanyDto(), $user);
        return ApiResponse::success();
    }

    public function getHistory(CrmCompany $company, CompanyRepository $repository): JsonResponse
    {
        $history = $repository->getHistory($company);

        return ApiResponse::success(HistoryRecordResource::collection($history));
    }

    public function getDeals(CrmCompany $company): JsonResponse
    {
        return ApiResponse::success(DealResource::collection($company->deals));
    }

    public function statistics(CrmCompany $company, CompanyRepository $repository): JsonResponse
    {
        return ApiResponse::success($repository->getStatistics($company));
    }

    public function deleteCompany(CrmCompany $company, CompanyRepository $repository): JsonResponse
    {
        try {
            $repository->deleteById($company->id);
        } catch (Throwable $exception) {
            return ApiResponse::success('Невозможно удалить компанию, т.к. для неё создана одна или несколько сделок');
        }
        return ApiResponse::success();
    }

    public function addComment(CrmCompany $company, AddCommentRequest $request, CompanyService $service): JsonResponse
    {
        $service->addComment($company, $request->toAddCommentDto());

        return ApiResponse::success();
    }

    public function createTask(
        CrmCompany        $company,
        CreateTaskRequest $request,
        TasksService $service
    ): JsonResponse
    {
        $task = $service->createTask($request->transform(), $company);
        return ApiResponse::success(new TaskResource($task));
    }
}
