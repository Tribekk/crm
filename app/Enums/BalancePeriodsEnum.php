<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;
use Symfony\Component\Console\Exception\RuntimeException;

/**
 * @method static BalancePeriodsEnum POSSIBLE_LAST_QUARTER() - последний квартал предыдущего года, по которому банк может запросить данные с 1 января по 31 марта текущего года
 *
 * @method static BalancePeriodsEnum LAST_QUARTER() - последний доступный отчетный квартал
 * @method static BalancePeriodsEnum LAST_YEAR() - последний доступный отчетный год
 *
 * @method static BalancePeriodsEnum LAST_QUARTER_SUB_1() - квартал предшествующий BalancePeriodsEnum::LAST_QUARTER()
 * @method static BalancePeriodsEnum LAST_QUARTER_SUB_2() - квартал предшествующий BalancePeriodsEnum::LAST_QUARTER_SUB_1()
 * @method static BalancePeriodsEnum LAST_QUARTER_SUB_3() - квартал предшествующий BalancePeriodsEnum::LAST_QUARTER_SUB_2()
 * @method static BalancePeriodsEnum LAST_QUARTER_SUB_4() - квартал предшествующий BalancePeriodsEnum::LAST_QUARTER_SUB_3()
 *
 * @method static BalancePeriodsEnum LAST_YEAR_SUB_1() - год предшествующий BalancePeriodsEnum::LAST_YEAR()
 * @method static BalancePeriodsEnum LAST_YEAR_SUB_2() - год предшествующий BalancePeriodsEnum::LAST_YEAR_SUB_1()
 * @method static BalancePeriodsEnum LAST_YEAR_SUB_3() - год предшествующий BalancePeriodsEnum::LAST_YEAR_SUB_2()
 * @method static BalancePeriodsEnum LAST_YEAR_SUB_4() - год предшествующий BalancePeriodsEnum::LAST_YEAR_SUB_3()
 */
class BalancePeriodsEnum extends Enum
{
    public const  POSSIBLE_LAST_QUARTER = 'POSSIBLE_LAST_QUARTER';
    public const  LAST_QUARTER = 'LAST_QUARTER';
    public const  LAST_YEAR = 'LAST_YEAR';
    public const  LAST_QUARTER_SUB_1 = 'LAST_QUARTER_SUB_1';
    public const  LAST_QUARTER_SUB_2 = 'LAST_QUARTER_SUB_2';
    public const  LAST_QUARTER_SUB_3 = 'LAST_QUARTER_SUB_3';
    public const  LAST_QUARTER_SUB_4 = 'LAST_QUARTER_SUB_4';
    public const  LAST_YEAR_SUB_1 = 'LAST_YEAR_SUB_1';
    public const  LAST_YEAR_SUB_2 = 'LAST_YEAR_SUB_2';
    public const  LAST_YEAR_SUB_3 = 'LAST_YEAR_SUB_3';
    public const  LAST_YEAR_SUB_4 = 'LAST_YEAR_SUB_4';


    /**
     * @param int $amount
     *
     * @return BalancePeriodsEnum
     */
    public static function subQuarters(int $amount): self
    {
        return self::quarterValues()[$amount]
            ?? throw new RuntimeException('Нет подходящего квартального enum для индекса ' . $amount);
    }

    /**
     * @return array<BalancePeriodsEnum>
     */
    public static function quarterValues(): array
    {
        $result = [];
        foreach (self::values() as $enum) {
            $key = $enum->getKey();
            if ($key === 'POSSIBLE_LAST_QUARTER') {
                continue;
            }
            if (str_contains($key, 'QUARTER')) {
                $result[] = $enum;
            }
        }
        return $result;
    }

    /**
     * @param int $amount
     *
     * @return BalancePeriodsEnum
     */
    public static function subYears(int $amount): self
    {
        return self::yearValues()[$amount]
            ?? throw new RuntimeException('Нет подходящего годового enum для индекса ' . $amount);
    }

    /**
     * @return array<BalancePeriodsEnum>
     */
    public static function yearValues(): array
    {
        $result = [];
        foreach (self::values() as $enum) {
            $key = $enum->getKey();
            if (str_contains($key, 'YEAR')) {
                $result[] = $enum;
            }
        }
        return $result;
    }

}
