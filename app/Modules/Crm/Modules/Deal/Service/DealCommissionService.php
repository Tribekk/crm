<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealCommission;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\CommissionDto;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Support\Facades\Log;

class DealCommissionService
{
    /** @var int Процент менеджера */
    private const MANAGER_PERCENT = 10;

    /** @var int Повышенный процент менеджера */
    private const MANAGER_INCREASED_PERCENT = 15;

    /** @var int Процент менеджера, если есть выслуга лет */
    private const SENIORITY_MANAGER_PERCENT = 25;

    /** @var int Повышенный процент менеджера, если есть выслуга лет */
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
     * @param CommissionDto|null $dto
     *
     * @return void
     */
    public function calculate(CommissionDto|null $dto = null): void
    {
        if ($dto) {
            $this->commission->rate = $dto->rate;
            $this->commission->commission = $dto->commission;
            $this->commission->budget = $dto->budget;
            $this->commission->budget_paid_for = $dto->budgetPaidFor ?? null;
        }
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
        $this->commission->budget_company = ($this->commission->commission + $this->commission->budget) - $this->commission->agents_commission;
        // Признак: нет ананаса. Комиссия агента будет вычитаться из КВ, а не из ананаса
        $this->commission->is_budget_empty = empty($this->commission->budget) && empty($this->commission->budget_paid_for);
        $this->commission->income_by_budget = $this->getIncomeByBudget();
        $this->commission->income_manager_by_budget = round($this->getIncomeManager($this->commission->income_by_budget), 2);
        $this->commission->income_leader_by_budget = round($this->getIncomeLeader($this->commission->income_by_budget), 2);
        $this->commission->net_income_by_budget = round($this->getNetIncomeByBudget(), 2);
        $this->commission->income_by_commission = $this->getIncomeByCommission();
        $this->commission->income_manager_by_commission = round($this->getIncomeManager($this->commission->income_by_commission), 2);
        $this->commission->income_leader_by_commission = round($this->getIncomeLeader($this->commission->income_by_commission), 2);
        $this->commission->net_income_by_commission = round($this->getNetIncomeByCommission(), 2);
        $this->commission->income = $this->commission->income_by_budget + $this->commission->income_by_commission;
        $this->commission->income_manager = $this->commission->income_manager_by_budget + $this->commission->income_manager_by_commission;
        $this->commission->income_leader = $this->commission->income_leader_by_budget + $this->commission->income_leader_by_commission;
        $this->commission->net_income = $this->commission->net_income_by_budget + $this->commission->net_income_by_commission;
        $this->commission->vat = $this->getVat();
        $this->commission->price = $this->getPrice();
        $this->commission->vat_sum = $this->getVatSum();
        $this->commission->save();
    }

    /**
     * Доход: комиссия
     * @return float
     */
    private function getIncomeByCommission(): float
    {
        return $this->commission->is_budget_empty
            ? ($this->commission->commission ?? 0.0)  - $this->commission->agents_commission
            : ($this->commission->commission ?? 0.0);
    }

    /**
     * ЗП Менеджера
     *
     * @param float $income
     *
     * @return float
     */
    private function getIncomeManager(float $income): float
    {
        $isIncreasedPercent = $this->isIncreasedPercent();
        $percent = $isIncreasedPercent ? self::MANAGER_INCREASED_PERCENT : self::MANAGER_PERCENT;
        if (($this->deal->manager->is_seniority ?? false)) {
            $percent = $isIncreasedPercent ? self::SENIORITY_MANAGER_INCREASED_PERCENT : self::SENIORITY_MANAGER_PERCENT;
            return $income * ($percent / 100);
        }
        Log::debug("[ЗП менеджера]:" . PHP_EOL
            . "    - выслуга: нет" . PHP_EOL
            . "    - повышение: " . ($isIncreasedPercent ? 'да' : 'нет')) . PHP_EOL
        . " => {$income} * {$percent}% = " . ($income * ($percent / 100));
        return $income * ($percent / 100);
    }

    /**
     * Есть ли по сделке повышенный процент
     *
     * @return bool
     */
    private function isIncreasedPercent(): bool
    {
        $debug = "Вычисляем повышающий коэффициент [{$this->deal->id}]:" . PHP_EOL;
        // Если источник: любой из РОП
        if (in_array($this->deal->source_type, [
            DealSourceType::AGENTS_ROP,
            DealSourceType::DIRECT_ROP,
            DealSourceType::RECOMMENDATIONS_ROP,
        ])) {
            Log::debug($debug . "- [Если источник: любой из РОП] - ДА => 25%");
            return false;
        }
        $debug .= "- [Если источник: любой из РОП] - НЕТ" . PHP_EOL;
        // Если у сделки источник - "Вход" и она заведена после 1 июля 2024 года
        if ($this->deal->source_type === DealSourceType::ENTRY && $this->deal->created_at >= Carbon::parse('2024-07-01 00:00:00')) {
            Log::debug($debug . "- [Если у сделки источник - \"Вход\" и она заведена после 1 июля 2024 года] - ДА => 25%");
            return false;
        }
        $debug .= "- [Если у сделки источник - \"Вход\" и она заведена после 1 июля 2024 года] - НЕТ" . PHP_EOL;
        // Существует ли для этого клиента сделка, заведенная после 1 июля 2024 года с источником "Вход"
        if ($this->hasSourceTypeEntryAndCreatedAfterJuly()) {
            Log::debug($debug . "- [Существует ли для этого клиента сделка, заведенная после 1 июля 2024 года с источником \"Вход\"] - ДА => 25%");
            return false;
        }
        $debug .= "- [Существует ли для этого клиента сделка, заведенная после 1 июля 2024 года с источником \"Вход\"] - НЕТ" . PHP_EOL;
        // Если клиент "постоянный" (до 01.07.2022 выдали 2 или более раз)
        if ($this->isRegularCustomer()) {
            Log::debug($debug . "- [Постоянный клиент] - ДА => 25");
            return false;
        }
        $debug .= "- [Постоянный клиент] - НЕТ" . PHP_EOL;
        // Любая вторая сделка, со статусом прямой/рекомендация/холодный обзвон
        if ($this->isReissue()) {
            Log::debug($debug . "- [Любая вторая сделка, со статусом прямой/рекомендация/холодный обзвон] - ДА => 30%");
            return true;
        }
        $debug .= "- [Любая вторая сделка, со статусом прямой/рекомендация/холодный обзвон] - НЕТ" . PHP_EOL;
        // Все выдачи по новым клиентам со статусом прямой/рекомендация/холодный обзвон/вход до 22 при условии,
        // что не было выплат агенту
        if (in_array($this->deal->source_type, [
                DealSourceType::DIRECT,
                DealSourceType::RECOMMENDATIONS,
                DealSourceType::COLD_DIAL,
                DealSourceType::ENTRY_22,
            ]) && empty($this->commission->agents_commission)) {
            Log::debug($debug . "- [Все выдачи по новым клиентам со статусом прямой/рекомендация/холодный обзвон/вход до 22 при условии, что не было выплат агенту] - ДА => 30%");
            return true;
        }
        $debug .= "- [Все выдачи по новым клиентам со статусом прямой/рекомендация/холодный обзвон/вход до 22 при условии, что не было выплат агенту] - НЕТ" . PHP_EOL;
        // Если для данного агента первая сделка по клиенту уже была и агент ничего себе не взял
        if ($this->isEmptyAgentCommissionForFirstDeal()) {
            Log::debug($debug . "- [Если для данного агента первая сделка по клиенту уже была и агент ничего себе не взял] - ДА => 30%");
            return true;
        }
        Log::debug($debug . "- [Если для данного агента первая сделка по клиенту уже была и агент ничего себе не взял] - НЕТ => 25%" . PHP_EOL);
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
        if (empty($this->deal->company)) {
            return false;
        }
        foreach ($this->deal->dealAgents as $dealAgent) {
            /** @var CrmDeal $firstDeal */
            $firstDeal = $dealAgent->agent->deals()
                ->with(['company'])
                ->whereHas('state', function (Builder $query) {
                    $query->where('name', 'PAID');
                })
                ->whereHas('company', function (Builder $query) {
                    $query->where('inn', $this->deal->company->inn);
                    $query->where('ogrn', $this->deal->company->ogrn);
                })
                 ->whereNot('crm_deals.id', $this->deal->id)
                 ->orderBy('crm_deals.paid_for')
                ->first();
            if (!$firstDeal || !empty($firstDeal->commission->agents_commission)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Существует ли для этого клиента сделка, заведенная после 1 июля 2024 года с источником "Вход"
     *
     * @return bool
     */
    private function hasSourceTypeEntryAndCreatedAfterJuly(): bool
    {
        return CrmDeal::where('company_id', $this->deal->company_id)
            ->where('created_at', '>=', '2024-07-01 00:00:00')
            ->where('source_type', DealSourceType::ENTRY)
            ->whereHas('state', function (Builder $query) {
                $query->where('name', 'PAID');
            })
            ->where('manager_user_id', $this->deal->manager_user_id)
            ->whereNot('id', $this->deal->id)
            ->exists();
    }

    /**
     * Проверка клиента на статус "постоянный":
     * Если клиенту до 01.07.2022 года было выдано 2 или более гарантий
     *
     * @return bool
     */
    private function isRegularCustomer(): bool
    {
        return CrmDeal::where('company_id', $this->deal->company_id)
                ->where('paid_for', '<', '2022-07-01 00:00:00')
                ->whereHas('state', function (Builder $query) {
                    $query->where('name', 'PAID');
                })
                ->whereNot('id', $this->deal->id)
                ->count() > 1;
    }

    /**
     * Проверка на повторную выдачу:
     * Любая вторая сделка, со статусом прямой/рекомендация/холодный обзвон, выданная после 01.07.2022 года
     * Первая выдача могла быть с 2017 года по 01.07.2022г
     *
     * @return bool
     */
    private function isReissue(): bool
    {
        return CrmDeal::where('company_id', $this->deal->company_id)
            ->where('created_at', '>=', '2022-07-01 00:00:00')
            ->whereHas('state', function (Builder $query) {
                $query->where('name', 'PAID');
            })
            ->where('manager_user_id', $this->deal->manager_user_id)
            ->whereIn('source_type', [
                DealSourceType::DIRECT->value,
                DealSourceType::RECOMMENDATIONS->value,
                DealSourceType::COLD_DIAL->value
            ])
            ->whereNot('id', $this->deal->id)
            ->exists() && in_array($this->deal->source_type, [
                DealSourceType::DIRECT,
                DealSourceType::RECOMMENDATIONS,
                DealSourceType::COLD_DIAL
            ]);
    }

    /**
     * ЗП РОП
     *
     * @param float $income
     *
     * @return float
     */
    private function getIncomeLeader(float $income): float
    {
        if (empty($this->deal->manager->department->leader_user_id ?? null)) {
            return 0;
        }
        // Если источник: любой из РОП
        if (in_array($this->deal->source_type, [
            DealSourceType::AGENTS_ROP,
            DealSourceType::DIRECT_ROP,
            DealSourceType::RECOMMENDATIONS_ROP,
        ])) {
            return $income * (self::LEADER_INCREASED_PERCENT / 100);
        }
        return $income * (self::LEADER_PERCENT / 100);
    }

    /**
     * Чистый доход компании (доход - ЗП менеджера - ЗП РОП)
     *
     * @return float
     */
    private function getNetIncomeByCommission(): float
    {
        return $this->commission->income_by_commission
            - $this->commission->income_manager_by_commission
            - $this->commission->income_leader_by_commission;
    }

    /**
     * Доход: бюджет - комиссии агентов
     * @return float
     */
    private function getIncomeByBudget(): float
    {
        return $this->commission->is_budget_empty
            ? ($this->commission->budget ?? 0.0)
            : ($this->commission->budget ?? 0.0) - $this->commission->agents_commission;
    }

    /**
     * Чистый доход компании (доход - ЗП менеджера - ЗП РОП)
     *
     * @return float
     */
    private function getNetIncomeByBudget(): float
    {
        return $this->commission->income_by_budget
            - $this->commission->income_manager_by_budget
            - $this->commission->income_leader_by_budget;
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
