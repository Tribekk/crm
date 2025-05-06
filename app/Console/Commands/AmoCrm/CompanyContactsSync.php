<?php

namespace App\Console\Commands\AmoCrm;

use App\Models\Contact;
use App\Models\Person;
use App\Modules\Crm\Models\CrmCompany;
use App\Modules\Crm\Models\CrmEntity;
use App\Source\AmoCrm\AmoCrmSource;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\AmoCrmSync\Helper\AmoCrmSyncHelper;

/**
 *
 */
class CompanyContactsSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'amo-crm-contacts-sync';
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
        $companies = CrmCompany::whereNotNull('amo_crm_id')->get();
        $count = count($companies);
        foreach ($companies as $i => $company) {
            Log::debug('КОМПАНИЯ ' . $company->amo_crm_id);
            $this->line(($i + 1) . ' из ' . $count);
            $response = $source->getCompanyById($company->amo_crm_id);
            if (!$response || !($response->name ?? null)) {
                continue;
            }

            $contacts = $response->_embedded->contacts ?? [];
            foreach ($contacts as $contact) {
                $contactId = $contact->id ?? null;
                if (!$contactId) continue;

                $response = $source->getContact($contactId);
                if (!$response || !($response->name ?? null) || ($response->is_deleted ?? false)) {
                    continue;
                }
                Log::debug(' - найден контакт ' . $contactId);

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
    }
}
