<?php

namespace App\Crm\Modules\Deal\Service;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealCommission;
use App\Crm\Modules\Deal\Dto\SaveDeal\CommissionDto;

class DealCommissionService
{
    private CrmDealCommission $commission;

    private CONST MANAGER_PERCENT = 10;
    private CONST SENIORITY_MANAGER_PERCENT = 25;
    private CONST LEADER_PERCENT = 8;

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
    public function calculate(CommissionDto $dto): void
    {
        $this->commission->rate = $dto->rate;
        $this->commission->commission = $dto->commission;
        $this->commission->budget_company = $dto->budgetCompany;
        $this->commission->budget = $dto->budget;
        $this->commission->budget_payment_status = $dto->budgetPaymentStatus;
        $this->recalculate();
    }

    /**
     * @return void
     */
    public function recalculate(): void
    {
        if ($this->deal->dealAgents->isNotEmpty()) {
            $this->commission->agents_commission = $this->deal->dealAgents->sum('commission');
        }
        $this->commission->income = $this->getIncome();
        $this->commission->income_manager = $this->getIncomeManager();
        $this->commission->income_leader = $this->getIncomeLeader();
        $this->commission->net_income = $this->getNetIncome();
        $this->commission->save();
    }

    /**
     * Доход: комиссия - комиссии агентов
     * @return float
     */
    private function getIncome(): float
    {
        return max($this->commission->commission - $this->commission->agents_commission, 0);
    }

    /**
     * ЗП Менеджера
     *
     * @return float
     */
    private function getIncomeManager(): float
    {
        if (!($this->deal->manager->is_seniority ?? false)) {
            return $this->commission->income * (self::MANAGER_PERCENT / 100);
        }
        return $this->commission->income * (self::SENIORITY_MANAGER_PERCENT / 100);
    }

    /**
     * ЗП РОП
     * @return float
     */
    private function getIncomeLeader(): float
    {
        return $this->commission->income * (self::LEADER_PERCENT / 100);
    }

    /**
     * Чистый доход компании (доход - ЗП менеджера - ЗП РОП)
     *
     * @return float
     */
    private function getNetIncome(): float
    {
        return $this->commission->income - $this->commission->income_manager - $this->commission->income_leader;
    }
}
