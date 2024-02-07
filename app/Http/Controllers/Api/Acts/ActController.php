<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Acts;

use App\Http\Requests\Acts\UploadDocumentRequest;
use App\Models\Acts\Act;
use App\Repository\Bid\BidStatistic\BidReleasedMonthsStatisticRepository;
use ReflectionException;
use App\Http\ApiResponse;
use App\Service\Act\ActService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Acts\ActListRequest;
use App\Repository\Agent\AgentActRepository;
use App\Http\Resources\AgentAct\ActListResource;
use App\Http\Resources\AgentAct\AgentActResource;
use PhpOffice\PhpWord\Exception\CopyFileException;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;

/**
 * Class AgentActController
 *
 * @package App\Http\Controllers
 */
class ActController extends Controller
{
    /**
     * @var ActService
     */
    protected ActService $agentActService;

    /**
     * @var AgentActRepository
     */
    protected AgentActRepository $agentActRepository;


    /**
     * AgentActController constructor.
     *
     * @param ActService $agentActService
     * @param AgentActRepository $agentActRepository
     */
    public function __construct(ActService $agentActService, AgentActRepository $agentActRepository)
    {
        $this->agentActService = $agentActService;
        $this->agentActRepository = $agentActRepository;
    }

    /**
     * Получить список актов
     *
     * @param ActListRequest $request
     *
     * @return JsonResponse
     */
    public function index(ActListRequest $request): JsonResponse
    {
        $data = $this->agentActRepository->all($request->toArray());

        return ApiResponse::success(ActListResource::make($data));
    }

    /**
     * Получить список месяцев для фильтра
     *
     * @param BidReleasedMonthsStatisticRepository $statistic
     *
     * @return JsonResponse
     */
    public function months(BidReleasedMonthsStatisticRepository $statistic): JsonResponse
    {
        return ApiResponse::success($statistic->getReleasedMonths());
    }

    /**
     * Загрузить акт
     *
     * @param Act                   $agentAct
     * @param UploadDocumentRequest $request
     *
     * @return JsonResponse
     */
    public function upload(Act $agentAct, UploadDocumentRequest $request): JsonResponse
    {
        $agentAct = $this->agentActService->upload($agentAct, $request->files);
        return ApiResponse::success(AgentActResource::make($agentAct));
    }

    /**
     * Генерировать акт заново
     *
     * @param Act $agentAct
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function generate(Act $agentAct): JsonResponse
    {
        $agentAct = $this->agentActService->updateAct($agentAct);
        return ApiResponse::success(AgentActResource::make($agentAct));
    }

    /**
     * @param Act $agentAct
     *
     * @return BinaryFileResponse
     * @throws ClassNotFoundException
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     * @throws ReflectionException
     */
    public function download(Act $agentAct): BinaryFileResponse
    {
        $file = $this->agentActService->getFile($agentAct);
        return ApiResponse::download(Storage::disk('local')->path($file->path));
    }

    /**
     * Изменить статус акта
     *
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function toggleAccepted(Act $agentAct): JsonResponse
    {
        $agentAct = $this->agentActService->toggleAccepted($agentAct);
        return ApiResponse::success(AgentActResource::make($agentAct));
    }

    /**
     * Изменить статус оплаты акта
     *
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function togglePaid(Act $agentAct): JsonResponse
    {
        $agentAct = $this->agentActService->togglePaid($agentAct);
        return ApiResponse::success(AgentActResource::make($agentAct));
    }

    /**
     * Получить статистику акта
     *
     * @param ActListRequest $request
     *
     * @return JsonResponse
     */
    public function statistic(ActListRequest $request): JsonResponse
    {
        $statistic = $this->agentActRepository->statistic($request->toArray());

        return ApiResponse::success($statistic);
    }
}
