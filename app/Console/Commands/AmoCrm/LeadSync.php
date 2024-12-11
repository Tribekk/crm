<?php

namespace App\Console\Commands\AmoCrm;

use App\Crm\Enums\ActiveClientState;
use App\Crm\Enums\AmoCrmMapper;
use App\Crm\Enums\DealSourceChannel;
use App\Crm\Enums\DealSourceType;
use App\Crm\Models\CrmBoard;
use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmEntity;
use App\Enums\UserTypeEnum;
use App\Helpers\Helper;
use App\Models\Contact;
use App\Models\Department;
use App\Models\Entity\Entity;
use App\Models\User;
use App\Source\AmoCrm\AmoCrmSource;
use App\Source\Broker\BrokerSource;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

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
    protected $signature = 'amo-crm-lead-sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Синхронизация лидов, компаний, задач с АМО СРМ';

    public function __construct(
        private AmoCrmSource $source,
        private BrokerSource $brokerSource
    )
    {
        $this->source = new AmoCrmSource();
        $this->brokerSource = new BrokerSource();
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $page = 1;
        do {
            $response = $this->source->getLeads([
                'filter' => ['created_at' => ['from' => Carbon::parse('2024-12-01 00:00:00')->timestamp]],
                'order' => ['created_at' => ['desc']],
                'page' => $page
            ]);
            $leads = collect($response->_embedded->leads ?? []);
            $this->line('СТРАНИЦА ' . $page . ' найдено ' . $leads->count() . PHP_EOL);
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

            $updatedAt = $lead->updated_at ? Carbon::parse($lead->updated_at) : Carbon::now();
            $createdAt = $lead->created_at ? Carbon::parse($lead->created_at) : Carbon::now();
            $responsibleUser = $this->getOrCreateUser($lead->responsible_user_id);
            $creatorUser = $this->getOrCreateUser($lead->created_by);
            $board = $this->getOrCreateBoard($lead->pipeline_id);
            $status = AmoCrmMapper::getStatus($board->type, $lead->status_id);

            if (!$responsibleUser || !$board || !$status) {
                Log::warning('[LEAD SYNC] не удалось выполнить импорт (не определено одно из полей)' . PHP_EOL, [
                    'responsibleUser' => $responsibleUser,
                    'board' => $board,
                    'status' => $status,
                    'lead' => $lead
                ]);
                continue;
            }

            /** @var CrmDeal $deal */
            $deal = CrmDeal::where('amo_crm_id', $lead->id)->first();

            if (!$deal) {
                $company = $this->getOrCreateCompany($lead->_embedded->companies[0]->id ?? null);
                if (!$company) {
                    Log::warning('[LEAD SYNC] не удалось выполнить импорт (нет данных о компании)' . PHP_EOL, [
                        'company' => $company,
                        'lead' => $lead
                    ]);
                    continue;
                }
                Log::debug("[LEAD SYNC] Создаем сделку ID = {$lead->id}: \"{$lead->name}\" от " . $createdAt->format('d.m.y H:i:s'));
                $this->line("[LEAD SYNC] Создаем сделку ID = {$lead->id}: \"{$lead->name}\" от " . $createdAt->format('d.m.y H:i:s'));
                $deal = new CrmDeal();
                $deal->company_id = $company->id;
            } else {
                if ($deal->amo_crm_updated_at && $updatedAt->equalTo($deal->amo_crm_updated_at)) {
                    continue;
                }
                Log::debug("[LEAD SYNC] Обновляем сделку ID = {$lead->id}: \"{$lead->name}\" от "  . $createdAt->format('d.m.y H:i:s'));
                $this->line("[LEAD SYNC] Обновляем сделку ID = {$lead->id}: \"{$lead->name}\"от "  . $createdAt->format('d.m.y H:i:s'));
            }

            $deal->board_id = $board->id;
            $deal->title = $lead->name;
            $deal->responsible_user_id = $responsibleUser->id;
            $deal->creator_user_id = $creatorUser->id ?? $responsibleUser->id;
            $deal->budget_company = $lead->price;
            $deal->budget_agent = $lead->price;
            $deal->client_type = $this->getClientType($lead);
            $deal->purchase_number = $this->getFieldValue($lead, 'Номер закупки');
            $deal->exec_sum = $this->getFieldValue($lead, 'Сумма банковской гарантии');
            $deal->credit_sum = $this->getFieldValue($lead, 'Сумма кредита');
            $deal->product_type = $this->getProductType($lead);
            $deal->source_type = $this->getSourceType($lead);
            if ($deal->source_type === DealSourceType::ENTRY->value) {
                $deal->source_channel = $lead->created_by === 0
                    ? DealSourceChannel::ROBOT->value
                    : DealSourceChannel::MANAGER->value;
            }
            $deal->state = $status->value;
            if ($deal->state === ActiveClientState::PAID->value) {
                $deal->paid_for = $lead->closed_at ? Carbon::parse($lead->closed_at) : null;
            }
            $deal->refusal_reason = $this->getFieldValue($lead, 'Причина отказа');
            $deal->created_at = $createdAt;
            $deal->updated_at = $updatedAt;
            $deal->has_been_in_analytics = $this->getFieldValue($lead, 'Был в аналитике?') ?? false;
            $deal->manager_user_id = $this->getManagerUserId($lead);
            $deal->department_id = $this->getDepartmentId($lead);
            $deal->amo_crm_id = $lead->id;
            $deal->amo_crm_updated_at = $updatedAt;
            $deal->save();
            $this->line(PHP_EOL);
        }
    }

    private function getOrCreateCompany(?int $amoCrmId): ?CrmCompany
    {
        if (!$amoCrmId) {
            return null;
        }
        $company = CrmCompany::where('amo_crm_id', $amoCrmId)->first();
        if ($company) {
            return $company;
        }

        $response = $this->source->getCompanyById($amoCrmId);
        if (!$response || !($response->name ?? null)) {
            return null;
        }

        $inn = $this->getFieldValue($response, 'ИНН компании');

        $company = CrmCompany::where('inn', $inn)->first();
        if ($company) {
            $company->amo_crm_id = $amoCrmId;
            $company->save();
            return $company;
        }

        Log::debug('[LEAD SYNC] Копируем компанию' . $response->name);

        $responsibleUser = $this->getOrCreateUser($response->responsible_user_id);
        $creatorUser = $this->getOrCreateUser($response->created_by);

        if (!$responsibleUser || !$inn) {
            Log::warning('[LEAD SYNC] не удалось создать компанию' . PHP_EOL, [
                'responsibleUser' => $responsibleUser,
                'inn' => $inn,
                'company_amo_crm_id' => $amoCrmId
            ]);
            return null;
        }

        try {
            $brokerCompany = $this->brokerSource->findCompany($inn);
        } catch (\Exception $exception) {
            Log::warning('[LEAD SYNC] не удалось создать компанию: ' . $exception->getMessage() . PHP_EOL, [
                'inn' => $inn,
                'company_amo_crm_id' => $amoCrmId,
                'exception' => $exception,
            ]);
            return null;
        }

        if (empty($brokerCompany) || empty($brokerCompany->data ?? null)) {
            Log::warning('[LEAD SYNC] не удалось создать компанию - не найдено в Брокере' . PHP_EOL, [
                'inn' => $inn,
                'company_amo_crm_id' => $amoCrmId
            ]);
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

        return $company;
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
        $name = Helper::getFioClient($response->name);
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
        $user->password = Hash::make('1123443255');
        $user->amo_crm_id = $amoCrmId;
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
            'Базы - лиды' => CrmBoard::where('type', 'LEADS')->first(),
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
        $clientType = AmoCrmMapper::getClientType($this->getFieldValue($lead, 'Тип клиента'));
        if (!$clientType) {
            Log::warning('[LEAD SYNC] не удалось определить тип клиента' . PHP_EOL, [
                'field' => $this->getFieldValue($lead, 'Тип клиента'),
                'lead' => $lead
            ]);
            return null;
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
            Log::warning('[LEAD SYNC] не удалось определить продукт' . PHP_EOL, [
                'field' => $this->getFieldValue($lead, 'Вид БГ'),
                'lead' => $lead
            ]);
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
            Log::warning('[LEAD SYNC] не удалось определить источник' . PHP_EOL, [
                'field' => $this->getFieldValue($lead, 'Источник'),
                'lead' => $lead
            ]);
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
            Log::warning('[LEAD SYNC] не удалось определить менеджера' . PHP_EOL, [
                'field' => $this->getFieldValue($lead, 'Менеджер'),
                'lead' => $lead
            ]);
            return null;
        }
        $name = Helper::getFioClient($value);
        $user = User::where('last_name', $name['lastName'])->where('first_name', $name['firstName'])->first();
        if (!$user) {
            $count = User::count() + 1;
            $user = new User();
            $user->fio = $value;
            $user->last_name = $name['lastName'];
            $user->first_name = $name['firstName'];
            $user->email = "user-{$count}@temp.ru";
            $user->type = UserTypeEnum::TYPE_EMPLOYEE;
            $user->password = Hash::make('1123443255');
            $user->save();
        }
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
            Log::warning('[LEAD SYNC] не удалось определить отдел' . PHP_EOL, [
                'field' => $this->getFieldValue($lead, 'Отдел'),
                'lead' => $lead
            ]);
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
     * @param $lead
     * @param $fieldName
     *
     * @return string|null
     */
    private function getFieldValue($item, $fieldName): ?string
    {
        $field = collect($item->custom_fields_values)->first(fn($field) => $field->field_name === $fieldName);
        $value = collect($field->values ?? [])->first();
        return $value->value ?? null;
    }
}
