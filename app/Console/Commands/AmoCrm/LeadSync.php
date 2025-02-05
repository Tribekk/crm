<?php

namespace App\Console\Commands\AmoCrm;

use App\Console\Commands\AmoCrm\Dto\LeadDto;
use App\Crm\Enums\ActiveClientState;
use App\Crm\Enums\AmoCrmMapper;
use App\Crm\Enums\BoardType;
use App\Crm\Enums\DealClientType;
use App\Crm\Enums\DealCustomerType;
use App\Crm\Enums\DealSourceChannel;
use App\Crm\Enums\DealSourceType;
use App\Crm\Enums\InactiveClientState;
use App\Crm\Models\CrmBoard;
use App\Crm\Models\CrmComment;
use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealCommission;
use App\Crm\Models\CrmEntity;
use App\Enums\UserTypeEnum;
use App\Helpers\FormatterHelper;
use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Entity\Entity;
use App\Models\User;
use App\Source\AmoCrm\AmoCrmSource;
use App\Source\Broker\BrokerSource;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Uuid;

/**
 * Class SendingMessages
 *
 * @package App\Console\Commands
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class LeadSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'amo-crm-lead-sync {from?} {to?}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Синхронизация лидов, компаний, задач с АМО СРМ';
    private AmoCrmSource $source;
    private BrokerSource $brokerSource;

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        try {
            $this->source = new AmoCrmSource();
            $this->brokerSource = new BrokerSource();
        } catch (Exception $exception) {
            return;
        }

        $from = $this->argument('from') ? Carbon::parse($this->argument('from')) : Carbon::now()->addMonths(-1);
        $to = $this->argument('to') ? Carbon::parse($this->argument('to')) : Carbon::now();

        $page = 1;
        do {
            $response = $this->source->getLeads([
                'filter' => ['created_at' => ['from' => $from->timestamp, 'to' => $to->timestamp]],
                'order' => ['created_at' => ['desc']],
                'page' => $page
            ]);
            $leads = collect($response->_embedded->leads ?? []);
            // $this->line('СТРАНИЦА ' . $page . ' найдено ' . $leads->count() . PHP_EOL);
            $this->parseLeads(collect($response->_embedded->leads ?? []));
            $page += 1;
        } while ($leads->isNotEmpty());
    }

    /**
     * @param Collection $leads
     *
     * @return void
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
                $this->comments($deal, $lead);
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
                Log::error($exception->getMessage(), ['exeption' => $exception]);
                Log::error('EXCEPTION: ' . $lead->id, [
                    'lead' => $lead,
                    'deal' => $deal,
                    'dto' => $dto,
                ]);
                continue;
            }

            Log::info('SAVE: ' . $lead->id);

            $commission = $deal->commission;
            if (!$commission) {
                $commission = CrmDealCommission::create([
                    'deal_id' => $deal->id
                ]);
            }
            $commission->budget_company = $dto->price;
            $commission->save();

            $this->comments($deal, $lead);
        }
    }

    private function toLeadDto(mixed $lead): LeadDto|null
    {
        // База-Лиды не переносим вообще
        if ($lead->pipeline_id === 7350194) {
            return null;
        };

        Log::info('GO: ' . $lead->id);

        $updatedAt = $lead->updated_at ? Carbon::parse($lead->updated_at) : Carbon::now();
        $createdAt = $lead->created_at ? Carbon::parse($lead->created_at) : Carbon::now();
        $responsibleUser = $this->getOrCreateUser($lead->responsible_user_id);
        if (!$responsibleUser) {
            Log::info('EMPTY RESPONSIBLE USER: ' . $lead->id);
            return null;
        }

        $creatorUser = $this->getOrCreateUser($lead->created_by);
        $board = $this->getOrCreateBoard($lead->pipeline_id);
        $status = AmoCrmMapper::getStatus($board->type, $lead->status_id);
        if (is_null($status)) {
            Log::info('EMPTY STATUS: ' . $lead->id);
            return null;
        }
        $boardType = ($status instanceof ActiveClientState) ? BoardType::ACTIVE_CLIENTS : BoardType::INACTIVE_CLIENTS;
        $board = CrmBoard::where('type', $boardType->value)->first();

        $company = $this->getOrCreateCompany($lead->_embedded->companies[0]->id ?? null);

        $dto = new LeadDto();
        $dto->company_id = $company->id ?? null;
        $dto->customer_id = $company->entity->id ?? null;
        $dto->board_id = $board->id;
        $dto->title = $lead->name;
        $dto->responsible_user_id = $responsibleUser->id;
        $dto->creator_user_id = $creatorUser->id ?? $responsibleUser->id;
        $dto->client_type = $this->getClientType($lead);
        $dto->purchase_number = $this->getFieldValue($lead, 'Номер закупки');
        $dto->exec_sum = $this->getFieldValue($lead, 'Сумма банковской гарантии');
        $dto->credit_sum = $this->getFieldValue($lead, 'Сумма кредита');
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
        $dto->refusal_reason = $this->getFieldValue($lead, 'Причина отказа');
        $dto->created_at = $createdAt;
        $dto->updated_at = $updatedAt;
        $dto->has_been_in_analytics =
            $this->getFieldValue($lead, 'Был в аналитике?')
            ?? $this->getFieldValue($lead, 'Заявка в отделе аналитики')
            ?? false;
        $dto->manager_user_id = $this->getManagerUserId($lead);
        $dto->department_id = $this->getDepartmentId($lead);
        $dto->amo_crm_id = $lead->id;
        $dto->amo_crm_updated_at = $updatedAt;
        $dto->note = $this->getFieldValue($lead, 'Данные опросника') ?? null;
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
     * @return User|null
     */
    private function getOrCreateUser(int $amoCrmId): ?User
    {
        if (empty($amoCrmId)) {
            return null;
        }
        $user = User::where('amo_crm_id', $amoCrmId)->first();
        if ($user) {
            return $user;
        }
        $response = $this->source->getUser($amoCrmId);
        if (!$response || !($response->name ?? null)) {
            return null;
        }
        $name = FormatterHelper::getFioClient($response->name);
        $user = User::where('last_name', $name['lastName'])->where('first_name', $name['firstName'])->first();
        if ($user) {
            $user->amo_crm_id = $amoCrmId;
            $user->save();
            return $user;
        }
        $user = User::where('email', $response->email)->first();
        if ($user) {
            $user->amo_crm_id = $amoCrmId;
            $user->save();
            return $user;
        }
        $user = new User();
        $user->fio = $response->name;
        $user->last_name = $name['lastName'];
        $user->first_name = $name['firstName'];
        $user->email = $response->email;
        $user->type = UserTypeEnum::TYPE_EMPLOYEE;
        $user->password = Hash::make('pHl?k9U1!f4A');
        $user->amo_crm_id = $amoCrmId;
        $user->is_blocked = true;
        $user->save();

        return $user;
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

    private function getOrCreateCompany(?int $amoCrmId): ?CrmCompany
    {
        if (!$amoCrmId) {
            Log::info('- EMPTY AMO CRM ID');
            return null;
        }
        $company = CrmCompany::where('amo_crm_id', $amoCrmId)->first();
        if ($company) {
            return $company;
        }

        $response = $this->source->getCompanyById($amoCrmId);
        if (!$response || !($response->name ?? null)) {
            Log::info('- EMPTY AMO CRM COMPANY');
            return null;
        }

        $inn = $this->getFieldValue($response, 'ИНН компании');
        if (empty($inn)) {
            $inn = $this->getFieldValue($response, 'ИНН');
        }
        $inn = explode("/", $inn);
        $inn = $inn[0] ?? '';

        // AMO обрезает ноль!
        if (strlen($inn) === 9 || strlen($inn) === 11) {
            $inn = "0{$inn}";
        }

        if (!(strlen($inn) === 10 || strlen($inn) === 12)) {
            Log::info('- INN FAIL: ' . $amoCrmId . ' | ' . strlen($inn));
            return null;
        }

        $company = CrmCompany::where('inn', $inn)->first();
        if ($company) {
            $company->amo_crm_id = $amoCrmId;
            $company->save();
            CrmCompanyFullData::dispatch($company->entity);
            return $company;
        }

        $responsibleUser = $this->getOrCreateUser($response->responsible_user_id);
        $creatorUser = $this->getOrCreateUser($response->created_by);

        if (!$responsibleUser || !$inn) {
            return null;
        }

        try {
            $brokerCompany = $this->brokerSource->findCompany($inn);
        } catch (Exception $exception) {
            return null;
        }

        if (empty($brokerCompany) || empty($brokerCompany->data ?? null)) {
            return null;
        }
        $brokerCompany = $brokerCompany->data[0];

        $entity = new Entity();
        $entity->full_name = $response->name;
        $entity->short_name = $response->name;
        $entity->inn = $inn;
        $entity->ogrn = $brokerCompany->ogrn;
        $entity->save();

        $phone = $this->getFieldValue($response, 'Телефон');
        $email = $this->getFieldValue($response, 'Email');
        if ($phone || $email) {
            $contact = new Contact();
            $contact->contactable_type = CrmEntity::class;
            $contact->contactable_id = $entity->id;
            if ($phone) {
                $contact->phones = [
                    'value' => $phone
                ];
            }
            if ($email) {
                $contact->emails = [
                    'value' => $email
                ];
            }
            $contact->save();
        }

        $company = new CrmCompany();
        $company->entity_id = $entity->id;
        $company->inn = $entity->inn;
        $company->ogrn = $entity->ogrn;
        $company->responsible_user_id = $responsibleUser->id;
        $company->creator_user_id = $creatorUser->id ?? $responsibleUser->id;
        $company->amo_crm_id = $amoCrmId;
        $company->save();
        CrmCompanyFullData::dispatch($company->entity);

        return $company;
    }

    /**
     * @param        $item
     * @param string $fieldName
     *
     * @return string|null
     */
    private function getFieldValue($item, string $fieldName): ?string
    {
        $field = collect($item->custom_fields_values)->first(fn($field) => $field->field_name === $fieldName);
        $value = collect($field->values ?? [])->first();
        return $value->value ?? null;
    }

    /**
     * @param $lead
     *
     * @return string|null
     */
    private function getClientType($lead): ?string
    {
        $clientType = AmoCrmMapper::getClientType($this->getFieldValue($lead, 'Тип клиента'));
        if (!$clientType) {
            $value = $this->getFieldValue($lead, 'Была оплата?') ?? false;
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
        $productType = AmoCrmMapper::getProductType($this->getFieldValue($lead, 'Вид БГ'));
        if (!$productType) {
            return null;
        }
        return $productType->value;
    }

    /**
     * @param $lead
     *
     * @return string|null
     */
    private function getSourceType($lead): ?string
    {
        $sourceType = AmoCrmMapper::getSourceType($this->getFieldValue($lead, 'Источник'));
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
        $value = $this->getFieldValue($lead, 'Менеджер');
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
        $user->email = "manager-{$hash}@temp.ru";
        $user->type = UserTypeEnum::TYPE_EMPLOYEE;
        $user->password = Hash::make('pHl?k9U1!f4A');
        $user->save();
        Log::info('NEW MANAGER' . PHP_EOL, [
            'user' => $user
        ]);
        return $user->id;
    }

    /**
     * @param $lead
     *
     * @return string|null
     */
    private function getDepartmentId($lead): ?string
    {
        $value = $this->getFieldValue($lead, 'Отдел');
        if (!$value) {
            return null;
        }
        $department = Department::where('title', 'ilike', "%{$value}%")->first();
        if (!$department) {
            $department = new Department();
            $department->title = $value;
            $department->save();
        }
        return $department->id;
    }

    /**
     * @param        $item
     * @param string $fieldName
     *
     * @return Collection
     */
    private function getFieldValues($item, string $fieldName): Collection
    {
        return collect($item->custom_fields_values)->filter(fn($field) => $field->field_name === $fieldName);
    }

    /**
     * Перенос примечаний
     *
     * @param CrmDeal $deal
     * @param mixed   $lead
     *
     * @return void
     */
    private function comments(CrmDeal $deal, mixed $lead): void
    {
        $comments = $this->getFieldValues($lead, 'Примечание');
        if (!$comments->isEmpty()) {
            foreach ($comments as $comment) {
                $value = collect($comment->values ?? [])->first();
                if (empty($value->value ?? null)) {
                    continue;
                }
                $comment = $deal->comments()->where('user_id', $deal->responsible_user_id)
                    ->where('message', $value->value)
                    ->first();
                if ($comment) {
                    continue;
                }
                CrmComment::create([
                    'user_id' => $deal->responsible_user_id,
                    'created_by' => $deal->responsible_user_id,
                    'updated_by' => $deal->responsible_user_id,
                    'message' => $value->value,
                    'commentable_type' => CrmDeal::class,
                    'commentable_id' => $deal->id,
                ]);
            }
        }
        $comments = $this->source->getNotes('leads', $deal->amo_crm_id, 'common');
        foreach ($comments as $item) {
            $updatedAt = $item->updated_at ? Carbon::parse($item->updated_at) : Carbon::now();
            $createdAt = $item->created_at ? Carbon::parse($item->created_at) : Carbon::now();
            $responsibleUser = $this->getOrCreateUser($item->responsible_user_id);
            $creatorUser = $this->getOrCreateUser($item->created_by);
            $updaterUser = $this->getOrCreateUser($item->updated_by);

            if (empty($item->params->text ?? null)) {
                continue;
            }

            /** @var CrmComment $comment */
            $comment = CrmComment::where('amo_crm_id', $item->id)->first();

            if (!$comment) {
                $comment = new CrmComment();
                $comment->amo_crm_id = $item->id;
            } else {
                if ($comment->amo_crm_updated_at && $updatedAt->equalTo($comment->amo_crm_updated_at)) {
                    continue;
                }
            }

            $comment->created_at = $createdAt;
            $comment->updated_at = $updatedAt;
            $comment->amo_crm_updated_at = $updatedAt;
            $comment->user_id = $responsibleUser->id ?? $deal->responsible_user_id;
            $comment->created_by = $creatorUser->id ?? $deal->responsible_user_id;
            $comment->updated_by = $updaterUser->id ?? $deal->responsible_user_id;
            $comment->message = $item->params->text;
            $comment->commentable_type = CrmDeal::class;
            $comment->commentable_id = $deal->id;
            $comment->save();

            Log::info('Комментарий для ' . $deal->id . ': ' . $comment->message);
        }
    }
}
