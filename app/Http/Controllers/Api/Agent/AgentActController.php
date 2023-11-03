<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Agent;

use App\Http\ApiResponse;
use App\Models\AgentAct;
use App\Enums\AgentActStatusEnum;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Service\Agent\AgentActService;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Acts\ActListRequest;
use App\Repository\Agent\AgentActRepository;
use App\Http\Resources\AgentAct\ActListResource;
use App\Http\Resources\AgentAct\AgentActResource;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use PhpOffice\PhpWord\Exception\Exception;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Service\Documents\Agents\Catalog\AgentInvoiceDocument;
use App\Service\Documents\Agents\Catalog\AgentPaymentInvoiceDocument;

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
     * @var \App\Service\Agent\AgentActService
     */
    protected AgentActService $agentActService;

    /**
     * @var \App\Repository\Agent\AgentActRepository
     */
    protected AgentActRepository $agentActRepository;


    /**
     * AgentActController constructor.
     *
     * @param \App\Service\Agent\AgentActService $agentActService
     * @param \App\Repository\Agent\AgentActRepository $agentActRepository
     */
    public function __construct(AgentActService $agentActService, AgentActRepository $agentActRepository)
    {
        $this->agentActService = $agentActService;
        $this->agentActRepository = $agentActRepository;
    }

    /**
     * Получить список актов
     *
     * @param \App\Http\Requests\Acts\ActListRequest $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(ActListRequest $request): JsonResponse
    {
        $data = $this->agentActRepository->allByAgent($request->toArray());

        return ApiResponse::success(ActListResource::make($data));
    }

    /**
     * @param AgentAct $agentAct
     *
     * @return BinaryFileResponse
     * @throws ClassNotFoundException
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws Exception
     * @throws \ReflectionException
     */
    public function download(AgentAct $agentAct): BinaryFileResponse
    {
        $path = $this->agentActService->get($agentAct);
        return ApiResponse::download(Storage::disk('local')->path($path), File::basename($path));
    }

    /**
     *
     * Скачать подписанный акт
     *
     * @param AgentAct $agentAct
     *
     * @return BinaryFileResponse
     */
    public function downloadSig(AgentAct $agentAct): BinaryFileResponse
    {
        return ApiResponse::download(Storage::disk('local')->path($agentAct->sig_path));
    }

    /**
     *
     * Акт в Base64
     *
     * @param AgentAct $agentAct
     *
     * @return JsonResponse
     * @throws FileNotFoundException
     */
    public function getBase64(AgentAct $agentAct): JsonResponse
    {
        if ($agentAct->notSigned() && $agentAct->fileExists()) {
            return ApiResponse::success([
                'success' => true,
                'base64' => base64_encode($agentAct->getContent()),
            ]);
        }

        if ($agentAct->sigFileExists()) {
            return ApiResponse::success([
                'success' => true,
                'base64' => base64_encode($agentAct->getSigContent()),
            ]);
        }
        return ApiResponse::success([
            'success' => false,
            'message' => 'Акт не обнаружен на диске',
        ]);
    }

    /**
     * Сохранить подписанный акт
     *
     * @param AgentAct $agentAct
     *
     * @return JsonResponse
     */
    public function saveSigned(AgentAct $agentAct)
    {
        $this->agentActService->saveSignature($agentAct, base64_decode(request()->signature));
        $agentAct->sig_path = $agentAct->path . '.sig';
        $certificates = (array)$agentAct->certificates;
        $certificates[request()->type] = request()->certificate;
        $agentAct->certificates = $certificates;

        # phpstorm ругается, если не делать каст в int
        $flag = (int)AgentActStatusEnum::STATUS_NOT_SIGNED()->getValue();
        if (request()->type === 'agent') {
            $agentAct->addEventLogs('signing-of-act-by-agent');
            $flag = (int)AgentActStatusEnum::STATUS_SIGNED_ONLY_AGENT()->getValue();
        }
        if (request()->type === 'bank') {
            $agentAct->addEventLogs('signing-of-act-by-admin');
            $flag = (int)AgentActStatusEnum::STATUS_SIGNED_ONLY_BANK()->getValue();
        }
        # Битовая операция ИЛИ
        $agentAct->sig_flag = $agentAct->sig_flag | $flag;

        // Валидность акта
        //        $confirmed = $agentAct->confirmed;
        //        $confirmed[request()->type] = [
        //            # TODO: перенести вызов EcpHelper::signedFileCanBeTrusted
        //            'valid' => true,
        //            'date' => date('Y-m-d H:i:s'),
        //        ];
        //        $agentAct->confirmed = $confirmed;

        $agentAct->save();

        return ApiResponse::success(
            [
                'success' => true,
                'act' => (new AgentActResource($agentAct)),
            ]
        );
    }

    /**
     * Сформировать и скачать счет
     *
     * @param AgentAct $agentAct
     *
     * @return BinaryFileResponse
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     */
    public function downloadPaymentInvoice(AgentAct $agentAct): BinaryFileResponse
    {
        $paymentInvoice = new AgentPaymentInvoiceDocument($agentAct);
        if (!$paymentInvoice->exists()) {
            $paymentInvoice->generate()->save();
        }
        return ApiResponse::download($paymentInvoice->getFullPath());
    }

    /**
     * Сформировать и скачать счет-фактуру
     *
     * @param AgentAct $agentAct
     *
     * @return BinaryFileResponse
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    public function downloadInvoice(AgentAct $agentAct): BinaryFileResponse
    {
        $invoice = new AgentInvoiceDocument($agentAct);
        if (!$invoice->exists()) {
            $invoice->generate()->save();
        }
        return ApiResponse::download($invoice->getFullPath());
    }
}
