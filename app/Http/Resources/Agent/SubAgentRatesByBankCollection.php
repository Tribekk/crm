<?php

declare(strict_types=1);

namespace App\Http\Resources\Agent;

use App\Models\AgentRate;
use App\Enums\ContractTypeEnum;
use JetBrains\PhpStorm\ArrayShape;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class SubAgentRatesByBankCollection
 *
 * Информация о ставке суб-агента
 *
 * @mixin \App\Models\AgentRate
 *
 * @package App\Http\Resources\Agent
 * @author  yzen.dev
 */
class SubAgentRatesByBankCollection extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        $result = [];
        $rates = $this->resource['rates'];
        $supportedContractTypes = ContractTypeEnum::values();
        $byBankSlug = collect($rates)->groupBy(['bank_slug', 'type_product']);
        
        foreach ($byBankSlug as $bankSlug => $bankRates) {
            foreach ($supportedContractTypes as $contract) {
                $contractType = $contract->getValue();
                $result[$bankSlug][$contractType]['startRate'] = $bankRates[$contractType][0]['start_rate'] ?? AgentRate::AGENT_START_RATE;
                $result[$bankSlug][$contractType]['excess'] = $bankRates[$contractType][0]['excess'] ?? AgentRate::AGENT_EXCESS_PERCENT;
                $result[$bankSlug][$contractType]['typeProduct'] = $contractType;
                $result[$bankSlug][$contractType]['bankSlug'] = $bankSlug;
            }
        }
        
        return ['rates' => $result];
    }
    
}
