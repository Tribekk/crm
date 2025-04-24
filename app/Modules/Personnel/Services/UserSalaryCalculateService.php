<?php

namespace App\Modules\Personnel\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

readonly class UserSalaryCalculateService
{
    public function __construct(private User $user)
    {
    }

    /**
     * Подсчет зарплаты для сотрудника
     *
     * @param Carbon $period
     *
     * @return void
     */
    public function calculate(Carbon $period, Collection $incomes): void
    {
        $date = $this->user->date_employment->clone()->startOfMonth();
        $periods = [];
        $sumIncome = 0;
        do {
            $incomeItem = $incomes->first(fn($item) => $item->period === $date->format('Y-m-d'));
            $income = (float)($incomeItem->income ?? 0);
            $sumIncome += $income;
            $periods[] = [
                'period' => $date->format('Y-m-d'),
                'income' => $income,
                'sumIncome' => $sumIncome
            ];
            $date->addMonth();
        } while ($period >= $date);
        // dd($periods);
    }
}
