<?php

namespace App\Http\Controllers\Main;

use App\Exceptions\DocumentNotDefined;
use App\Http\ApiResponse;
use App\Models\AgentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;
use App\Service\Agent\AgentDocumentService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Class AgentDocumentsController
 *
 * @package App\Http\Controllers
 */
class AgentDocumentController extends Controller
{
    /**
     * AgentDocumentsController constructor.
     *
     * @param \App\Service\Agent\AgentDocumentService $agentDocumentService
     */
    public function __construct(
        private AgentDocumentService $agentDocumentService
    )
    {
    }

    /**
     * Получить список документов Агента (пакет документов)
     *
     * @param AgentUser $agent
     *
     * @return JsonResponse
     * @throws \Exception
     */
    public function index(AgentUser $agent)
    {
        return ApiResponse::success($this->agentDocumentService->package($agent));
    }

    /**
     * Сгенерировать документ
     *
     * @param AgentUser $agent
     *
     * @return JsonResponse
     * @throws DocumentNotDefined
     */
    public function generate(AgentUser $agent): JsonResponse
    {
        $this->agentDocumentService->generate($agent, request()->input('document'));

        return ApiResponse::success();
    }

    /**
     * Загрузка документа агента
     *
     * @param Request $request
     * @param AgentUser $agent
     *
     * @return JsonResponse
     */
    public function upload(AgentUser $agent, Request $request): JsonResponse
    {
        $result = $this->agentDocumentService->upload($agent, $request->file('file'), $request->filename);

        return ApiResponse::success($result);
    }

    /**
     * Скачать документ
     *
     * @param AgentUser $agent
     *
     * @return BinaryFileResponse
     * @throws DocumentNotDefined
     */
    public function download(AgentUser $agent): BinaryFileResponse
    {
        $signed = request()->signed !== null;
        $document = $this->agentDocumentService->getDocument($agent, request()->input('document'));
        
        return Response::download($document->get(['signed' => $signed]), $document->getFileName());
    }
}
