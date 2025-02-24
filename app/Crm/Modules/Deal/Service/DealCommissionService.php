<?php

namespace App\Crm\Modules\Deal\Service;

use App\Crm\Enums\ActiveClientState;
use App\Crm\Enums\DealSourceType;
use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealCommission;
use App\Crm\Modules\Deal\Dto\SaveDeal\CommissionDto;
use Illuminate\Contracts\Database\Query\Builder;

class DealCommissionService
{
    private const MANAGER_PERCENT = 10;
    private const SENIORITY_MANAGER_PERCENT = 25;
    private const SENIORITY_MANAGER_INCREASED_PERCENT = 30;
    private const LEADER_PERCENT = 8;
    private const LEADER_INCREASED_PERCENT = 13;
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
    public function calculate(CommissionDto $dto): void
    {
        $this->commission->rate = $dto->rate;
        $this->commission->commission = $dto->commission;
        $this->commission->commission_payment_status = $dto->commissionPaymentStatus ?? null;
        $this->commission->budget = $dto->budget;
        $this->commission->budget_payment_status = $dto->budgetPaymentStatus ?? null;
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
        $this->commission->budget_company = $this->commission->commission + $this->commission->budget;
        $this->commission->income = $this->getIncome();
        $this->commission->income_manager = $this->getIncomeManager();
        $this->commission->income_leader = $this->getIncomeLeader();
        $this->commission->net_income = $this->getNetIncome();
        $this->commission->vat = $this->getVat();
        $this->commission->price = $this->getPrice();
        $this->commission->vat_sum = $this->getVatSum();
        $this->commission->save();
    }

    /**
     * Доход: комиссия - комиссии агентов
     * @return float
     */
    private function getIncome(): float
    {
        return $this->commission->commission - $this->commission->agents_commission;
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
        return $this->isIncreasedPercent()
            ? $this->commission->income * (self::SENIORITY_MANAGER_INCREASED_PERCENT / 100)
            : $this->commission->income * (self::SENIORITY_MANAGER_PERCENT / 100);
    }

    /**
     * Есть ли по сделке повышенный процент
     *
     * @return bool
     */
    private function isIncreasedPercent(): bool
    {
        // Если источник: любой из РОП
        if (in_array($this->deal->source_type, [
            DealSourceType::AGENTS_ROP,
            DealSourceType::DIRECT_ROP,
            DealSourceType::RECOMMENDATIONS_ROP,
            DealSourceType::TS_ROP,
        ])) {
            return false;
        }
        // Все выдачи по новым клиентам со статусом прямой/рекомендация/холодный/вход до 22 обзвон при условии,
        // что не было выплат агенту
        if (in_array($this->deal->source_type, [
                DealSourceType::DIRECT,
                DealSourceType::RECOMMENDATIONS,
                DealSourceType::COLD_DIAL,
                DealSourceType::TS,
                DealSourceType::ENTRY_22,
            ]) && empty($this->commission->agents_commission)) {
            return true;
        }
        // Если для данного агента первая сделка по клиенту уже была и агент ничего себе не взял
        if ($this->isEmptyAgentCommissionForFirstDeal()) {
            return true;
        }
        return false;
    }

    /**
     * Ищем первую сделку для этого агента/агентов по данному клиенту
     * и проверяем, взял ли он/они себе комиссию
     *
     * @return bool
     */
    private function isEmptyAgentCommissionForFirstDeal(): bool
    {
        foreach ($this->deal->dealAgents as $agent) {
            /** @var CrmDeal $firstDeal */
            $firstDeal = $agent->deal()
                ->with(['company'])
                ->where('state', ActiveClientState::PAID->value)
                ->whereHas('company', function (Builder $query) {
                    $query->where('inn', $this->deal->company->inn);
                    $query->where('ogrn', $this->deal->company->ogrn);
                })
                ->whereNot('id', $this->deal->id)
                ->orderBy('paid_for')
                ->first();
            if (!$firstDeal || !empty($firstDeal->commission->agents_commission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * ЗП РОП
     * @return float
     */
    private function getIncomeLeader(): float
    {
        // Если источник: любой из РОП
        if (in_array($this->deal->source_type, [
            DealSourceType::AGENTS_ROP,
            DealSourceType::DIRECT_ROP,
            DealSourceType::RECOMMENDATIONS_ROP,
            DealSourceType::TS_ROP,
        ])) {
            return $this->commission->income * (self::LEADER_INCREASED_PERCENT / 100);
        }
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

    /**
     * Размер НДС, %
     *
     * @return float
     */
    private function getVat(): float
    {
        return $this->deal->organization->vat ?? 0;
    }

    /**
     * Стоимость услуг, без учета НДС
     *
     * @return float
     */
    private function getPrice(): float
    {
        return $this->commission->budget / (1 + ($this->commission->vat / 100));
    }

    /**
     * Размер НДС, руб.
     *
     * @return float
     */
    private function getVatSum(): float
    {
        return $this->commission->price * ($this->commission->vat / 100);
    }
}
