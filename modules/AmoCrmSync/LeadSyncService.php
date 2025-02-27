<?php

namespace Modules\AmoCrmSync;

use App\Crm\Enums\ActiveClientState;
use App\Crm\Enums\AmoCrmMapper;
use App\Crm\Enums\BoardType;
use App\Crm\Enums\DealClientType;
use App\Crm\Enums\DealCustomerType;
use App\Crm\Enums\DealSourceChannel;
use App\Crm\Enums\DealSourceType;
use App\Crm\Models\CrmBoard;
use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealCommission;
use App\Enums\UserTypeEnum;
use App\Helper\FormatterHelper;
use App\Models\Department;
use App\Models\User;
use App\Source\AmoCrm\AmoCrmSource;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Modules\AmoCrmSync\Dto\LeadDto;
use Modules\AmoCrmSync\Helper\AmoCrmSyncHelper;
use Ramsey\Uuid\Uuid;

/**
 * Class LeadSyncService
 *
 * @package Modules\AmoCrmSync
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class LeadSyncService
{
    private AmoCrmSource $source;

    public function __construct(private readonly Carbon $from, private readonly Carbon $to)
    {
        $this->source = new AmoCrmSource();
    }

    /**
     * @return void
     * @throws Exception
     */
    public function start(): void
    {
        // Log::channel('lead-sync')->info('----------------------------------------------------------');
        // Log::channel('lead-sync')->info('-----------------------S-T-A-R-T--------------------------');
        // Log::channel('lead-sync')->info('----------------------------------------------------------');

        $page = 1;
        do {
            $response = $this->source->getLeads([
                'filter' => ['created_at' => ['from' => $this->from->timestamp, 'to' => $this->to->timestamp]],
                'order' => ['created_at' => ['desc']],
                'page' => $page
            ]);
            $leads = collect($response->_embedded->leads ?? []);
            Log::channel('lead-sync')->info('Запрос лидов с '
                . $this->from->format('d.m.Y')
                . ' по ' . $this->to->format('d.m.Y')
                . ', страница ' . $page . ': '
                . $leads->count()
            );
            $this->parseLeads(collect($response->_embedded->leads ?? []));
            $page += 1;
            sleep(5);
        } while ($leads->isNotEmpty());
    }

    /**
     * @param Collection $leads
     *
     * @return void
     * @throws Exception
     */
    private function parseLeads(Collection $leads): void
    {
        foreach ($leads as $lead) {
            $dto = $this->toLeadDto($lead);
            if (is_null($dto)) {
                continue;
            }

            /** @var CrmDeal $deal */
            $deal = CrmDeal::where('amo_crm_id', $dto->amo_crm_id)->first();
            if (!$deal) {
                $deal = new CrmDeal();
                $deal->customer_type = $dto->customer_type;
            } elseif ($this->isEqual($deal, $dto)) {
//                LeadCommentSyncJob::dispatch($dto);
//                LeadTaskSyncJob::dispatch($dto);
                (new LeadCommentSyncService($dto->amo_crm_id))->start();
                (new LeadTaskSyncService($dto->amo_crm_id))->start();
                continue;
            }

            $deal->company_id = $dto->company_id;
            if ($deal->customer_type === DealCustomerType::CLIENT->value) {
                $deal->customer_id = $dto->customer_id;
            }

            $deal->board_id = $dto->board_id;
            $deal->title = $dto->title;
            $deal->responsible_user_id = $dto->responsible_user_id;
            $deal->creator_user_id = $dto->creator_user_id;
            $deal->client_type = $dto->client_type;
            $deal->purchase_number = $dto->purchase_number;
            $deal->exec_sum = $dto->exec_sum;
            $deal->credit_sum = $dto->credit_sum;
            $deal->product_type = $dto->product_type;
            $deal->source_type = $dto->source_type;
            $deal->source_channel = $dto->source_channel;
            $deal->state = $dto->state;
            $deal->paid_for = $dto->paid_for;
            $deal->refusal_reason = $dto->refusal_reason;
            $deal->created_at = $dto->created_at;
            $deal->updated_at = $dto->updated_at;
            $deal->has_been_in_analytics = $dto->has_been_in_analytics;
            $deal->manager_user_id = $dto->manager_user_id;
            $deal->department_id = $dto->department_id;
            $deal->amo_crm_id = $dto->amo_crm_id;
            $deal->amo_crm_updated_at = $dto->amo_crm_updated_at;
            $deal->note = $dto->note;
            try {
                $deal->save();
            } catch (Exception $exception) {
                // Log::channel('lead-sync')->channel('lead-sync')->error($exception->getMessage(), ['exception' => $exception]);
                // Log::channel('lead-sync')->error('EXCEPTION: ' . $lead->id, [
//                    'lead' => $lead,
//                    'deal' => $deal,
//                    'dto' => $dto,
//                ]);
                continue;
            }

            // Log::channel('lead-sync')->info('SAVED: ' . $lead->id);

            $commission = $deal->commission;
            if (!$commission) {
                $commission = CrmDealCommission::create([
                    'deal_id' => $deal->id
                ]);
            }
            $commission->budget_company = $dto->price;
            $commission->save();

//            LeadCommentSyncJob::dispatch($dto);
//            LeadTaskSyncJob::dispatch($dto);
            (new LeadCommentSyncService($dto->amo_crm_id))->start();
            (new LeadTaskSyncService($dto->amo_crm_id))->start();
        }
    }

    /**
     * @param mixed $lead
     *
     * @return LeadDto|null
     * @throws Exception
     */
    private function toLeadDto(mixed $lead): LeadDto|null
    {
        // База-Лиды не переносим вообще
        if ($lead->pipeline_id === 7350194) {
            return null;
        }

        // Log::channel('lead-sync')->info('GO: ' . $lead->id);

        $updatedAt = $lead->updated_at ? Carbon::parse($lead->updated_at) : Carbon::now();
        $createdAt = $lead->created_at ? Carbon::parse($lead->created_at) : Carbon::now();
        $responsibleUser = AmoCrmSyncHelper::getOrCreateUser($lead->responsible_user_id);
        if (!$responsibleUser) {
            // Log::channel('lead-sync')->info('EMPTY RESPONSIBLE USER: ' . $lead->id);
            return null;
        }

        $creatorUser = AmoCrmSyncHelper::getOrCreateUser($lead->created_by);
        $board = $this->getOrCreateBoard($lead->pipeline_id);
        $status = AmoCrmMapper::getStatus($board->type, $lead->status_id);
        if (is_null($status)) {
            // Log::channel('lead-sync')->info('EMPTY STATUS: ' . $lead->id);
            return null;
        }
        $boardType = ($status instanceof ActiveClientState) ? BoardType::ACTIVE_CLIENTS : BoardType::INACTIVE_CLIENTS;
        $board = CrmBoard::where('type', $boardType->value)->first();

        $company = (new CompanySyncService($lead->_embedded->companies[0]->id ?? null))->getCompany();

        $dto = new LeadDto();
        $dto->company_id = $company->id ?? null;
        $dto->customer_id = $company->entity->id ?? null;
        $dto->board_id = $board->id;
        $dto->title = $lead->name;
        $dto->responsible_user_id = $responsibleUser->id;
        $dto->creator_user_id = $creatorUser->id ?? $responsibleUser->id;
        $dto->client_type = $this->getClientType($lead);
        $dto->purchase_number = AmoCrmSyncHelper::getFieldValue($lead, 'Номер закупки');
        $dto->exec_sum = AmoCrmSyncHelper::getFieldValue($lead, 'Сумма банковской гарантии');
        $dto->credit_sum = AmoCrmSyncHelper::getFieldValue($lead, 'Сумма кредита');
        $dto->product_type = $this->getProductType($lead);
        $dto->source_type = $this->getSourceType($lead);
        if ($dto->source_type === DealSourceType::ENTRY->value) {
            $dto->source_channel = $lead->created_by === 0
                ? DealSourceChannel::ROBOT->value
                : DealSourceChannel::MANAGER->value;
        }
        $dto->state = $status->value;
        if ($dto->state === ActiveClientState::PAID->value) {
            $dto->paid_for = $lead->closed_at ? Carbon::parse($lead->closed_at) : null;
        }
        $dto->refusal_reason = AmoCrmSyncHelper::getFieldValue($lead, 'Причина отказа');
        $dto->created_at = $createdAt;
        $dto->updated_at = $updatedAt;
        $dto->has_been_in_analytics =
            AmoCrmSyncHelper::getFieldValue($lead, 'Был в аналитике?')
            ?? AmoCrmSyncHelper::getFieldValue($lead, 'Заявка в отделе аналитики')
            ?? false;
        $dto->manager_user_id = $this->getManagerUserId($lead);
        $dto->department_id = $this->getDepartmentId($lead);
        $dto->amo_crm_id = $lead->id;
        $dto->amo_crm_updated_at = $updatedAt;
        $dto->note = AmoCrmSyncHelper::getFieldValue($lead, 'Данные опросника') ?? null;
        $dto->price = $lead->price;

        return $dto;
    }

    /**
     * @param CrmDeal $deal
     * @param LeadDto $dto
     *
     * @return bool
     */
    private function isEqual(CrmDeal $deal, LeadDto $dto): bool
    {
        return $deal->state === $dto->state
            && $deal->title === $dto->title
            && $deal->responsible_user_id === $dto->responsible_user_id
            && $deal->client_type === $dto->client_type
            && $deal->purchase_number === $dto->purchase_number
            && $deal->exec_sum === $dto->exec_sum
            && $deal->credit_sum === $dto->credit_sum
            && $deal->product_type === $dto->product_type
            && $deal->source_type === $dto->source_type
            && $deal->paid_for === $dto->paid_for
            && $deal->refusal_reason === $dto->refusal_reason
            && $deal->manager_user_id === $dto->manager_user_id
            && $deal->department_id === $dto->department_id;
    }

    /**
     * @param int $amoCrmId
     *
     * @return CrmBoard|null
     */
    private function getOrCreateBoard(int $amoCrmId): ?CrmBoard
    {
        $board = CrmBoard::where('amo_crm_id', $amoCrmId)->first();
        if ($board) {
            return $board;
        }
        $response = $this->source->getPipeline($amoCrmId);
        $board = $this->getBoard($response->name);
        if (!$board) {
            return null;
        }
        $board->amo_crm_id = $amoCrmId;
        $board->save();
        return $board;
    }

    private function getBoard(string $name): ?CrmBoard
    {
        return match ($name) {
            'Клиенты в активной работе' => CrmBoard::where('type', 'ACTIVE_CLIENTS')->first(),
            'Клиенты без активных сделок' => CrmBoard::where('type', 'INACTIVE_CLIENTS')->first(),
            default => null
        };
    }

    /**
     * @param $lead
     *
     * @return string|null
     */
    private function getClientType($lead): ?string
    {
        $clientType = AmoCrmMapper::getClientType(AmoCrmSyncHelper::getFieldValue($lead, 'Тип клиента'));
        if (!$clientType) {
            $value = AmoCrmSyncHelper::getFieldValue($lead, 'Была оплата?') ?? false;
            $clientType = $value ? DealClientType::PAYMENT_PERFORMED : DealClientType::NEW_CLIENT;
        }
        return $clientType->value;
    }

    /**
     * @param $lead
     *
     * @return string|null
     */
    private function getProductType($lead): ?string
    {
        $productType = AmoCrmMapper::getProductType(AmoCrmSyncHelper::getFieldValue($lead, 'Вид БГ'));
        return $productType?->value;
    }

    /**
     * @param $lead
     *
     * @return string|null
     */
    private function getSourceType($lead): ?string
    {
        $sourceType = AmoCrmMapper::getSourceType(AmoCrmSyncHelper::getFieldValue($lead, 'Источник'));
        if (!$sourceType) {
            return null;
        }
        return $sourceType->value ?? null;
    }

    /**
     * @param $lead
     *
     * @return string|null
     */
    private function getManagerUserId($lead): ?string
    {
        $value = AmoCrmSyncHelper::getFieldValue($lead, 'Менеджер');
        if (!$value) {
            return null;
        }
        $user = AmoCrmMapper::getUser($value);
        if ($user) {
            return $user->id;
        }
        $name = FormatterHelper::getFioClient($value);
        $user = User::where('last_name', $name['lastName'])->where('first_name', $name['firstName'])->first();
        if ($user) {
            return $user->id;
        }

        $hash = Uuid::uuid7()->toString();
        $user = new User();
        $user->fio = $value;
        $user->last_name = $name['lastName'];
        $user->first_name = $name['firstName'];
        $user->email = "manager-$hash@temp.ru";
        $user->type = UserTypeEnum::TYPE_EMPLOYEE;
        $user->password = Hash::make('pHl?k9U1!f4A');
        $user->save();
        // Log::channel('lead-sync')->info('NEW MANAGER' . PHP_EOL, [
//            'user' => $user
//        ]);
        return $user->id;
    }

    /**
     * @param $lead
     *
     * @return string|null
     */
    private function getDepartmentId($lead): ?string
    {
        $value = AmoCrmSyncHelper::getFieldValue($lead, 'Отдел');
        if (!$value) {
            return null;
        }
        $department = Department::where('title', 'ilike', "%$value%")->first();
        if (!$department) {
            $department = new Department();
            $department->title = $value;
            $department->save();
        }
        return $department->id;
    }
}
