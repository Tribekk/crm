<?php

declare(strict_types=1);

namespace App\Modules\Analytics\Http\Resources;

use App\Modules\Crm\Enums\DealAgentPaymentStatus;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealIssuedChannel;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealProfileType;
use App\Modules\Crm\Enums\DealSourceType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class PLAnalyticsResource
 *
 * @package App\Modules\Analytics\Http\Resources
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class PLAnalyticsResource extends JsonResource
{
    /**
     * @param Request $request
     *
     * @return array
     */
    public function toArray(Request $request): array
    {
        $agents = array_map(function ($agent) {
            return [
                'agent_name' => $agent['agent_name'],
                'agent_commission' => $agent['agent_commission'],
                'payment_status' => $agent['payment_status'] ? DealAgentPaymentStatus::from($agent['payment_status'])->getTitle() : '-',
            ];
        }, $this['agents']);
        return [
            'deal_id' => $this['deal_id'],
            'deal_title' => $this['deal_title'],
            'period' => $this['period'],
            'full_name' => $this['full_name'],
            'inn' => $this['inn'],
            'product_type' => $this['product_type'] ? DealProductType::from($this['product_type'])->getTitle() : '-',
            'paid_for' => $this['paid_for'],
            'issued_type' => $this['issued_channel'] ? DealIssuedChannel::from($this['issued_channel'])->getTitle() : '-',
            'profile_type' => $this['profile_type'] ? DealProfileType::from($this['profile_type'])->getTitle() : '-',
            'sum' => $this['sum'],
            'rate' => $this['rate'],
            'commission' => $this['commission'],
            'source_type' => $this['source_type'] ? DealSourceType::from($this['source_type'])->getTitle() : '-',
            'client_type' => $this['client_type'] === DealClientType::PAYMENT_PERFORMED->value ? 'повтор' : '',
            'income' => $this['income'],
            'manager_fio' => $this['manager_fio'],
            'income_manager' => $this['income_manager'],
            'leader_fio' => $this['leader_fio'],
            'income_leader' => $this['income_leader'],
            'company_income' => $this['company_income'],
            'agents' => $agents,
            'agents_count' => count($agents),
            'accounting_comment' => $this['accounting_comment'],
        ];
    }
}
