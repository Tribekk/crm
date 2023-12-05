<?php

declare(strict_types=1);

namespace App\Service\Bid\Commission;

use App\Models\Bids\Bid;
use App\Service\Bid\Commission\AgentCommission\AgentCalcDto;
use App\Service\Bid\Commission\AgentCommission\AgentCalculator;
use App\Service\Bid\Commission\AgentCommission\AgentCommissionResultDto;
use App\Service\Bid\Commission\Rates\Dto\ChooseRateDto;
use App\Service\Bid\Commission\Rates\RatesService;
use Illuminate\Support\Facades\Log;

/**
 * Class AgentCommissionFacade
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class AgentCommissionFacade
{
    /**
     * @param \App\Models\Bid $bid
     *
     * @return AgentCommissionResultDto
     */
    public static function calc(Bid $bid): AgentCommissionResultDto
    {
        if (isset($bid->commission->sub_rewards->agent->customRatePercent)) {
            $rewardPercent = $bid->commission->sub_rewards->agent->customRatePercent;
            $excessPercent = $bid->commission->sub_rewards->agent->customExcessPercent;
        } else {
            $ratesService = new RatesService();

            $dto = new ChooseRateDto();
            $dto->userId = $bid->user->id;
            $dto->contractType = $bid->contract_type;
            $dto->bankSlug = $bid->bank_slug;
            $dto->sum = $bid->exec_sum;

            $agentRate = $ratesService->getRate($dto);
            $rewardPercent = $agentRate->rewardPercent;
            $excessPercent = $agentRate->excessPercent;
        }

        $input = new AgentCalcDto();
        $input->rewardPercent = $rewardPercent;
        $input->excessPercent = $excessPercent;
        $input->bankCommission = $bid->commission->basic_commission - $bid->commission->yocoin_used;
        $input->finalCommission = $bid->commission->final_commission;

        $calculator = new AgentCalculator($input);
        return $calculator->calculate();
    }

}
