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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Modules\AmoCrmSync\Dto\LeadDto;
use Ramsey\Uuid\Uuid;

/**
 * Class LeadSyncService
 *
 * @package Modules\AmoCrmSync
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class LeadTaskSyncService
{
    private AmoCrmSource $source;

    public function __construct(private readonly int $leadId)
    {
        $this->source = new AmoCrmSource();
    }

    /**
     * @return void
     */
    public function start(): void
    {
        $page = 1;
        do {
            $response = $this->source->getLeads([
                'filter' => ['created_at' => ['from' => $this->from->timestamp, 'to' => $this->to->timestamp]],
                'order' => ['created_at' => ['desc']],
                'page' => $page
            ]);
            $leads = collect($response->_embedded->leads ?? []);
            $this->parseLeads(collect($response->_embedded->leads ?? []));
            $page += 1;
        } while ($leads->isNotEmpty());
    }
}
