<?php

namespace App\Modules\Personnel\Services;

use App\Models\User;
use App\Modules\Personnel\Enums\ProductionCalendarType;
use App\Modules\Personnel\Enums\TimeSheetType;
use App\Modules\Personnel\Http\Repository\ProductionCalendarRepository;
use App\Modules\Personnel\Models\ProductionCalendar;
use App\Modules\Personnel\Models\TimeSheet;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;

class ProductionCalendarService
{
    /**
     * Количество рабочих дней за период
     *
     * @param Carbon $start
     * @param Carbon $finish
     *
     * @return int
     */
    public static function getCountWorkingDays(Carbon $start, Carbon $finish): int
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
     * Количество рабочих дней за период для пользователя
     * Исключаются праздничные дни, отпуск, болезни
     * Включаются рабочие в выходной дни
     *
     * @param Carbon $start
     * @param Carbon $finish
     * @param string $userId
     *
     * @return int
     */
    public static function getCountWorkingDaysByUser(Carbon $start, Carbon $finish, string $userId): int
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
        $dayoffs = TimeSheet::where('date', '>=', $start->format('Y-m-d'))
            ->where('date', '<=', $finish->format('Y-m-d'))
            ->where('user_id', $userId)
            ->whereIn('type', [TimeSheetType::VACATION, TimeSheetType::SICK])
            ->get()
            ->pluck('date')
            ->toArray();
        return $start->diffInDaysFiltered(function (Carbon $date) use ($holidays, $working, $dayoffs) {
            return !in_array($date, $dayoffs)
                && (($date->isWeekday() && !in_array($date, $holidays)) || ($date->isWeekend() && in_array($date, $working)));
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
            ->setHour(Config::get('work-process.start-working-day'))
            ->setMinute(0)
            ->setSecond(0);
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
            ->setHour(Config::get('work-process.end-working-day'))
            ->setMinute(0)
            ->setSecond(0);
    }

    /**
     * Окончание сокращенного рабочего дня
     *
     * @param Carbon|null $date
     *
     * @return Carbon
     */
    public static function getEndOfShortingDay(Carbon|null $date = null): Carbon
    {
        if (is_null($date)) {
            $date = Carbon::now();
        }
        return $date->clone()
            ->setHour(Config::get('work-process.end-shorting-day'))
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
            || $date > self::getEndOfShortingDay($date);
    }
}
