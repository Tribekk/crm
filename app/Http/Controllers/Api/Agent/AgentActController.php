<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Agent;

use App\Http\Requests\Agent\Act\UploadDocumentRequest;
use App\Http\Resources\AgentAct\ActListResource;
use App\Http\Resources\AgentAct\AgentActResource;
use App\Models\Acts\Act;
use App\Http\ApiResponse;
use App\Service\Act\ActService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Acts\ActListRequest;
use PhpOffice\PhpWord\Exception\Exception;
use App\Repository\Agent\AgentActRepository;
use PhpOffice\PhpWord\Exception\CopyFileException;
use ClassTransformer\Exceptions\ClassNotFoundException;
use ReflectionException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;

use function request;
use function response;

/**
 * Class AgentActController
 *
 * @package App\Http\Controllers
 */
class AgentActController extends Controller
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
        $data = $this->agentActRepository->allByAgent($request->toArray());
        return ApiResponse::success(ActListResource::make($data));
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
     * @throws Exception
     * @throws ReflectionException
     */
    public function download(Act $agentAct): BinaryFileResponse
    {
        $file = $this->agentActService->getFile($agentAct);
        return ApiResponse::download(Storage::disk('local')->path($file->path));
    }
}
