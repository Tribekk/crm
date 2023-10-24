<?php

namespace App\Http\Controllers\Api\Bids;

use App\Http\ApiResponse;
use App\Http\Requests\Bid\PurchaseRequest;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Service\Purchase\PurchaseService;


/**
 * Class PurchaseController
 *
 * @package App\Http\Controllers
 */
class PurchaseController extends Controller
{
    /**
     * Create a new PurchaseController instance.
     *
     * @param PurchaseService $purchaseService
     */
    public function __construct(
        private PurchaseService $purchaseService
    )
    {
    }

    /**
     * Получить информацию по закупке
     *
     * @param PurchaseRequest $request
     *
     * @return JsonResponse
     */
    public function getPurchase(PurchaseRequest $request): JsonResponse
    {
        $info = $this->purchaseService->getPurchase($request->purchase);
        if (!isset($info->purchase)) {
            return ApiResponse::notFound('Не удалось получить информацию о закупке');
        }
        return ApiResponse::success($info);
    }
}
