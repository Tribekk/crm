<?php

namespace App\Helpers;

use App\Enums\GenderEnum;
use App\Enums\PeriodsEnum;
use Carbon\Carbon;
use Illuminate\Support\Arr;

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
     * Разбиение ФИО клиента
     *
     * @param string $fio ФИО Клиента
     *
     * @return array{firstName: ?string, lastName: ?string, middleName: ?string}
     *
     */
    public static function getFioClient(string $fio): array
    {
        $resultFIO = explode(' ', $fio);
        $object = [
            'lastName' => $resultFIO[0] ?? null,
            'firstName' => $resultFIO[1] ?? null,
            'middleName' => $resultFIO[2] ?? null,
        ];
        if (isset($resultFIO[3])) {
            $object['middleName'] .= ' ' . $resultFIO[3];
        }
        return $object;
    }

    /**
     * Конвертирует Иванов Иван Иванович в И.И. Иванов
     *
     * @param null|string $fullName
     *
     * @return string
     */
    public static function shortenFullName(?string $fullName): string
    {
        if ($fullName === null) {
            return '';
        }
        $fio = self::getFioClient($fullName);

        $str = '';
        if ($fio['lastName']) {
            $str .= sprintf('%s ', $fio['lastName']);
        }
        if ($fio['firstName']) {
            $str .= mb_substr($fio['firstName'], 0, 1) . ".";
        }
        if ($fio['middleName']) {
            $str .= mb_substr($fio['middleName'], 0, 1) . ".";
        }
        return trim($str);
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
        return \strlen($inn) === 12;
    }

    /**
     * @param null|string $name
     *
     * @return GenderEnum
     */
    public static function getGenderFromName(?string $name): GenderEnum
    {
        if (!empty($name) && function_exists('morpher_get_gender')) {
            $gender = morpher_get_gender($name);
            if ($gender === 'm') {
                return GenderEnum::MALE;
            }

            if ($gender === 'f') {
                return GenderEnum::FEMALE;
            }
        }
        return GenderEnum::UNKNOWN;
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

    /**
     * Рекурсивный array_merge, без дублирования элементов, которые не являются массивом
     *
     * @param array $array1
     * @param array $array2
     *
     * @return array
     */
    public static function arrayMergeRecursiveDistinct(array &$array1, array &$array2): array
    {
        $merged = $array1;

        foreach ($array2 as $key => &$value) {

            if (is_array($value) && isset ($merged [$key]) && is_array($merged[$key]) && array_keys($merged[$key]) === array_keys(array_keys($merged[$key]))) {
                $merged[$key] = array_unique(array_merge($merged[$key], array_values($value)));
            } else if (is_array($value) && isset ($merged [$key]) && is_array($merged [$key])) {
                $merged [$key] = self::arrayMergeRecursiveDistinct($merged [$key], $value);
            } else {
                $merged [$key] = $value;
            }
        }

        return $merged;
    }

    public static function diffRecursive(array $array1, array $array2): array
    {
        $difference = array();
        foreach ($array1 as $key => $value) {
            if (is_array($value) && isset($array2[$key])) { // it's an array and both have the key
                $new_diff = static::diffRecursive($value, $array2[$key]);
                if (!empty($new_diff))
                    $difference[$key] = $new_diff;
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

    public static function diffResult(array $array1, array $array2): array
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
