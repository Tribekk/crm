<?php

namespace App\Console\Commands\AmoCrm;

use App\Models\Contact;
use App\Models\Person;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmEntity;
use App\Source\AmoCrm\AmoCrmSource;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\AmoCrmSync\Helper\AmoCrmSyncHelper;

/**
 *
 */
class DealContactsSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'amo-crm-deal-contacts-sync';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Синхронизация контактов с АМО СРМ';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $source = new AmoCrmSource();
        $deals = CrmDeal::whereNotNull('amo_crm_id')
            ->where(function ($query) {
                $query->whereNull('is_sync');
                $query->orWhere('is_sync', false);
            })
            ->get();
        $count = count($deals);
        $this->line('Найдено сделок: ' . $count);
        /**
         * @var int $i
         * @var CrmDeal $deal
         */
        foreach ($deals as $i => $deal) {
            $hasCompany = !empty($deal->company ?? null);
            Log::channel('temp')->debug($deal->amo_crm_id);
            $this->line(($i + 1) . ' из ' . $count);
            $response = $source->getLeadById($deal->amo_crm_id);
            if (!$response || empty($response->_embedded->contacts ?? [])) {
                $this->sync($deal);
                continue;
            }

            $contacts = $response->_embedded->contacts;
            foreach ($contacts as $contact) {
                $contactId = $contact->id ?? null;
                if (!$contactId) continue;

                $response = $source->getContact($contactId);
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
                                ->where('contactable_id', $deal->company->entity->id)
                                ->first();
                            if (!$dbContact) {
                                $dbContact = new Contact();
                                $dbContact->contactable_type = CrmEntity::class;
                                $dbContact->contactable_id = $deal->company->entity->id;
                                $dbContact->person_id = $person->id;
                                $dbContact->phone = $phone->value;
                            }
                            $dbContact->fio = $response->name;
                            $dbContact->owner_id = $deal->company->responsible_user_id;
                            $dbContact->save();
                            continue;
                        }
                        $dbContact = Contact::where('phone', $phone->value)
                            ->where('person_id', $person->id)
                            ->where('contactable_type', CrmDeal::class)
                            ->where('contactable_id', $deal->id)
                            ->first();
                        if (!$dbContact) {
                            $dbContact = new Contact();
                            $dbContact->contactable_type = CrmDeal::class;
                            $dbContact->contactable_id = $deal->id;
                            $dbContact->person_id = $person->id;
                            $dbContact->phone = $phone->value;
                        }
                        $dbContact->fio = $response->name;
                        $dbContact->owner_id = $deal->manager_user_id;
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
                                ->where('contactable_id', $deal->company->entity->id)
                                ->first();
                            if (!$dbContact) {
                                $dbContact = new Contact();
                                $dbContact->contactable_type = CrmEntity::class;
                                $dbContact->contactable_id = $deal->company->entity->id;
                                $dbContact->person_id = $person->id;
                                $dbContact->email = $email->value;
                            }
                            $dbContact->fio = $response->name;
                            $dbContact->owner_id = $deal->company->responsible_user_id;
                            $dbContact->save();
                            continue;
                        }
                        $dbContact = Contact::where('email', $email->value)
                            ->where('person_id', $person->id)
                            ->where('contactable_type', CrmDeal::class)
                            ->where('contactable_id', $deal->id)
                            ->first();
                        if (!$dbContact) {
                            $dbContact = new Contact();
                            $dbContact->contactable_type = CrmDeal::class;
                            $dbContact->contactable_id = $deal->id;
                            $dbContact->person_id = $person->id;
                            $dbContact->email = $email->value;
                        }
                        $dbContact->fio = $response->name;
                        $dbContact->owner_id = $deal->manager_user_id;
                        $dbContact->save();
                    }
                }
            }
            $this->sync($deal);
        }
    }

    private function sync(CrmDeal $deal)
    {
        $deal->is_sync = true;
        $deal->save();
    }
}
