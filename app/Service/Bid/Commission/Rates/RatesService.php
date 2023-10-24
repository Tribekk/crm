<?php

namespace App\Service\Bid\Commission\Rates;

use App\Models\BankConfig;
use App\Models\BankRate;
use App\Models\JSONStructures\BankRate\GridRow;
use App\Models\User;
use App\Service\Agent\UserRateService;
use App\Service\Bid\Commission\Rates\Dto\AgentRateForCalcDto;
use App\Service\Bid\Commission\Rates\Dto\ChooseRateDto;
use Illuminate\Support\Facades\Log;

class RatesService
{
    /**
     * Получить данные по ставкам для указанного пользователя
     *
     * @param \App\Models\Bid $bid
     *
     * @return array
     */
    public function getRate(ChooseRateDto $dto): AgentRateForCalcDto
    {
        $rate = (new UserRateService())->getActualRate($dto->userId, $dto->bankSlug, $dto->contractType);

        $resultRate = new AgentRateForCalcDto();

        if ($rate !== null) {
            $resultRate->cashbackPercent = $rate->cashback_percent;
            $resultRate->excessPercent = $rate->excess;
            $resultRate->rewardPercent = $rate->start_rate;
            $resultRate->integratorFactor = $rate->integrator_factor;

            return $resultRate;
        }

        /** @var BankConfig $bank */
        $bank = BankConfig::query()->where('bank_slug', '=', $dto->bankSlug)->first();

        /** @var BankRate $bankRate */
        $bankRate = $bank->rates()->where('type_product', '=', $dto->contractType)->first();

        if ($bankRate === null || $bankRate->grid->isEmpty()) {
            Log::warning('Не удалось подобрать ставку для банка ' . $dto->bankSlug, [
                'bankSlug' => $dto->bankSlug,
                'contractType' => $dto->contractType,
                'sum' => $dto->sum,
            ]);
            return $resultRate;
        }

        /** @var GridRow $rate */
        $rate = $bankRate->grid->getRatesForMaxSum($dto->sum);

        if ($rate === null) {
            Log::warning('Не удалось подобрать ставку для банка ' . $dto->bankSlug, [
                'bankSlug' => $dto->bankSlug,
                'contractType' => $dto->contractType,
                'sum' => $dto->sum,
            ]);

            return $resultRate;
        }

        $resultRate->cashbackPercent = $rate->cashbackPercent;
        $resultRate->excessPercent = $rate->excess;
        $resultRate->rewardPercent = $rate->rate;
        $resultRate->integratorFactor = $rate->integratorFactor;

        return $resultRate;
    }
}
