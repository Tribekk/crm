<?php

namespace App\Crm\Modules\Document\Http\Controllers;

use App\Crm\Modules\Document\Http\Requests\AccountingDocumentRequest;
use App\Crm\Modules\Document\Http\Resources\AccountingDocumentResource;
use App\Crm\Modules\Document\Repository\AccountingDocumentRepository;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class AccountingDocumentController extends Controller
{

    /**
     * @param AccountingDocumentRequest    $request
     * @param AccountingDocumentRepository $repository
     *
     * @return JsonResponse
     */
    public function list(AccountingDocumentRequest $request, AccountingDocumentRepository $repository): JsonResponse
    {
        $result = $repository->paginateAll(
            $request->filter ?? [],
            $request->page ?? null,
            $request->limit ?? null
        );
        return ApiResponse::success([
            'items' => AccountingDocumentResource::collection($result),
            'perPage' => $result->perPage(),
            'currentPage' => $result->currentPage(),
            'total' => $result->total(),
            'lastPage' => $result->lastPage(),
        ]);
    }
}
