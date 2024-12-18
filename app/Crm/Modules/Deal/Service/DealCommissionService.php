<?php

namespace App\Crm\Modules\Deal\Service;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealAgent;
use App\Crm\Models\CrmDealCommission;
use App\Crm\Modules\Deal\Dto\SaveDeal\CommissionDto;
use JetBrains\PhpStorm\NoReturn;

class DealCommissionService
{
    private CrmDealCommission $commission;

    public function __construct(
        private readonly CrmDeal $deal
    )
    {
        if (!$this->deal->commission) {
            $this->commission = CrmDealCommission::create(['deal_id' => $this->deal->id]);
        } else {
            $this->commission = $this->deal->commission;
        }
    }

    /**
     * @param CommissionDto $dto
     *
     * @return void
     */
    public function calc(CommissionDto $dto): void
    {
        $this->commission->rate = $dto->rate;
        $this->commission->commission = $dto->commission;
        $this->commission->budget_company = $dto->budgetCompany;
        $this->commission->budget = $dto->budget;
        $this->commission->budget_payment_status = $dto->budgetPaymentStatus;

        if ($this->deal->dealAgents->isNotEmpty()) {
            $this->commission->agents_commission = $this->deal->dealAgents->sum('commission');
        }
        $this->commission->save();
    }
}
