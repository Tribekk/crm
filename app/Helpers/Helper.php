<?php

namespace App\Helpers;

use App\Enums\GenderEnum;
use App\Enums\PeriodsEnum;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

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
     * Разбиение ФИО ИП клиента
     *
     * @param string $fio
     *
     * @return array
     * @example Индивидуальный предприниматель Васин Вася
     *
     */
    public static function parseFioIpClient(string $fio): array
    {
        $resultFIO = str_replace('Индивидуальный предприниматель ', '', $fio);

        return self::getFioClient($resultFIO);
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
     * Переводит интервал дат в строчный формат
     *
     * @param \DateInterval $dateInterval
     *
     * @return string
     */
    public static function dateIntervalFormat(\DateInterval $dateInterval): string
    {
        $resultText = '';

        if ($dateInterval->d) {
            $resultText .= $dateInterval->d . ' д. ';
        }

        if ($dateInterval->h) {
            $resultText .= $dateInterval->h . ' ч. ';
        }

        if ($dateInterval->i) {
            $resultText .= $dateInterval->i . ' мин. ';
        }
        if ($dateInterval->s) {
            $resultText .= $dateInterval->s . ' сек. ';
        }
        if ($dateInterval->f) {
            $resultText .= sprintf('%.4f', $dateInterval->f) . ' мс. ';
        }

        return $resultText;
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
     * Генерация хэша по строке
     *
     * @param int|string $string $string
     * @param int        $length
     *
     * @return string
     */
    public static function generateHash(int|string $string, int $length = 10): string
    {
        return preg_replace('/[^\w]/', '0', substr(Hash::make($string), -$length));
    }

    /**
     * Убрать символы из текста, которые являются причиной ошибок при открытии сгенерированного файла
     *
     * @param null|string $value
     *
     * @return null|string
     */
    public static function sanitizeTextForDocument(?string $value): ?string
    {
        if (empty($value)) {
            return $value;
        }
        $string = str_replace('<<', '"', $value);
        $string = str_replace('>>', '"', $string);
        $string = str_replace('<', '', $string);
        $string = str_replace('>', '', $string);
        return str_replace('  ', '', $string);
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
     * Приведение формата телефона
     *
     * @param null|string $phone
     *
     * @return null|string
     */
    public static function convertPhone(?string $phone = null): ?string
    {
        if (empty($phone)) {
            return $phone;
        }
        $str = preg_replace('/[\s\W_]+/', '', $phone);
        return preg_replace('/^8(.+)/', '7$1', $str);
    }

    /**
     * Кастомный конвертер в snake_case
     * тк Illuminate\Support\Str::snake не добавляет разделитель перед числительными: из hasOver25PercentShare получается has_over25_percent_share
     *
     * Текущей метод добавит разделитель: hasOver25PercentShare получится has_over_25_percent_share
     *
     * @param string $value
     *
     * @return string
     */
    public static function customSnake(string $value): string
    {
        $string = Str::of($value)->snake();
        if ($string->match('/\d/')->length()) {
            return (string)$string->replaceMatches('/(\d+)/', '_$1');
        }
        return (string)$string;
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
     * @param mixed $value
     *
     * @return float
     */
    public static function delSpaceAndDot(mixed $value)
    {
        if (empty($value)) {
            return 0.0;
        }

        $value = str_replace([" ", ","], ["", "."], $value);

        return (float)$value;
    }

    /**
     * Сайт компании
     * Без 'http://', 'https://' и слеша в конце
     * Русские домены - русскими буквами
     *
     * @param null|string $site
     *
     * @return null|string
     */
    public static function getSite(?string $site): ?string
    {
        return empty($site) ? null : idn_to_utf8(rtrim(preg_replace('#^https?://#', '', $site), '\/'));
    }

    /**
     * @param string $string
     * @param int    $limit
     * @param string $appendWith
     *
     * @return string
     */
    public static function shortenWithEllipsis(string $string, int $limit = 200, string $appendWith = '...')
    {
        $length = mb_strlen($string);

        if ($length > $limit) {
            return Str::of($string)->substr(0, $limit) . $appendWith;
        }

        return $string;
    }

    /**
     * Форматировать числовой тип данных
     *
     * @param     $number
     * @param int $decimals
     *
     * @return string
     */
    public static function formatSum($number, int $decimals = 2): string
    {
        try {
            if (is_string($number)) {
                $number = str_replace(',', '.', $number);
            }

            return number_format((float)$number, $decimals, ',', ' ');
        } catch (\Exception $exception) {
            Log::error('Ошибка formatSum: ' . $exception->getMessage(), ['number' => $number, 'decimals' => $decimals]);
        }
        return '';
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
        return $from->daysInMonth - $from->diffInDaysFiltered(function(Carbon $date) {
            return $date->isWeekend();
        }, $to);
    }
}
