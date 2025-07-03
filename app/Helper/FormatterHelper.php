<?php

namespace App\Helper;

use Carbon\Carbon;

class FormatterHelper
{
    private const MONTHS_ROD = ['Января', 'Февраля', 'Марта', 'Апреля', 'Мая', 'Июня', 'Июля', 'Августа', 'Сентября', 'Октября', 'Ноября', 'Декабря'];

    /**
     * Склонение фразы в необходимый падеж
     * Пример: Доверенность -> Доверенности
     *
     * @link https://morpher.ru/php/extension/
     *
     * @param string|null $string $string - фраза для склонения
     * @param string      $type   - падеж ['im', 'rod', 'dat', 'vin', 'tvor', 'predl', 'predl-o']
     *
     * @return string
     */
    public static function inflect(string|null $string = null, string $type = 'rod'): string
    {
        if (empty($string)) {
            return '';
        }
        if (!function_exists('morpher_inflect')) {
            return $string;
        }
        $inflectString = morpher_inflect($string, $type);
        if (!empty(strripos($inflectString, 'error'))) {
            return $string;
        }
        if ($type === 'dat') {
            // Исключение для: "БЮДЖЕТНОЕ УЧРЕЖДЕНИЕ ХАНТЫ-МАНСИЙСКОГО АВТОНОМНОГО ОКРУГА - ЮГРЫ "РАДУЖНИНСКАЯ ГОРОДСКАЯ БОЛЬНИЦА""
            $inflectString = preg_replace('/\sЮГРАМ\s/iu', ' ЮГРЫ ', $inflectString);
        }
        return $inflectString;
    }

    /**
     * Конвертирует Иванов Иван Иванович в Иванов И.И.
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
     * Разбиение ФИО клиента
     *
     * @param string|null $fio ФИО Клиента
     *
     * @return array{firstName: ?string, lastName: ?string, middleName: ?string}
     */
    public static function getFioClient(string|null $fio): array
    {
        $resultFIO = explode(' ', ($fio ?? ''));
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
     * @param Carbon $date
     *
     * @return string
     */
    public static function fullTextDate(Carbon $date): string
    {
        return $date->format('d')
            . ' ' . mb_strtolower(self::MONTHS_ROD[$date->format('n') - 1])
            . ' ' . $date->format('Y');
    }

    /**
     * @param Carbon $date
     *
     * @return string
     */
    public static function fullTextMonth(Carbon $date): string
    {
        return '«___» '
            . mb_strtolower(self::MONTHS_ROD[$date->format('n') - 1])
            . ' ' . $date->format('Y') . 'г.';
    }

    /**
     * @param float|int $number
     * @param int       $decimals
     *
     * @return string
     */
    public static function sum(float|int $number, int $decimals = 2): string
    {
        return number_format($number, $decimals, ',', ' ');
    }

    /**
     * Сумма текстом
     *
     * @param float  $sum
     * @param string $currency
     *
     * @return string
     */
    public static function sumToText(float $sum, string $currency = 'рубль'): string
    {
        if (function_exists('morpher_spell')) {
            $sum = (float)number_format($sum, 2, '.', '');
            $str = morpher_spell($sum, $currency);
            if (preg_match('/^(.+)\s(\d{2}.+)$/', $str, $matches) && isset($matches[1]) && isset($matches[2])) {
                $str = "($matches[1]) $matches[2]";
            }
            return $str;
        }
        return "({$sum} руб.)";
    }

    /**
     * @param string|null $text
     *
     * @return string
     */
    public static function prepareHtmlText(string|null $text): string
    {
        if (empty($text)) {
            return '';
        }
        $pattern = '/(https?:\/\/[^\s]+|www\.[^\s]+)/i';
        $text = preg_replace($pattern, '<a href="$1" target="_blank">$1</a>', $text);
        return preg_replace("/\r\n|\r|\n/", '<br/>', $text);
    }
}
