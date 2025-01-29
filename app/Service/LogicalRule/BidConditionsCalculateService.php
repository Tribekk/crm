<?php

declare(strict_types=1);

namespace App\Service\LogicalRule;

use App\Enums\LogicalOperatorEnum;
use App\Models\Bids\Bid;
use App\Models\DTO\LogicalRuleDTO;
use App\Service\LogicalRule\RuleCalculates\AbstractRuleCalculate;
use Illuminate\Support\Collection;

class BidConditionsCalculateService
{
    /**
     * Вычисление логических выражений для заявки
     */
    public function __construct(
        private readonly Bid $bid
    )
    {

    }

    /**
     * Получить результат логического выражения для заявки
     *
     * @param Collection $rules
     *
     * @return bool
     */
    public function calculate(Collection $rules): bool
    {
        if ($rules->isEmpty()) {
            return true;
        }
        $rules = $rules->sortBy('order')->keyBy('order')->map(function (LogicalRuleDTO $rule) {
            $rule->result = $this->singleCalculate($rule);
            return $rule;
        });
        while ($rules->filter(fn(LogicalRuleDTO $rule) => $rule->operator == LogicalOperatorEnum::AND)->count() !== 0) {
            $rules = $this->conjunction($rules);
        }
        return !$rules->filter(fn(LogicalRuleDTO $rule) => $rule->result)->isEmpty();
    }

    /**
     * Получить результат одного правила
     *
     * @param LogicalRuleDTO $rule
     *
     * @return bool
     */
    private function singleCalculate(LogicalRuleDTO $rule): bool
    {
        /** @var AbstractRuleCalculate $calculator */
        $calculator = new ($rule->rule->getCalculateClass())($this->bid);
        return $calculator->check($rule);
    }

    /**
     * Вычисляем одну конъюнкцию (И)
     *
     * @param Collection $rules
     *
     * @return Collection
     */
    private function conjunction(Collection $rules): Collection
    {
        /** @var LogicalRuleDTO $last */
        $last = $rules->last(fn(LogicalRuleDTO $rule) => $rule->operator == LogicalOperatorEnum::AND);
        $previous = $this->previous($rules, $last);
        $rules = $rules->map(function (LogicalRuleDTO $rule) use ($previous, $last) {
            if (($previous->order ?? 0) === ($rule->order ?? 0)) {
                $rule->result = ($last->result ?? true) && ($previous->result ?? true);
            }
            return $rule;
        });
        $rules->pull($last->order);
        return $rules;
    }

    /**
     * Получить предыдущий элемент коллекции
     *
     * @param Collection     $collection
     * @param LogicalRuleDTO $item
     *
     * @return LogicalRuleDTO|null
     */
    private function previous(Collection $collection, LogicalRuleDTO $item): ?LogicalRuleDTO
    {
        return $collection->sortByDesc('order')->where('order', '<', $item->order)->first();
    }
}
