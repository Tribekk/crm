<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Agent;

use App\Http\Resources\AgentAct\ActListResource;
use App\Http\Resources\AgentAct\AgentActResource;
use App\Models\Acts\Act;
use App\Http\ApiResponse;
use App\Enums\AgentActStatusEnum;
use App\Service\Act\ActService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Acts\ActListRequest;
use PhpOffice\PhpWord\Exception\Exception;
use App\Repository\Agent\AgentActRepository;
use PhpOffice\PhpWord\Exception\CopyFileException;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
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
     * @param Act $agentAct
     *
     * @return BinaryFileResponse
     * @throws ClassNotFoundException
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws Exception
     * @throws \ReflectionException
     */
    public function download(Act $agentAct): BinaryFileResponse
    {
        $path = $this->agentActService->get($agentAct);
        return ApiResponse::download(Storage::disk('local')->path($path), File::basename($path));
    }
}
