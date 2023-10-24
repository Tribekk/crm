<?php

namespace App\Http\Controllers\Api\Bids;

use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Service\Bid\Anketa\Fields\AnketaFieldsService;
use App\Http\Resources\Bid\Anketa\BalanceFieldsCollection;
use App\Http\Resources\Bid\Anketa\QuestionnaireFieldsCollection;

class AnketaSchemaController extends Controller
{
    /**
     * @param Bid $bid
     * @param AnketaFieldsService $service
     *
     * @return JsonResponse
     */
    public function getQuestionnaireFields(Bid $bid, AnketaFieldsService $service): JsonResponse
    {
        $fields = $service->getQuestionnaireFields($bid);
        return ApiResponse::success(['fields' => new QuestionnaireFieldsCollection($fields, $bid)]);
    }

    /**
     * @param Bid $bid
     * @param AnketaFieldsService $service
     *
     * @return JsonResponse
     */
    public function getBalancesFields(Bid $bid, AnketaFieldsService $service): JsonResponse
    {
        $fields = $service->getBalancesFields($bid);
        return ApiResponse::success(['fields' => new BalanceFieldsCollection($fields, $bid)]);
    }

}
