<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\Resources\Bid\QuestionnaireDocumentResource;
use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Service\Bid\Documents\Builders\QuestionnaireBuilder;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Kreait\Firebase\Exception\AuthException;

class DocumentsPackageController extends Controller
{
    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     * @throws AuthException
     */
    public function getQuestionnairePackage(Bid $bid): JsonResponse
    {
        $builder = new QuestionnaireBuilder($bid);

        $list = $builder->build()->getAgentCollection();

        $response = [];
        foreach ($list as $collectionName => $collection) {
            $response[$collectionName] = QuestionnaireDocumentResource::collection($collection);
        }

        return ApiResponse::success($response);
    }
}
