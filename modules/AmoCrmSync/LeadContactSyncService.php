<?php

namespace Modules\AmoCrmSync;

use App\Models\Contact;
use App\Models\Person;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmEntity;
use App\Source\AmoCrm\AmoCrmSource;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Modules\AmoCrmSync\Helper\AmoCrmSyncHelper;

/**
 * Class LeadSyncService
 *
 * @package Modules\AmoCrmSync
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class LeadContactSyncService
{
    private AmoCrmSource $source;
    private CrmDeal|null $deal;

    public function __construct(int $leadId)
    {
        $this->deal = CrmDeal::where('amo_crm_id', $leadId)->first();
        $this->source = new AmoCrmSource();
    }

    /**
     * @return void
     */
    public function start(): void
    {
        if (empty($this->deal)) {
            return;
        }
        $this->companyContacts();
        $this->dealContacts();
    }

    private function companyContacts(): void
    {
        $amoCrmId = $this->deal->company->amo_crm_id ?? null;
        if (empty($amoCrmId)) {
            return;
        }
        $response = $this->source->getCompanyById($amoCrmId);
        if (!$response || !($response->name ?? null)) {
            return;
        }

        $contacts = $response->_embedded->contacts ?? [];
        foreach ($contacts as $contact) {
            $contactId = $contact->id ?? null;
            if (!$contactId) continue;

            $response = $this->source->getContact($contactId);
            if (!$response || !($response->name ?? null) || ($response->is_deleted ?? false)) {
                continue;
            }

            $person = Person::where('amo_crm_id', $contactId)->first() ?? new Person();
            $person->first_name = $response->first_name ?? null;
            $person->last_name = $response->last_name ?? null;
            $person->amo_crm_id = $contactId;
            $person->save();

            $fields = AmoCrmSyncHelper::getFieldValues($response, 'Телефон');
            foreach ($fields as $phones) {
                foreach ($phones->values as $phone) {
                    $dbContact = Contact::where('phone', $phone->value)
                        ->where('person_id', $person->id)
                        ->where('contactable_type', CrmEntity::class)
                        ->where('contactable_id', $this->deal->company->entity->id)
                        ->first();
                    if (!$dbContact) {
                        $dbContact = new Contact();
                        $dbContact->contactable_type = CrmEntity::class;
                        $dbContact->contactable_id = $this->deal->company->entity->id;
                        $dbContact->person_id = $person->id;
                        $dbContact->phone = $phone->value;
                    }
                    $dbContact->fio = $response->name;
                    $dbContact->owner_id = $this->deal->company->responsible_user_id;
                    $dbContact->save();
                }
            }

            $fields = AmoCrmSyncHelper::getFieldValues($response, 'Email');
            foreach ($fields as $emails) {
                foreach ($emails->values as $email) {
                    $dbContact = Contact::where('email', $email->value)
                        ->where('person_id', $person->id)
                        ->where('contactable_type', CrmEntity::class)
                        ->where('contactable_id', $this->deal->company->entity->id)
                        ->first();
                    if (!$dbContact) {
                        $dbContact = new Contact();
                        $dbContact->contactable_type = CrmEntity::class;
                        $dbContact->contactable_id = $this->deal->company->entity->id;
                        $dbContact->person_id = $person->id;
                        $dbContact->email = $email->value;
                    }
                    $dbContact->fio = $response->name;
                    $dbContact->owner_id = $this->deal->company->responsible_user_id;
                    $dbContact->save();
                }
            }
        }
    }

    private function dealContacts(): void
    {
        $hasCompany = !empty($deal->company ?? null);

        $response = $this->source->getLeadById($this->deal->amo_crm_id);
        if (!$response || empty($response->_embedded->contacts ?? [])) {
            $this->deal->is_sync = true;
            $this->deal->save();
            return;
        }

        $contacts = $response->_embedded->contacts;
        foreach ($contacts as $contact) {
            $contactId = $contact->id ?? null;
            if (!$contactId) continue;

            $response = $this->source->getContact($contactId);
            if (!$response || !($response->name ?? null) || ($response->is_deleted ?? false)) {
                continue;
            }

            $person = Person::where('amo_crm_id', $contactId)->first() ?? new Person();
            $person->first_name = $response->first_name ?? null;
            $person->last_name = $response->last_name ?? null;
            $person->amo_crm_id = $contactId;
            $person->save();

            $fields = AmoCrmSyncHelper::getFieldValues($response, 'Телефон');
            foreach ($fields as $phones) {
                foreach ($phones->values as $phone) {
                    if ($hasCompany) {
                        $dbContact = Contact::where('phone', $phone->value)
                            ->where('person_id', $person->id)
                            ->where('contactable_type', CrmEntity::class)
                            ->where('contactable_id', $this->deal->company->entity->id)
                            ->first();
                        if (!$dbContact) {
                            $dbContact = new Contact();
                            $dbContact->contactable_type = CrmEntity::class;
                            $dbContact->contactable_id = $this->deal->company->entity->id;
                            $dbContact->person_id = $person->id;
                            $dbContact->phone = $phone->value;
                        }
                        $dbContact->fio = $response->name;
                        $dbContact->owner_id = $this->deal->company->responsible_user_id;
                        $dbContact->save();
                        continue;
                    }
                    $dbContact = Contact::where('phone', $phone->value)
                        ->where('person_id', $person->id)
                        ->where('contactable_type', CrmDeal::class)
                        ->where('contactable_id', $this->deal->id)
                        ->first();
                    if (!$dbContact) {
                        $dbContact = new Contact();
                        $dbContact->contactable_type = CrmDeal::class;
                        $dbContact->contactable_id = $this->deal->id;
                        $dbContact->person_id = $person->id;
                        $dbContact->phone = $phone->value;
                    }
                    $dbContact->fio = $response->name;
                    $dbContact->owner_id = $this->deal->manager_user_id;
                    $dbContact->save();
                }
            }

            $fields = AmoCrmSyncHelper::getFieldValues($response, 'Email');
            foreach ($fields as $emails) {
                foreach ($emails->values as $email) {
                    if ($hasCompany) {
                        $dbContact = Contact::where('email', $email->value)
                            ->where('person_id', $person->id)
                            ->where('contactable_type', CrmEntity::class)
                            ->where('contactable_id', $this->deal->company->entity->id)
                            ->first();
                        if (!$dbContact) {
                            $dbContact = new Contact();
                            $dbContact->contactable_type = CrmEntity::class;
                            $dbContact->contactable_id = $this->deal->company->entity->id;
                            $dbContact->person_id = $person->id;
                            $dbContact->email = $email->value;
                        }
                        $dbContact->fio = $response->name;
                        $dbContact->owner_id = $this->deal->company->responsible_user_id;
                        $dbContact->save();
                        continue;
                    }
                    $dbContact = Contact::where('email', $email->value)
                        ->where('person_id', $person->id)
                        ->where('contactable_type', CrmDeal::class)
                        ->where('contactable_id', $this->deal->id)
                        ->first();
                    if (!$dbContact) {
                        $dbContact = new Contact();
                        $dbContact->contactable_type = CrmDeal::class;
                        $dbContact->contactable_id = $this->deal->id;
                        $dbContact->person_id = $person->id;
                        $dbContact->email = $email->value;
                    }
                    $dbContact->fio = $response->name;
                    $dbContact->owner_id = $this->deal->manager_user_id;
                    $dbContact->save();
                }
            }
        }
        $this->deal->is_sync = true;
        $this->deal->save();
    }
}
