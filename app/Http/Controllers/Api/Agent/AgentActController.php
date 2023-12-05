<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Agent;

use App\Http\Resources\AgentAct\ActListResource;
use App\Http\Resources\AgentAct\AgentActResource;
use App\Models\Acts\Act;
use App\Http\ApiResponse;
use App\Enums\AgentActStatusEnum;
use App\Service\Act\ActService;
use App\Service\Act\Documents\AgentPaymentInvoiceDocument;
use App\Service\Agent\PackageOfDocuments\Documents\Catalog\AgentInvoiceDocument;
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
     * @var \App\Repository\Agent\AgentActRepository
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

    /**
     *
     * Скачать подписанный акт
     *
     * @param Act $agentAct
     *
     * @return BinaryFileResponse
     */
    public function downloadSig(Act $agentAct): BinaryFileResponse
    {
        return ApiResponse::download(Storage::disk('local')->path($agentAct->sig_path));
    }

    /**
     *
     * Акт в Base64
     *
     * @param Act $agentAct
     *
     * @return JsonResponse
     * @throws FileNotFoundException
     */
    public function getBase64(Act $agentAct): JsonResponse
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
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function saveSigned(Act $agentAct)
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
     * @param Act $agentAct
     *
     * @return BinaryFileResponse
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     */
    public function downloadPaymentInvoice(Act $agentAct): BinaryFileResponse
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
     * @param Act $agentAct
     *
     * @return BinaryFileResponse
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    public function downloadInvoice(Act $agentAct): BinaryFileResponse
    {
        $invoice = new AgentInvoiceDocument($agentAct);
        if (!$invoice->exists()) {
            $invoice->generate()->save();
        }
        return ApiResponse::download($invoice->getFullPath());
    }
}
