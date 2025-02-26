<?php

namespace Modules\AmoCrmSync;

use App\Crm\Models\CrmCompany;
use App\Crm\Models\CrmEntity;
use App\Jobs\EntityFullData\CrmCompanyFullData;
use App\Models\Contact;
use App\Models\Entity\Entity;
use App\Source\AmoCrm\AmoCrmSource;
use App\Source\Broker\BrokerSource;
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
            // Log::channel('lead-sync')->info('- EMPTY AMO CRM ID');
            return null;
        }
        $company = CrmCompany::where('amo_crm_id', $this->companyId)->first();
        if ($company) {
            return $company;
        }

        $response = $this->source->getCompanyById($this->companyId);
        if (!$response || !($response->name ?? null)) {
            // Log::channel('lead-sync')->info('- EMPTY AMO CRM COMPANY');
            return null;
        }

        $inn = $this->getInn($response);
        if (!$inn) {
            return null;
        }

        $company = CrmCompany::where('inn', $inn)->first();
        if ($company) {
            $company->amo_crm_id = $this->companyId;
            $company->save();
            CrmCompanyFullData::dispatch($company->entity);
            return $company;
        }

        $responsibleUser = AmoCrmSyncHelper::getOrCreateUser($response->responsible_user_id);
        $creatorUser = AmoCrmSyncHelper::getOrCreateUser($response->created_by);
        if (!$responsibleUser) {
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

        if (empty($brokerCompany->ogrn)) {
            // Log::channel('lead-sync')->info('- EMPTY OGRN COMPANY: ' . $inn);
            return null;
        }

        $entity = new Entity();
        $entity->broker_id = $response->id;
        $entity->full_name = $response->name;
        $entity->short_name = $response->name;
        $entity->inn = $inn;
        $entity->ogrn = $brokerCompany->ogrn;
        $entity->save();

        $phone = AmoCrmSyncHelper::getFieldValue($response, 'Телефон');
        $email = AmoCrmSyncHelper::getFieldValue($response, 'Email');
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
        $company->amo_crm_id = $this->companyId;
        $company->save();
        CrmCompanyFullData::dispatch($company->entity);

        return $company;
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
            // Log::channel('lead-sync')->info('- INN FAIL: ' . $this->companyId . ' | ' . strlen($inn));
            return null;
        }

        return $inn;
    }
}
