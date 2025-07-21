<?php

namespace App\Service\Calculator;

use App\Models\Calculator\CalculateBank;
use App\Models\Calculator\CalculateCustomer;
use App\Models\Calculator\CalculateRule;
use App\Modules\Crm\Models\CrmDeal;

class BankCalculatorService
{
    public function calculate(string $dealId): array
    {
        // 1. Получаем сделку и заказчика
        $deal = CrmDeal::with('beneficiary')->findOrFail($dealId);

        $inn = $deal->beneficiary?->inn;
        $ogrn = $deal->beneficiary?->ogrn;

        if (!$inn || !$ogrn) {
            // если нет данных о заказчике — просто возвращаем все банки
            return CalculateBank::all()->toArray();
        }

        // 2. Проверяем, есть ли заказчик в calculate_customers
        $customer = CalculateCustomer::where('inn', $inn)->where('ogrn', $ogrn)->first();

        if (!$customer) {
            return CalculateBank::all()->toArray();
        }

        // 3. Ищем все правила для этого заказчика
        $rules = CalculateRule::where('calculate_customer_id', $customer->id)->get();

        // 4. Получаем список всех банков
        $banks = CalculateBank::all()->keyBy('id');

        $matchedBanks = [];

        foreach ($rules as $rule) {
            $bank = $banks->get($rule->calculate_bank_id);

            if (!$bank) {
                continue;
            }

            // ЧС — пропускаем
            if ($rule->is_block) {
                continue;
            }

            // Проверка условий (сумма, срок, типы)
            $sum = $deal->exec_sum;
            $period = $deal->warranty_end_date?->diffInDays(now());
            $type = $deal->product_type?->value;
            $purpose = $deal->product_purpose?->value;

            if (
                (!is_null($rule->sum_min) && $sum < $rule->sum_min) ||
                (!is_null($rule->sum_max) && $sum > $rule->sum_max) ||
                (!is_null($rule->period_min) && $period < $rule->period_min) ||
                (!is_null($rule->period_max) && $period > $rule->period_max) ||
                (!empty($rule->product_types) && !in_array($type, $rule->product_types)) ||
                (!empty($rule->product_purposes) && !in_array($purpose, $rule->product_purposes))
            ) {
                continue;
            }

            $matchedBanks[$bank->id] = [
                'bank' => $bank,
                'rate' => $rule->rate ?? $bank->rate,
            ];
        }

        // Добавляем банки без правил
        foreach ($banks as $bank) {
            if (isset($matchedBanks[$bank->id])) {
                continue;
            }

            // Если на банк нет правила — он подходит по-умолчанию
            $hasRule = $rules->contains('calculate_bank_id', $bank->id);
            if (!$hasRule) {
                $matchedBanks[$bank->id] = [
                    'bank' => $bank,
                    'rate' => $bank->rate,
                ];
            }
        }

        return array_values($matchedBanks);
    }
}
