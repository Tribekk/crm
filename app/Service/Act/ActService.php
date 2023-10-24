<?php

namespace App\Service\Act;

use Carbon\Carbon;
use App\Models\Act;
use App\Models\AgentUser;
use App\Enums\AgentStatusEnum;
use App\Enums\AgentActTagsEnum;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use App\Service\Agent\Acts\Creator;
use Illuminate\Support\Facades\File;
use App\Service\Agent\Acts\DTO\ActDTO;
use App\Repository\Agent\DTO\CreateActDTO;
use App\Service\Agent\Acts\AgentDataSource;
use Illuminate\Support\Facades\Storage;
use App\Service\Agent\Acts\DTO\StatisticsDTO;
use App\Service\Documents\Agents\Catalog\AgentActDocument;
use App\Service\Documents\Agents\Catalog\AgentInvoiceDocument;
use App\Service\Documents\Agents\Catalog\AgentPaymentInvoiceDocument;

use function sprintf;

/**
 * Class ActService
 *
 * @package App\Service\Agent
 */
class ActService
{
    /**
     * Имя документа
     */
    protected const FILE_NAME = 'Акт_%s';

    /**
     * Список банков, заявки которых исключаются из актов (на основе настройки банков bank_config.exclude_from_agent_acts)
     * @var ?array
     */
    protected ?array $excludedBankList = null;

    /**
     * @param \App\Models\Act $agentAct
     *
     * @return string
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     * @throws \ReflectionException
     */
    public function get(Act $agentAct): string
    {
        return !empty($agentAct->path) ? $agentAct->path : $this->updateAct($agentAct)->path;
    }

    /**
     * @param \App\Models\Act $agentAct
     * @param bool                 $withManual - обновить, если акт был загружен вручную
     *
     * @return \App\Models\Act
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     */
    public function updateAct(Act $agentAct, bool $withManual = false): Act
    {
        return Creator::init()->createForDataSource(
            AgentDataSource::for($agentAct->agent)
                ->forMonth($agentAct->date)
                ->forTarget($agentAct->agreement_target),
            $withManual
        );
    }

    /**
     * @param \App\Models\Act $agentAct
     *
     * @return \App\Service\Documents\Agents\Catalog\AgentPaymentInvoiceDocument
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     */
    public function updatePaymentInvoice(Act $agentAct): AgentPaymentInvoiceDocument
    {
        $paymentInvoice = new AgentPaymentInvoiceDocument($agentAct);
        return $paymentInvoice->generate()->save();
    }

    /**
     * @param \App\Models\Act $agentAct
     *
     * @return \App\Service\Documents\Agents\Catalog\AgentInvoiceDocument
     * @throws \PhpOffice\PhpSpreadsheet\Writer\Exception
     */
    public function updateInvoice(Act $agentAct): AgentInvoiceDocument
    {
        $invoice = new AgentInvoiceDocument($agentAct);
        return $invoice->generate()->save();
    }

    /**
     * @param array $data
     *
     * @return void
     *
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     * @throws \ReflectionException
     */
    public function generateByFilter(array $data): void
    {
        $query = AgentUser::query()
            ->leftJoin('users', 'users.id', '=', 'agent_users.user_id')
            ->where('agent_users.status', '=', AgentStatusEnum::ACTIVE())
            ->where('users.is_blocked', '=', false)
            ->select('agent_users.*');

        $agents = $query->get();

        foreach ($agents as $agent) {
            Creator::init()->createForAgent($agent, Carbon::create($data['year'], $data['month']), $data['withManual']);
        }
    }

    /**
     * @param array $data
     *
     * @return int
     */
    public function hideMonthFromAgents(array $data): int
    {
        return Act::query()
            ->whereMonth('date', $data['month'])
            ->whereYear('date', $data['year'])
            ->update(['hidden_for_agent' => $data['hidden']]);
    }

    /**
     * Генерировать все акты за выбранный период
     *
     * @param null|string $dateStart
     * @param null|string $dateEnd
     * @param array       $ids
     *
     * @return void
     * @throws \ClassTransformer\Exceptions\ClassNotFoundException
     * @throws \PhpOffice\PhpWord\Exception\CopyFileException
     * @throws \PhpOffice\PhpWord\Exception\CreateTemporaryFileException
     * @throws \PhpOffice\PhpWord\Exception\Exception
     * @throws \ReflectionException
     */
    public function generateAll(string $dateStart = null, string $dateEnd = null, array $ids = []): void
    {
        $query = AgentUser::query()
            ->leftJoin('users', 'users.id', '=', 'agent_users.user_id')
            ->where('agent_users.status', '=', AgentStatusEnum::ACTIVE())
            ->where('users.is_blocked', '=', false)
            ->select('agent_users.*');

        if (!empty($ids)) {
            $query->whereIn('agent_users.id', $ids);
        }
        $agents = $query->get();

        $start = Carbon::parse($dateStart ?? date('Y-m-01'));
        $end = $dateEnd ? Carbon::parse($dateEnd) : now();

        while ($start->lte($end)) {
            $date = $start->format('Y-m-d');
            foreach ($agents as $agent) {
                Creator::init()->createForAgent($agent, $date);
            }

            $start->addMonth();
        }

    }

    /**
     * @param \App\Models\Act $agentAct
     * @param mixed                $file
     *
     * @return false|string
     */
    public function uploadAct(Act $agentAct, UploadedFile $file): bool|string
    {
        $agentAct->applyTag(AgentActTagsEnum::UPLOAD_ACT())->save();
        return $file->storeAs(File::dirname($agentAct->path), File::basename($agentAct->path), 'local');
    }

    /**
     * @param \App\Models\Act $agentAct
     * @param mixed                $file
     *
     * @return false|string
     */
    public function uploadPaymentInvoice(Act $agentAct, UploadedFile $file): bool|string
    {
        $agentAct->applyTag(AgentActTagsEnum::UPLOAD_PAYMENT_INVOICE())->save();
        $paymentInvoice = new AgentPaymentInvoiceDocument($agentAct);
        return $file->storeAs(File::dirname($paymentInvoice->getPath()), $paymentInvoice->getFileName(), 'local');
    }

    /**
     * @param \App\Models\Act $agentAct
     * @param mixed                $file
     *
     * @return false|string
     */
    public function uploadInvoice(Act $agentAct, UploadedFile $file): bool|string
    {
        $agentAct->applyTag(AgentActTagsEnum::UPLOAD_INVOICE())->save();
        $invoice = new AgentInvoiceDocument($agentAct);
        return $file->storeAs(File::dirname($invoice->getPath()), $invoice->getFileName(), 'local');
    }

    /**
     * @param \App\Models\Act $agentAct
     * @param mixed                $content
     *
     * @return bool
     */
    public function saveSignature(Act $agentAct, mixed $content): bool
    {
        $sigPath = $agentAct->path . '.sig';
        return Storage::disk('local')->put($sigPath, $content);
    }

    /**
     *
     * Поменять статус оплаты акта
     *
     * @param \App\Models\Act $agentAct
     * @param bool                 $isPaid
     *
     * @return \App\Models\Act
     */
    public function paid(Act $agentAct, bool $isPaid = true): Act
    {
        $agentAct->is_paid = $isPaid;
        $agentAct->paid_at = now();
        $agentAct->save();
        return $agentAct;
    }

    /**
     * @param \App\Models\AgentUser                  $agent
     * @param \App\Repository\Agent\DTO\CreateActDTO $dto
     *
     * @return \App\Models\Act
     */
    public function createAct(AgentUser $agent, CreateActDTO $dto): Act
    {
        $actDTO = new ActDTO();
        $actDTO->from = Carbon::createFromDate($dto->year, $dto->month, 1)->startOfMonth();
        $actDTO->to = $actDTO->from->clone()->endOfMonth();
        $actDTO->statistics = new StatisticsDTO();
        $actDTO->bids = new Collection();
        $actDTO->agreementTarget = $dto->agreement_target;

        # Своего рода хак. Документ создаем, не для генерации, а для того чтобы сгенерить валидное имя файла
        $actDocument = new AgentActDocument($agent, $actDTO);
        $path = $actDocument->getPath();

        $dto->actFile->storeAs(File::dirname($path), File::basename($path));

        $agentAct = new Act();
        $agentAct->agent_id = $agent->id;
        $agentAct->date = $actDTO->from;
        $agentAct->path = $path;
        $agentAct->sum = $dto->sum;
        $agentAct->count = $dto->count;
        $agentAct->commission = $dto->commission;
        $agentAct->agreement_target = $dto->agreement_target;
        $agentAct->applyTag(AgentActTagsEnum::UPLOAD_ACT());
        $agentAct->save();

        return $agentAct;
    }

}
