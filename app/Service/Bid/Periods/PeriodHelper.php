<?php

namespace App\Service\Bid\Periods;

use App\Enums\BalancePeriodsEnum;
use App\Helpers\Periods\Period;
use App\Helpers\Periods\PeriodManager;
use App\Source\Elfin\Enums\TaxationTypeEnum;
use App\Source\Elfin\Helpers\TaxationSystemMapper;

class PeriodHelper
{
    /**
     * квартал => последний месяц квартала
     */
    private const MAP = [
        '1' => '03',
        '2' => '06',
        '3' => '09',
        '4' => '12',
    ];

    /**
     * @param string $period
     *
     * @return Period
     */
    public static function convertForYofin(string $period): Period
    {
        [$year, $quarter] = explode('-', $period);

        $transformQuarter = array_search($quarter, self::MAP);

        return new Period($year, $transformQuarter);
    }

    /**
     * Получить номер квартала по последнему месяцу квартала
     *
     * @param string $lastMonthInQuarter
     * @return int
     */
    public static function quarterByLastMonth(string $lastMonthInQuarter): int
    {
        return array_search($lastMonthInQuarter, self::MAP);
    }

    /**
     * Период для банка
     * @param Period $period
     *
     * @return string
     *@example 2022-12
     *
     */
    public static function convertForBank(Period $period): string
    {
        return $period->year . '-' . self::MAP[$period->quarter];
    }

    /**
     * @param string $bidCreatedAt
     * @param string $taxForm
     * @return array
     * @throws \Exception
     */
    public static function getEnumPeriods(string $bidCreatedAt, string $taxForm): array
    {
        $taxForm = TaxationSystemMapper::getTaxSystem($taxForm);

        // для УСН всегда год и предыдущий год
        if ($taxForm === TaxationTypeEnum::USN) {
            return [
                BalancePeriodsEnum::LAST_YEAR => BalancePeriodsEnum::LAST_YEAR(),
                BalancePeriodsEnum::LAST_YEAR_SUB_1 => BalancePeriodsEnum::LAST_YEAR_SUB_1(),
            ];
        }

        if ($taxForm === TaxationTypeEnum::OSN) {
            $lastQuarterIsFour = (new PeriodManager($bidCreatedAt))->getByEnum(BalancePeriodsEnum::LAST_QUARTER())->quarter === 4;
            if ($lastQuarterIsFour) {
                return [
                    BalancePeriodsEnum::LAST_QUARTER => BalancePeriodsEnum::LAST_QUARTER(),
                    BalancePeriodsEnum::LAST_YEAR => BalancePeriodsEnum::LAST_YEAR(),
                ];
            } else {
                return [
                    BalancePeriodsEnum::LAST_QUARTER => BalancePeriodsEnum::LAST_QUARTER(),
                    BalancePeriodsEnum::LAST_YEAR => BalancePeriodsEnum::LAST_YEAR(),
                    BalancePeriodsEnum::LAST_QUARTER_SUB_4 => BalancePeriodsEnum::LAST_QUARTER_SUB_4(),
                ];
            }
        }

        throw new \Exception('Invalid tax form');
    }
}
