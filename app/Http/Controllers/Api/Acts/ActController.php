<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Acts;

use App\Models\User;
use App\Helpers\Helper;
use App\Models\Acts\Act;
use ReflectionException;
use App\Http\ApiResponse;
use Illuminate\Http\Request;
use App\Enums\TaxSystemEnum;
use App\Service\Act\ActService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Acts\ActListRequest;
use App\Repository\Agent\AgentActRepository;
use App\Http\Requests\Acts\CreateActRequest;
use App\Http\Requests\Acts\ActGenerateRequest;
use PhpOffice\PhpSpreadsheet\Writer\Exception;
use App\Http\Resources\AgentAct\ActListResource;
use App\Http\Resources\AgentAct\AgentActResource;
use PhpOffice\PhpWord\Exception\CopyFileException;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;

use function auth;
use function request;
use function activity;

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
        $path = $this->agentActService->get($agentAct);

        return ApiResponse::download(Storage::disk('local')->path($path), File::basename($path));
    }

    /**
     * Обновить Акт
     *
     * @param Act $agentAct
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function refreshActDocuments(Act $agentAct): JsonResponse
    {
        $agentAct->addEventLogs('refresh-act');

        return ApiResponse::success(
            new AgentActResource($this->agentActService->updateAct($agentAct, true))
        );
    }

    /**
     * Генерация актов
     *
     * @param ActGenerateRequest $request
     *
     * @return JsonResponse
     * @throws ClassNotFoundException
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws ReflectionException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function generate(ActGenerateRequest $request)
    {
        activity()->disableLogging();
        $this->agentActService->generateAll($request->start, $request->end);
        return ApiResponse::success();
    }

    /**
     * Загрузка акта агента вручную
     *
     * @param Request $request
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function uploadAct(Request $request, Act $agentAct): JsonResponse
    {
        $agentAct->addEventLogs('upload-act');
        $this->agentActService->uploadAct($agentAct, $request->file('act'));

        return ApiResponse::success(['success' => true]);
    }

    /**
     * Изменить статус оплаты акта
     *
     * @param Request $request
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function updatePaid(Act $agentAct, Request $request): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        if (!$user->can('updatePaidStatus', $agentAct)) {
            return ApiResponse::badRequest(message: 'Акт еще не подписан агентом');
        }
        $agentAct->addEventLogs('payment-status-act');

        return ApiResponse::success($this->agentActService->paid($agentAct, $request->is_paid));
    }
}
