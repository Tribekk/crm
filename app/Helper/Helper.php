<?php

namespace App\Helper;

use App\Enums\PeriodsEnum;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use function strlen;

/**
 * Class Helper
 *
 * @package App\Helpers
 */
class Helper
{
    /**
     * Объединение ФИО клиента
     *
     * @param string|null $firstname
     * @param string|null $lastname
     * @param string|null $middlename
     *
     * @return string|null
     */
    public static function uniteFio(?string $firstname = null, ?string $lastname = null, ?string $middlename = null): ?string
    {
        $fio = [];
        if (!empty(trim($lastname))) {
            $fio[] = trim($lastname);
        }
        if (!empty(trim($firstname))) {
            $fio[] = trim($firstname);
        }
        if (!empty(trim($middlename))) {
            $fio[] = trim($middlename);
        }
        return empty($fio) ? null : implode(' ', $fio);
    }

    /**
     * Объединение ФИО клиента (кратко)
     *
     * @param string|null $firstname
     * @param string|null $lastname
     * @param string|null $middlename
     *
     * @return string|null
     */
    public static function shortFio(?string $firstname = null, ?string $lastname = null, ?string $middlename = null): ?string
    {
        $fio = [];
        if (!empty(trim($lastname))) {
            $fio[] = trim($lastname);
        }
        if (!empty(trim($firstname))) {
            $fio[] = mb_substr(trim($firstname), 0, 1) . '.';
        }
        if (!empty(trim($middlename))) {
            $fio[] = mb_substr(trim($middlename), 0, 1) . '.';
        }
        return empty($fio) ? null : implode(' ', $fio);
    }

    /**
     * @param string|null $input
     *
     * @return string|null
     */
    public static function capitalLetter(string|null $input = null): ?string
    {
        if (empty($input)) {
            return null;
        }
        return mb_strtoupper(mb_substr($input, 0, 1)) . mb_strtolower(mb_substr($input, 1));
    }

    /**
     * Преобразует объект в массив
     *
     * @param object|array $object
     *
     * @return array
     */
    public static function objectToArray(object|array $object): array
    {
        return json_decode(json_encode($object, JSON_UNESCAPED_UNICODE), true);
    }

    /**
     * Удаление всех полей которые имею значение null
     *
     * @param array $array
     *
     * @return array
     */
    public static function removeNullableValue(array $array): array
    {
        return array_filter($array, 'strlen');
    }

    /**
     * Подготавливает значение к преобразованию во флоат
     *
     * @param string|float|null $val
     *
     * @return float
     */
    public static function toFloat(null|string|float $val): float
    {
        if (is_float($val)) {
            return $val;
        }
        if ($val === null) {
            return 0.0;
        }
        return (float)str_replace(' ', '', (str_replace(',', '.', $val)));
    }

    /**
     * Чистый номер телефона, без доп. символов
     *
     * @param string|null $value
     *
     * @return string|null
     */
    public static function preparePhone(null|string $value): string|null
    {
        if (empty($value)) {
            return null;
        }
        $value = preg_replace('/[^0-9]/', '', $value);
        if (strlen($value) === 11 && $value[0] === '8') {
            return substr_replace($value, '7', 0, 1);
        }
        if (strlen($value) === 10) {
            return "7{$value}";
        }
        return $value;
    }

    /**
     * Дата в валидном формате
     *
     * @param string|null $value
     *
     * @return string|null
     */
    public static function prepareDate(null|string $value): string|null
    {
        if (empty($value)) {
            return null;
        }
        try {
            $date = Carbon::parse($value);
            return $date->format('Y-m-d');
        } catch (\Exception $exception) {
            return null;
        }
    }

    /**
     * Определить, принадлежит ли ИНН Юр. лицу
     *
     * @param string $inn
     *
     * @return bool
     */
    public static function isUL(string $inn): bool
    {
        return mb_strlen(trim($inn)) === 10;
    }

    /**
     * Если ИП
     *
     * @param string $inn
     *
     * @return bool
     */
    public static function isIP(string $inn): bool
    {
        return strlen($inn) === 12;
    }

    /**
     * Сжать строку
     * Например: из "Иванов Петр Валентинович" в "ивановпетрвалентинович"
     *
     * @param string $str
     *
     * @return string
     */
    public static function compressString(string $str): string
    {
        return str_replace("\r", '', mb_strtolower($str));
    }

    public static function diffResult(mixed $array1, mixed $array2): array
    {
        $diff = static::diffRecursive($array1, $array2);
        $result = [];
        foreach (Arr::dot($diff) as $key => $value) {
            $result[$key] = [
                Arr::get($array1, $key),
                Arr::get($array2, $key),
            ];
        }

        return $result;
    }

    public static function diffRecursive(array $array1, array $array2): array
    {
        $difference = array();
        foreach ($array1 as $key => $value) {
            if (is_array($value) && isset($array2[$key])) {
                $valueSecond = !is_array($array2[$key]) ? json_decode($array2[$key], true) : $array2[$key];
                $newDiff = static::diffRecursive($value, $valueSecond);
                if (!empty($newDiff)) $difference[$key] = $newDiff;
            } else if (!is_numeric($key) && !array_key_exists($key, $array2)) { // the key is not numberic and is missing from array B
                $difference[$key] = "Missing from the second array";
            } else if (!is_numeric($key) && array_key_exists($key, $array2) && $array2[$key] !== $value) {
                $difference[$key] = $value . " is different from second array";
            } else if (is_numeric($key) && is_string($value) && !in_array($value, $array2, true)) { // the value is a string and it's not in array B
                $difference[$key] = $value . " is missing from the second array";
            }
        }
        return $difference;
    }

    /**
     * Конвертировать период в даты
     *
     * @param PeriodsEnum $period
     * @param Carbon|null $from
     * @param Carbon|null $to
     *
     * @return array
     */
    public static function periodToDateConverter(PeriodsEnum $period, ?Carbon $from = null, ?Carbon $to = null): array
    {
        if ($period === PeriodsEnum::TODAY) {
            return [Carbon::now()->startOfDay(), Carbon::now()->endOfDay()];
        }
        if ($period === PeriodsEnum::YESTERDAY) {
            return [Carbon::now()->subDay()->startOfDay(), Carbon::now()->subDay()->endOfDay()];
        }
        if ($period === PeriodsEnum::WEEK) {
            return [Carbon::now()->startOfWeek()->startOfDay(), Carbon::now()->endOfWeek()->endOfDay()];
        }
        if ($period === PeriodsEnum::MONTH) {
            return [Carbon::now()->startOfMonth()->startOfDay(), Carbon::now()->endOfWeek()->endOfMonth()];
        }
        return [$from->startOfDay(), $to->endOfDay()];
    }

    /**
     * @param Carbon $value
     *
     * @return int
     */
    public static function numberOfWorkingDays(Carbon $value): int
    {
        $from = $value->clone()->startOfMonth();
        $to = $value->clone()->endOfMonth();
        return $from->daysInMonth - $from->diffInDaysFiltered(function (Carbon $date) {
                return $date->isWeekend();
            }, $to);
    }
}
