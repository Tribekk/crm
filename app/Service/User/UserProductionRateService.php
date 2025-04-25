<?php

declare(strict_types=1);

namespace App\Service\User;

use App\Helper\Helper;
use App\Models\User;
use App\Models\User\UserProductionRate;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class UserProductionRateService
 *
 * @package App\Service\User
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UserProductionRateService
{
    /**
     * @param array $userIds
     *
     * @return \Illuminate\Support\Collection
     */
    public function getByUsersAndPeriod(array $userIds, array $periods): \Illuminate\Support\Collection
    {
        $periods = array_map(fn($period) => "'$period'", $periods);
        $userIds = array_map(fn($id) => "'$id'", $userIds);
        return collect(DB::select("SELECT * FROM user_production_rates
            WHERE user_id IN (" . implode(',', $userIds) . ")
            AND CONCAT(year, '-', month) IN (" . implode(',', $periods) . ")"));
    }

    /**
     * @param User $user
     *
     * @return Collection
     */
    public function get(User $user): Collection
    {
        $this->addYear($user, Carbon::now()->year);
        return $user->productionRates;
    }

    /**
     * @param User $user
     * @param int  $year
     *
     * @return void
     */
    public function addYear(User $user, int $year): void
    {
        if ($user->productionRates->first(fn(UserProductionRate $rate) => $rate->year === $year)) {
            return;
        }
        $rates = [];
        for ($i = 1; $i <= 12; $i++) {
            $rates[] = [
                'user_id' => $user->id,
                'year' => $year,
                'month' => $i,
                'value' => Helper::numberOfWorkingDays(Carbon::parse("{$year}-{$i}-01")) * 8,
            ];
        }
        $user->productionRates()->createMany($rates);
        $user->refresh();
    }

    /**
     * @param string $id
     * @param int    $value
     *
     * @return void
     */
    public function update(string $id, int $value): void
    {
        $rate = UserProductionRate::find($id);
        $rate->value = $value;
        $rate->save();
    }
}
