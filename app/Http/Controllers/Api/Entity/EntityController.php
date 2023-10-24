<?php

namespace App\Http\Controllers\Api\Entity;

use App\Http\ApiResponse;
use App\Http\Requests\Entity\InnRequest;
use App\Source\Tagim\TagimSource;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Service\Entity\EntityService;
use App\Source\DigitalFaceService\DigitalFaceService;

/**
 *
 */
class EntityController extends Controller
{

    /**
     * Create a new EntityController instance.
     *
     * @param EntityService $entityService
     * @param DigitalFaceService $digitalFaceService
     */
    public function __construct(
        private EntityService      $entityService,
        private DigitalFaceService $digitalFaceService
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

        // TODO при переходе на работу с ЦП убрать
        if (config('services.work_df')) {
            $info = $this->digitalFaceService->getShortInfoByEntity($request->inn);
        }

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
