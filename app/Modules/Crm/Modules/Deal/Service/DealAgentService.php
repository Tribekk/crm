<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealAgent;

class DealAgentService
{
    public function __construct(
        private readonly CrmDeal $deal
    )
    {
    }

    /**
     * @param array $items
     *
     * @return void
     */
    public function sync(array $items): void
    {
        collect($items)
            ->filter(fn($item) => !empty($item['agent_id']) && !($item['removable'] ?? false))
            ->each(fn($item) => $this->updateOrCreate($item));
        $removable = collect($items)
            ->filter(fn($item) => !empty($item['id']) && ($item['removable'] ?? false))
            ->pluck('id');
        CrmDealAgent::whereIn('id', $removable)->delete();
    }

    /**
     * @param array $data
     *
     * @return CrmDealAgent
     */
    private function updateOrCreate(array $data): CrmDealAgent
    {
        return CrmDealAgent::updateOrCreate([
            'deal_id' => $this->deal->id,
            'agent_id' => $data['agent_id'],
        ], [
            'deal_id' => $this->deal->id,
            'agent_id' => $data['agent_id'],
            'commission' => $data['commission'],
            'payment_status' => $data['payment_status'],
        ]);
    }
}
