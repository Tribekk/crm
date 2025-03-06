<?php

namespace App\Modules\Personnel\Services;

use App\Modules\Personnel\Enums\ProductionCalendarType;
use App\Modules\Personnel\Http\Repository\ProductionCalendarRepository;
use App\Modules\Personnel\Models\ProductionCalendar;
use Carbon\Carbon;

class ProductionCalendarService
{
    private const START_OF_WORKING_DAY = 9;
    private const END_OF_WORKING_DAY = 18;
    private const END_OF_SHORT_WORKING_DAY = 17;

    /**
     * Час начала рабочего дня
     *
     * @return int
     */
    public static function getStartOfWorkingDayHour(): int
    {
        return self::START_OF_WORKING_DAY;
    }

    /**
     * Начало рабочего дня
     *
     * @param Carbon|null $date
     *
     * @return Carbon
     */
    public static function getStartOfWorkingDay(Carbon|null $date = null): Carbon
    {
        if (is_null($date)) {
            $date = Carbon::now();
        }
        return $date->clone()
            ->setHour(self::getStartOfWorkingDayHour())
            ->setMinute(0)
            ->setSecond(0);
    }

    /**
     * Час окончания рабочего дня
     *
     * @return int
     */
    public static function getEndOfWorkingDayHour(): int
    {
        return self::END_OF_WORKING_DAY;
    }

    /**
     * Начало рабочего дня
     *
     * @param Carbon|null $date
     *
     * @return Carbon
     */
    public static function getEndOfWorkingDay(Carbon|null $date = null): Carbon
    {
        if (is_null($date)) {
            $date = Carbon::now();
        }
        return $date->clone()
            ->setHour(self::getEndOfWorkingDayHour())
            ->setMinute(0)
            ->setSecond(0);
    }

    /**
     * Час окончания сокращенного рабочего дня
     *
     * @return int
     */
    public static function getEndOfShortWorkingDayHour(): int
    {
        return self::END_OF_SHORT_WORKING_DAY;
    }

    /**
     * Окончание сокращенного рабочего дня
     *
     * @param Carbon|null $date
     *
     * @return Carbon
     */
    public static function getEndOfShortWorkingDay(Carbon|null $date = null): Carbon
    {
        if (is_null($date)) {
            $date = Carbon::now();
        }
        return $date->clone()
            ->setHour(self::getEndOfShortWorkingDayHour())
            ->setMinute(0)
            ->setSecond(0);
    }

    public static function getDayType(Carbon|null $date = null): ProductionCalendarType
    {
        if (is_null($date)) {
            $date = Carbon::now();
        }
        $repository = new ProductionCalendarRepository(new ProductionCalendar());
        return $repository->getTypeByDay($date);
    }

    /**
     * Определить, рабочее ли время
     *
     * @param Carbon|null $date
     *
     * @return bool
     */
    public static function isDayOf(Carbon|null $date = null): bool
    {
        if (is_null($date)) {
            $date = Carbon::now();
        }
        $type = self::getDayType($date);
        if ($type === ProductionCalendarType::FREE) {
            return true;
        }
        if ($type === ProductionCalendarType::WORKING) {
            return self::isTimeOf($date);
        }
        if ($type === ProductionCalendarType::SHORT) {
            return self::isShortDayTimeOf($date);
        }
        if ($date->isWeekend()) {
            return true;
        }
        return self::isTimeOf($date);
    }

    /**
     * @param Carbon $date
     *
     * @return bool
     */
    private static function isTimeOf(Carbon $date): bool
    {
        return $date < self::getStartOfWorkingDay($date)
            || $date > self::getEndOfWorkingDay($date);
    }

    /**
     * @param Carbon $date
     *
     * @return bool
     */
    private static function isShortDayTimeOf(Carbon $date): bool
    {
        return $date < self::getStartOfWorkingDay($date)
            || $date > self::getEndOfShortWorkingDay($date);
    }
}
