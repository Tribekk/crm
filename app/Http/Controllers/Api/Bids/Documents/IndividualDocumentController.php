<?php

namespace App\Http\Controllers\Api\Bids\Documents;

use App\Enums\Documents\QuestionnaireDocumentEnum;
use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Bid\Documents\CreateIndividualDocumentRequest;
use App\Http\Requests\Bid\Documents\UpdateIndividualDocumentRequest;
use App\Models\Bids\Bid;
use App\Models\Documents\BidDocument;
use App\Service\Bid\Documents\BidIndividualDocumentService;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Http\JsonResponse;

class IndividualDocumentController extends Controller
{
    /**
     * Получить библиотеку документов анкеты
     *
     * @return JsonResponse
     */
    public function enums(): JsonResponse
    {
        return ApiResponse::success(QuestionnaireDocumentEnum::getList());
    }

    /**
     * Добавить индивидуальный документ
     *
     * @param Bid                             $bid
     * @param CreateIndividualDocumentRequest $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function create(Bid $bid, CreateIndividualDocumentRequest $request): JsonResponse
    {
        $service = new BidIndividualDocumentService($bid);
        return ApiResponse::success($service->create($request->name, $request->all()));
    }

    /**
     * Изменить
     *
     * @param BidDocument                     $bidDocument
     * @param UpdateIndividualDocumentRequest $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     */
    public function update(BidDocument $bidDocument, UpdateIndividualDocumentRequest $request): JsonResponse
    {
        $service = new BidIndividualDocumentService($bidDocument->bid);
        return ApiResponse::success($service->update($bidDocument, $request->all()));
    }

    /**
     * Удалить
     *
     * @param BidDocument $bidDocument
     *
     * @return JsonResponse
     */
    public function remove(BidDocument $bidDocument): JsonResponse
    {
        $service = new BidIndividualDocumentService($bidDocument->bid);
        $service->remove($bidDocument);
        return ApiResponse::success();
    }
}
