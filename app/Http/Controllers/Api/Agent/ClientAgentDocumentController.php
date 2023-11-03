<?php

namespace App\Http\Controllers\Main\Agent;

use App\Http\ApiResponse;
use App\Helpers\EcpHelper;
use Illuminate\Http\Request;
use App\Enums\AgentStatusEnum;
use Illuminate\Http\JsonResponse;
use App\Service\Agent\AgentService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Service\Agent\AgentDocumentService;
use App\Http\Resources\Agent\AgentResources;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Modules\Telegram\Logger\Template\AgentWaitingActivateTgTemplate;

/**
 * Class AgentDocumentsController
 *
 * @package App\Http\Controllers\Auth
 */
class ClientAgentDocumentController extends Controller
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
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function index(Request $request): JsonResponse
    {
        return ApiResponse::success($this->agentDocumentService->package($request->user()->agent));
    }

    /**
     * Сгенерировать документ
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \App\Exceptions\DocumentNotDefined
     */
    public function generate(Request $request): JsonResponse
    {
        $document = $this->agentDocumentService->getDocument($request->user()->agent, $request->input('document'));
        if (Storage::disk('local')->exists($document->getPath() . '.sig')) {
            return ApiResponse::badRequest([$request->input('document') => 'Не возможно обновить подписанный документ']);
        }
        $document->generate()
            ->save();

        return ApiResponse::success([
            'path' => $document->getFullPath(),
            'fileName' => $document->getFileName(),
            'uploaded' => true,
        ]);
    }

    /**
     * Загрузка документа агента
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \App\Exceptions\DocumentNotDefined
     */
    public function upload(Request $request): JsonResponse
    {
        $result = $this
            ->agentDocumentService
            ->upload(
                $request->user()->agent,
                $request->file('file'),
                $request->input('filename')
            );

        return ApiResponse::success($result);
    }

    /**
     * Скачать документ
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     * @throws \App\Exceptions\DocumentNotDefined
     */
    public function download(Request $request): BinaryFileResponse
    {
        $signed = $request->input('signed') !== null;
        $document = $this->agentDocumentService->getDocument($request->user()->agent, $request->input('document'));

        return ApiResponse::download($document->get(['signed' => $signed]), $document->getFileName() . ($signed ? '.sig' : ''));
    }

    /**
     * Кодировать документы агента (перед подписанием)
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function code(Request $request): JsonResponse
    {
        $documents = EcpHelper::codeDocuments($this->agentDocumentService->package($request->user()->agent)->onlyNotSign()->toCollect());

        return ApiResponse::success($documents);
    }

    /**
     * Сохранить подписанные документы
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Service\Agent\AgentService $agentService
     *
     * @return \Illuminate\Http\JsonResponse
     * @throws \Exception
     */
    public function saveSignedDocuments(Request $request, AgentService $agentService): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $agent = $user->agent;

        $this->agentDocumentService->saveSignedDocuments($request->input('signedDocuments'), $request->input('certificate'));
        if ($agent->status !== AgentStatusEnum::ACTIVE) {
            $agentService->updateStatus($agent, AgentStatusEnum::WAITING());
            AgentWaitingActivateTgTemplate::handle($user);
        }

        return ApiResponse::success(AgentResources::make($agent));
    }

}
