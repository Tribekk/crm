<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Acts;

use App\Helpers\Helper;
use App\Http\ApiResponse;
use App\Models\Act;
use App\Models\User;
use ClassTransformer\Exceptions\ClassNotFoundException;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\Request;
use App\Enums\TaxSystemEnum;
use App\Enums\AgentActTagsEnum;
use App\Enums\AgentActStatusEnum;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\ActivityEvents\ActEvent;
use App\Service\Act\ActService;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Acts\ActListRequest;
use App\Repository\Agent\AgentActRepository;
use App\Http\Requests\Acts\CreateActRequest;
use App\Http\Requests\Acts\ActGenerateRequest;
use App\Http\Resources\Act\ActListResource;
use App\Http\Resources\Act\AgentActResource;
use PhpOffice\PhpSpreadsheet\Writer\Exception;
use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;
use ReflectionException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Service\Documents\Agents\Catalog\AgentInvoiceDocument;
use Modules\Telegram\Logger\Template\BusinessNotificationTemplate;
use App\Service\Documents\Agents\Catalog\AgentPaymentInvoiceDocument;
use function now;
use function auth;
use function request;
use function response;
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
     * @param AgentActService $agentActService
     * @param AgentActRepository $agentActRepository
     */
    public function __construct(AgentActService $agentActService, AgentActRepository $agentActRepository)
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
        return ApiResponse::notFound('Акт не обнаружен на диске');
    }

    /**
     * Сохранить подписанный акт
     *
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function saveSigned(Act $agentAct): JsonResponse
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
     * Обновить Акт
     *
     * @param Act $agentAct
     *
     * @return JsonResponse
     * @throws BankSignerNotFoundException
     * @throws Exception
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function refreshDocuments(Act $agentAct): JsonResponse
    {
        $agentAct->addEventLogs('refresh-act');

        $this->agentActService->updatePaymentInvoice($agentAct);
        if ($agentAct->agent->taxation_system === TaxSystemEnum::OSN) {
            $this->agentActService->updateInvoice($agentAct);
        }

        return ApiResponse::success(
            new AgentActResource($this->agentActService->updateAct($agentAct))
        );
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
     * Обновить Акт
     *
     * @param Act $agentAct
     *
     * @return JsonResponse
     * @throws Exception
     */
    public function refreshInvoiceDocuments(Act $agentAct): JsonResponse
    {
        $this->agentActService->updateInvoice($agentAct);

        AgentActEvent::generateInvoiceEvent($agentAct, auth()->user());

        return ApiResponse::success(new AgentActResource($agentAct));
    }

    /**
     * @param Act $agentAct
     *
     * @return JsonResponse
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     */
    public function refreshPaymentInvoice(Act $agentAct): JsonResponse
    {
        $agentAct->addEventLogs('refresh-payment-invoice');
        $this->agentActService->updatePaymentInvoice($agentAct);

        AgentActEvent::generatePaymentInvoiceEvent($agentAct, auth()->user());

        return ApiResponse::success(new AgentActResource($agentAct));
    }

    /**
     * Генерация актов
     *
     * @param ActGenerateRequest $request
     *
     * @return JsonResponse
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function generate(ActGenerateRequest $request)
    {
        AgentActEvent::generateAllEvent($request->toArray());
        activity()->disableLogging();

        $this->agentActService->generateAll($request->start, $request->end);

        return ApiResponse::success();
    }

    /**
     * @return JsonResponse
     * @throws CopyFileException
     * @throws CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function generateByFilter(): JsonResponse
    {
        AgentActEvent::generateAllEvent(request()->toArray());
        BusinessNotificationTemplate::handle('Генерация актов за ' . request()->month . ' ' . request()->year, true);
        activity()->disableLogging();
        $this->agentActService->generateByFilter(request()->toArray());
        return ApiResponse::success();
    }

    /**
     * Скрытие актов за указанный месяц от агентов
     *
     * @return JsonResponse
     */
    public function hideMonthFromAgents(): JsonResponse
    {
        AgentActEvent::hideMonthEvent(request()->toArray());
        activity()->disableLogging();
        BusinessNotificationTemplate::handle((request()->hidden ? 'Скрыты' : 'Открыты') . ' акты за ' . request()->month . ' ' . request()->year, true);
        $this->agentActService->hideMonthFromAgents(request()->toArray());
        return ApiResponse::success();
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
     * @throws Exception
     */
    public function downloadInvoice(Act $agentAct): BinaryFileResponse
    {
        $invoice = new AgentInvoiceDocument($agentAct);
        if (!$invoice->exists()) {
            $invoice->generate()->save();
        }
        return ApiResponse::download($invoice->getFullPath());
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
     * Загрузка счета агента вручную
     *
     * @param Request $request
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function uploadPaymentInvoice(Request $request, Act $agentAct): JsonResponse
    {
        AgentActEvent::uploadPaymentInvoiceEvent($agentAct, auth()->user());
        $this->agentActService->uploadPaymentInvoice($agentAct, $request->file('payment_invoice'));

        return ApiResponse::success(['success' => true]);
    }

    /**
     * Загрузка счета-фактуры агента вручную
     *
     * @param Request $request
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function uploadInvoice(Request $request, Act $agentAct): JsonResponse
    {
        AgentActEvent::uploadInvoiceEvent($agentAct, auth()->user());
        $this->agentActService->uploadInvoice($agentAct, $request->file('invoice'));

        return ApiResponse::success(['success' => true]);
    }

    /**
     * Изменение КВ по акту
     *
     * @param Request $request
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function updateCommission(Act $agentAct, Request $request): JsonResponse
    {
        $agentAct->applyTag(AgentActTagsEnum::CHANGE_SUM());
        $agentAct->addEventLogs('change-act-commission');
        $agentAct->commission = Helper::toFloat($request->input('commission'));

        return ApiResponse::success(['success' => $agentAct->save()]);
    }

    /**
     * Изменение кол-ва заявок для акта
     *
     * @param Request $request
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function updateBidCount(Act $agentAct, Request $request): JsonResponse
    {
        $agentAct->applyTag(AgentActTagsEnum::CHANGE_BID_SUM());
        $agentAct->addEventLogs('change-act-bid-count');
        $agentAct->count = Helper::toFloat($request->input('count'));
        return ApiResponse::success(['success' => $agentAct->save()]);
    }

    /**
     * Изменение суммы заявок для акта
     *
     * @param Request $request
     * @param Act $agentAct
     *
     * @return JsonResponse
     */
    public function updateBidSum(Act $agentAct, Request $request): JsonResponse
    {
        $agentAct->applyTag(AgentActTagsEnum::CHANGE_BID_COUNT());
        $agentAct->addEventLogs('change-act-bid-sum');
        $agentAct->sum = Helper::toFloat($request->input('sum'));
        return ApiResponse::success(['success' => $agentAct->save()]);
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

    /**
     * @param CreateActRequest $request
     * @param AgentActService $service
     *
     * @return JsonResponse
     */
    public function createAct(CreateActRequest $request, AgentActService $service): JsonResponse
    {
        $act = $service->createAct($request->agentUser, $request->toCreateActDTO());
        $act->addEventLogs('upload-act');

        return ApiResponse::success(['act_id' => $act->id]);
    }

}
