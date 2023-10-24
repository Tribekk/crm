<?php

namespace App\Service\Bid\Periods;

use Carbon\Carbon;
use App\Enums\BalancePeriodsEnum;
use Symfony\Component\Console\Exception\RuntimeException;

/**
 *
 */
class PeriodManager
{
    /**
     * @param null|\Carbon\Carbon|string $date
     */
    public function __construct(private Carbon|string|null $date = null)
    {
        if ($date === null) {
            $this->date = now();
        } else {
            $this->date = Carbon::parse($date);
        }
    }

    /**
     * @param BalancePeriodsEnum $enum
     *
     * @return Period
     */
    public function getByEnum(BalancePeriodsEnum $enum): Period
    {
        $value = $enum->getValue();

        return match ($value) {
            BalancePeriodsEnum::POSSIBLE_LAST_QUARTER => $this->getPossibleLastQuarter(),
            BalancePeriodsEnum::LAST_QUARTER => $this->getPreviousQuarter(),
            BalancePeriodsEnum::LAST_YEAR => $this->getPreviousYear(),
            BalancePeriodsEnum::LAST_QUARTER_SUB_1 => $this->subQuarters(1),
            BalancePeriodsEnum::LAST_QUARTER_SUB_2 => $this->subQuarters(2),
            BalancePeriodsEnum::LAST_QUARTER_SUB_3 => $this->subQuarters(3),
            BalancePeriodsEnum::LAST_QUARTER_SUB_4 => $this->subQuarters(4),
            BalancePeriodsEnum::LAST_YEAR_SUB_1 => $this->subYears(1),
            BalancePeriodsEnum::LAST_YEAR_SUB_2 => $this->subYears(2),
            BalancePeriodsEnum::LAST_YEAR_SUB_3 => $this->subYears(3),
            BalancePeriodsEnum::LAST_YEAR_SUB_4 => $this->subYears(4),
        };
    }

    /**
     * @param int $year
     * @param int $quarter
     *
     * @return BalancePeriodsEnum
     * @throws RuntimeException
     */
    public function toEnum(int $year, int $quarter): BalancePeriodsEnum
    {
        $previousPeriod = $this->getPreviousQuarter();
        $incomingPeriod = new Period($year, $quarter);

        if ($incomingPeriod->gt($previousPeriod) && $previousPeriod->year === $year && $previousPeriod->quarter === 3 && $quarter === 4) {
            return BalancePeriodsEnum::POSSIBLE_LAST_QUARTER();
        }

        if ($incomingPeriod->gt($previousPeriod)) {
            throw new RuntimeException(
                sprintf(
                    'Обрабатываемый квартал %s не может быть больше текущего максимального %s',
                    $incomingPeriod->toString(),
                    $previousPeriod->toString()
                )
            );
        }

        $previousYear = $previousPeriod->year;
        $previousQuarter = $previousPeriod->quarter;

        $enum = BalancePeriodsEnum::LAST_QUARTER();

        # Сопоставляем кварталы годовых балансов
        if ($quarter === 4) {
            # Если предыдущий доступный квартал не является последним в году
            if ($previousQuarter === 4 && $previousPeriod->equals($incomingPeriod)) {
                return BalancePeriodsEnum::LAST_QUARTER();
            }
            return BalancePeriodsEnum::subYears($previousYear - $year - 1);
        }

        $index = 0;
        while (!$previousPeriod->equals($incomingPeriod)) {
            $enum = BalancePeriodsEnum::subQuarters(++$index);
            $previousPeriod->subQuarters(1);
        }

        return $enum;
    }

    /**
     * @param string $quarterString Строковое преставление квартала e.g 2022_4
     *
     * @return BalancePeriodsEnum
     */
    public function toEnumFromString(string $quarterString): BalancePeriodsEnum
    {
        $parts = explode('_', $quarterString);
        return $this->toEnum((int)$parts[0], (int)$parts[1]);
    }

    /**
     * Получить предыдущий отчетный квартал
     *
     * @return Period
     */
    public function getPreviousQuarter(): Period
    {
        return $this->subQuarters(0);
    }

    /**
     * @return \App\Helpers\Periods\Period
     */
    public function getPossibleLastQuarter(): Period
    {
        $previousPeriod = $this->subQuarters(0);
        if ($previousPeriod->quarter === 3 && $previousPeriod->year + 1 === $this->date->year) {
            return new Period($previousPeriod->year, 4);
        }

        throw new \RuntimeException(
            sprintf('Попытка получить прошлогодний возможно доступный квартал для недопустимой даты %s', $this->date->format('Y-m-d'))
        );
    }

    /**
     * Получить предыдущий отчетный год
     *
     * @return Period
     */
    public function getPreviousYear(): Period
    {
        return $this->subYears(0);
    }

    /**
     * @param int $subAmount
     * @return Period
     */
    public function subQuarters(int $subAmount): Period
    {
        $referenceQuarters = QuarterPeriod::getQuarters($this->date->format('Y-m-d'));

        $prevYear = $referenceQuarters['prevQuarter']['year'];
        $prevQuarter = $referenceQuarters['prevQuarter']['quarter'];

        $period = new Period($prevYear, $prevQuarter);

        $period->subQuarters($subAmount);

        return $period;
    }

    /**
     * @param int $subAmount
     *
     * @return Period
     */
    public function subYears(int $subAmount): Period
    {
        $referenceQuarters = QuarterPeriod::getQuarters($this->date->format('Y-m-d'));

        $lastYear = $referenceQuarters['lastYear']['year'];

        $period = new Period($lastYear, 4);

        $period->subYears($subAmount);

        return $period;
    }
}
