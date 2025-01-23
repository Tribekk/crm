<?php

namespace App\Http\Controllers\Api;

use App\Http\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\InnRequest;
use App\Service\Entity\EntityService;
use App\Source\Tagim\TagimSource;
use Illuminate\Http\JsonResponse;

/**
 *
 */
class EntityController extends Controller
{

    /**
     * Create a new EntityController instance.
     *
     * @param EntityService $entityService
     */
    public function __construct(
        private readonly EntityService $entityService
    )
    {
    }

    /**
     *  Метод для получения базовой информации о клиенте при регистрации
     *
     * @param InnRequest $request
     *
     * @return JsonResponse
     */
    public function getEntityShortInfo(InnRequest $request): JsonResponse
    {
        $info = null;
        if (!$info) {
            $info = $this->entityService->getShortInfoByEntity($request->inn);
        }
        if (!$info) {
            return ApiResponse::notFound('Не удалось получить информацию о клиенте');
        }
        return ApiResponse::success($info);
    }

    /**
     *  Метод для получения данных банка по БИК
     *
     * @return JsonResponse
     */
    public function getBankInformationByBik(): JsonResponse
    {
        $data = TagimSource::getBankInfoByBIK(request()->bik);
        return ApiResponse::response($data->status, $data->data ?? null);
    }

}
