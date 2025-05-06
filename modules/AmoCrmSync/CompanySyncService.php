<?php

namespace Modules\AmoCrmSync;

use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Models\Contact;
use App\Models\Entity\Entity;
use App\Models\Person;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmEntity;
use App\Source\AmoCrm\AmoCrmSource;
use App\Source\Broker\BrokerSource;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use Modules\AmoCrmSync\Helper\AmoCrmSyncHelper;

/**
 * Class LeadSyncService
 *
 * @package Modules\AmoCrmSync
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CompanySyncService
{
    private AmoCrmSource $source;
    private BrokerSource $brokerSource;

    public function __construct(private readonly int|null $companyId)
    {
        $this->source = new AmoCrmSource();
        $this->brokerSource = new BrokerSource();
    }

    /**
     * @return CrmCompany|null
     * @throws \Exception
     */
    public function getCompany(): CrmCompany|null
    {
        if (empty($this->companyId)) {
            return null;
        }
        $company = CrmCompany::where('amo_crm_id', $this->companyId)->first();

        $response = $this->source->getCompanyById($this->companyId);
        if (!$response || !($response->name ?? null)) {
            return $company;
        }

        $inn = $this->getInn($response);
        if (!$inn) {
            return $company;
        }

        if (!$company) {
            $company = CrmCompany::where('inn', $inn)->first();
            if ($company) {
                $company->amo_crm_id = $this->companyId;
                $company->save();
            }
        }

        $responsibleUser = AmoCrmSyncHelper::getOrCreateUser($response->responsible_user_id);
        $creatorUser = AmoCrmSyncHelper::getOrCreateUser($response->created_by);
        if (!$responsibleUser) {
            return $company;
        }

        try {
            $brokerCompany = $this->brokerSource->findCompany($inn);
        } catch (Exception $exception) {
            return $company;
        }

        if (empty($brokerCompany) || empty($brokerCompany->data ?? null)) {
            return $company;
        }

        $brokerCompany = $brokerCompany->data[0];

        if (empty($brokerCompany->ogrn)) {
            return $company;
        }

        $entity = $company ? $company->entity : new Entity();
        $entity->broker_id = $brokerCompany->id;
        $entity->full_name = $response->name;
        $entity->short_name = $response->name;
        $entity->inn = $inn;
        $entity->ogrn = $brokerCompany->ogrn;
        $entity->save();

        $phone = AmoCrmSyncHelper::getFieldValue($response, 'Телефон');
        $email = AmoCrmSyncHelper::getFieldValue($response, 'Email');
        if ($phone || $email) {
            $contacts = Contact::where('contactable_type', CrmEntity::class)
                ->where('contactable_id', $entity->id)
                ->get();
            $hasContact = false;
            foreach ($contacts as $contact) {
                if ($contact->phone === $phone || $contact->email === $email) {
                    $contact->phone = $phone;
                    $contact->email = $email;
                    $contact->save();
                    $hasContact = true;
                }
            }
            if (!$hasContact) {
                $contact = new Contact();
                $contact->contactable_type = CrmEntity::class;
                $contact->contactable_id = $entity->id;
                if ($phone) {
                    $contact->phone = $phone;
                }
                if ($email) {
                    $contact->email = $email;
                }
                $contact->save();
            }
        }

        if (!$company) {
            $company = new CrmCompany();
            $company->entity_id = $entity->id;
        }

        $company->inn = $entity->inn;
        $company->ogrn = $entity->ogrn;
        $company->responsible_user_id = $responsibleUser->id;
        $company->creator_user_id = $creatorUser->id ?? $responsibleUser->id;
        $company->amo_crm_id = $this->companyId;
        $company->save();
        CrmCompanyFullData::dispatch($company->entity);

        $this->contacts($company, $response);

        return $company;
    }

    private function contacts(CrmCompany $company, mixed $response): void
    {
        $contacts = $response->_embedded->contacts ?? [];
        // Log::debug('Получаем контакты для ' . $company->id . ': ' . count($contacts));
        foreach ($contacts as $contact) {
            $contactId = $contact->id ?? null;
            if (!$contactId) continue;

            $response = $this->source->getContact($contactId);
            if (!$response || !($response->name ?? null) || ($response->is_deleted ?? false)) {
                continue;
            }

            // Log::debug('Контакты ' . $contactId);

            $person = Person::where('amo_crm_id', $contactId)->first() ?? new Person();
            $person->first_name = $response->first_name ?? null;
            $person->last_name = $response->last_name ?? null;
            $person->amo_crm_id = $contactId;

            $birthDate = AmoCrmSyncHelper::getFieldValueByType($response, 'birthday');
            if ($birthDate) {
                $person->birth_date = Carbon::createFromTimestamp($birthDate, 'Europe/Moscow');
            }
            $person->save();

            $fields = AmoCrmSyncHelper::getFieldValues($response, 'Телефон');
            foreach ($fields as $phones) {
                foreach ($phones->values as $phone) {
                    $dbContact = Contact::where('phone', $phone->value)
                        ->where('person_id', $person->id)
                        ->where('contactable_type', CrmEntity::class)
                        ->where('contactable_id', $company->entity->id)
                        ->first();
                    if (!$dbContact) {
                        $dbContact = new Contact();
                        $dbContact->contactable_type = CrmEntity::class;
                        $dbContact->contactable_id = $company->entity->id;
                        $dbContact->person_id = $person->id;
                        $dbContact->phone = $phone->value;
                    }
                    $dbContact->fio = $response->name;
                    $dbContact->owner_id = $company->responsible_user_id;
                    $dbContact->save();
                }
            }

            $fields = AmoCrmSyncHelper::getFieldValues($response, 'Email');
            foreach ($fields as $emails) {
                foreach ($emails->values as $email) {
                    $dbContact = Contact::where('email', $email->value)
                        ->where('person_id', $person->id)
                        ->where('contactable_type', CrmEntity::class)
                        ->where('contactable_id', $company->entity->id)
                        ->first();
                    if (!$dbContact) {
                        $dbContact = new Contact();
                        $dbContact->contactable_type = CrmEntity::class;
                        $dbContact->contactable_id = $company->entity->id;
                        $dbContact->person_id = $person->id;
                        $dbContact->email = $email->value;
                    }
                    $dbContact->fio = $response->name;
                    $dbContact->owner_id = $company->responsible_user_id;
                    $dbContact->save();
                }
            }
        }
    }

    /**
     * @param mixed $response
     *
     * @return string|null
     */
    private function getInn(mixed $response): string|null
    {
        $inn = AmoCrmSyncHelper::getFieldValue($response, 'ИНН компании');
        if (empty($inn)) {
            $inn = AmoCrmSyncHelper::getFieldValue($response, 'ИНН');
        }
        $inn = explode("/", $inn);
        $inn = $inn[0] ?? '';

        // AMO обрезает ноль!
        if (strlen($inn) === 9 || strlen($inn) === 11) {
            $inn = "0$inn";
        }

        if (!(strlen($inn) === 10 || strlen($inn) === 12)) {
            // // Log::channel('lead-sync')->info('- INN FAIL: ' . $this->companyId . ' | ' . strlen($inn));
            return null;
        }

        return $inn;
    }
}
