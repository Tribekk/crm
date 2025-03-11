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
     * Количество рабочих дней за период
     *
     * @param Carbon $start
     * @param Carbon $finish
     *
     * @return int
     */
    public static function getNumberWorkingDays(Carbon $start, Carbon $finish): int
    {
        $holidays = ProductionCalendar::where('date', '>=', $start->format('Y-m-d'))
            ->where('date', '<=', $finish->format('Y-m-d'))
            ->where('type', ProductionCalendarType::FREE)
            ->get()
            ->pluck('date')
            ->toArray();
        $working = ProductionCalendar::where('date', '>=', $start->format('Y-m-d'))
            ->where('date', '<=', $finish->format('Y-m-d'))
            ->whereIn('type', [ProductionCalendarType::SHORT, ProductionCalendarType::WORKING])
            ->get()
            ->pluck('date')
            ->toArray();
        return $start->diffInDaysFiltered(function (Carbon $date) use ($holidays, $working) {
            return ($date->isWeekday() && !in_array($date, $holidays))
                || ($date->isWeekend() && in_array($date, $working));
        }, $finish);
    }

    /**
     * Количество рабочих часов за период
     *
     * @param Carbon $start
     * @param Carbon $finish
     *
     * @return int
     */
    public static function getNumberWorkingHours(Carbon $start, Carbon $finish): int
    {
        $holidays = ProductionCalendar::where('date', '>=', $start->format('Y-m-d'))
            ->where('date', '<=', $finish->format('Y-m-d'))
            ->where('type', ProductionCalendarType::FREE)
            ->get()
            ->pluck('date')
            ->toArray();
        $working = ProductionCalendar::where('date', '>=', $start->format('Y-m-d'))
            ->where('date', '<=', $finish->format('Y-m-d'))
            ->where('type', ProductionCalendarType::WORKING)
            ->get()
            ->pluck('date')
            ->toArray();
        $shorts = ProductionCalendar::where('date', '>=', $start->format('Y-m-d'))
            ->where('date', '<=', $finish->format('Y-m-d'))
            ->where('type', ProductionCalendarType::SHORT)
            ->get();
        return ($start->diffInDaysFiltered(function (Carbon $date) use ($holidays, $working, $shorts) {
            return ($date->isWeekday() && !in_array($date, $holidays) && !in_array($date, $holidays, $shorts))
                || ($date->isWeekend() && in_array($date, $working));
        }, $finish) * 8) + ($shorts->count() * 7);
    }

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

    /**
     * Получить информацию о дне - рабочий, выходной или сокращенный
     *
     * @param Carbon|null $date
     *
     * @return ProductionCalendarType
     */
    public static function getDayType(Carbon|null $date = null): ProductionCalendarType
    {
        if (is_null($date)) {
            $date = Carbon::now();
        }
        $repository = new ProductionCalendarRepository(new ProductionCalendar());
        $type = $repository->getTypeByDay($date);
        if ($type !== ProductionCalendarType::FREE && $date->isWeekend()) {
            return ProductionCalendarType::FREE;
        }
        return $type;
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
