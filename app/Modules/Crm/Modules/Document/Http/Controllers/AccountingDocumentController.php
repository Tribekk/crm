<?php

namespace App\Modules\Crm\Modules\Document\Http\Controllers;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Modules\Crm\Modules\Document\Http\Requests\AccountingDocumentRequest;
use App\Modules\Crm\Modules\Document\Http\Resources\AccountingDocumentResource;
use App\Modules\Crm\Modules\Document\Repository\AccountingDocumentRepository;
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
