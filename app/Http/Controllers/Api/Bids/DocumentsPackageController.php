<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\Resources\Bid\IssueDocumentResource;
use App\Http\Resources\Bid\OfferDocumentResource;
use App\Http\Resources\Bid\QuestionnaireDocumentResource;
use App\Models\Bids\Bid;
use App\Http\ApiResponse;
use App\Service\Bid\Documents\Builders\IssueBuilder;
use App\Service\Bid\Documents\Builders\OfferBuilder;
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

        $list = $builder->build()->getDocuments();

        $response = [];
        foreach ($list as $collectionName => $collection) {
            $response[$collectionName] = QuestionnaireDocumentResource::collection($collection);
        }

        return ApiResponse::success($response);
    }

    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function getOfferPackage(Bid $bid): JsonResponse
    {
        $builder = new OfferBuilder($bid);

        $list = $builder->build()->getDocuments();

        $response = [];
        foreach ($list as $collectionName => $collection) {
            $response[$collectionName] = OfferDocumentResource::collection($collection);
        }

        return ApiResponse::success($response);
    }

    /**
     * @param Bid $bid
     *
     * @return JsonResponse
     */
    public function getIssuePackage(Bid $bid): JsonResponse
    {
        $builder = new IssueBuilder($bid);

        $list = $builder->build()->getDocuments();

        $response = [];
        foreach ($list as $collectionName => $collection) {
            $response[$collectionName] = IssueDocumentResource::collection($collection);
        }

        return ApiResponse::success($response);
    }
}
