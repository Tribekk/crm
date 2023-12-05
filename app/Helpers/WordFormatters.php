<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * WordFormatters
 *
 * @package App\Helpers
 */
class WordFormatters
{
    /**
     * Склонение фразы в необходимый падеж
     * Пример: Доверенность -> Доверенности
     *
     * @link https://morpher.ru/php/extension/
     *
     * @param null|string $string - фраза для склонения
     * @param null|string $type   - падеж
     *
     * @return string
     */
    public static function formatWords(?string $string, ?string $type = 'rod'): string
    {
        if ($string === null) {
            return '';
        }
        $str = $string;
        
        if (function_exists('morpher_inflect')) {
            $str = morpher_inflect($string, $type);
        }
        
        if (!empty(strripos($str, 'error'))) {
            return $string;
        }
        return $str;
    }
    
    /**
     * Форматирование суммы к формату "1 000,00"
     *
     * @param null|string|float|int $number
     * @param null|int              $decimals
     *
     * @return string
     */
    public static function formatSum(null|string|float|int $number, ?int $decimals = 2): string
    {
        if ($number === null) {
            return '0,00';
        }
        return number_format($number, $decimals, ',', ' ');
    }
    
    /**
     * Локализация месяца
     *
     * @param int $month_id
     *
     * @return string
     */
    public static function localeMonths(int $month_id): string
    {
        $months_names = [1 => 'Января', 'Февраля', 'Марта', 'Апреля', 'Мая', 'Июня', 'Июля', 'Августа', 'Сентября', 'Октября', 'Ноября', 'Декабря'];
        return $months_names[$month_id];
    }
    
    /**
     * Генерирует строковый формат даты, например «05» сентября 2018г.
     *
     * @param \Carbon\Carbon $date
     *
     * @return string
     */
    public static function generateFullTextDate(Carbon $date): string
    {
        $day = $date->format('d');
        $month = lcfirst(self::localeMonths((int)$date->format('n')));
        $year = $date->format('Y');
        return "«{$day}» {$month} {$year}г.";
    }

    /**
     * @param \Carbon\Carbon $date
     *
     * @return string
     */
    public static function generateFullTextMonth(Carbon $date): string
    {
        $month = mb_strtolower(self::localeMonths($date->format('n')));
        $year = $date->format('Y');
        if (config('_project.name') === 'alef') {
            return "«___» {$month} {$year} г.";
        }
        return "«___» {$month} {$year}г.";
    }
    
    /**
     * Конвертирует число в строковое представление
     * Например "(две тысячи рублей) 32 копейки"
     *
     * @param null|float|int|string $sum
     * @param null|string           $currency
     *
     * @return string
     */
    public static function convertFloatSumToText(null|float|int|string $sum = 0, ?string $currency = 'рубль'): string
    {
        if ($sum === null) {
            return '(ноль руб.)';
        }
        
        if (function_exists('morpher_spell')) {
            $sum = (float)number_format((float)$sum, 2, '.', '');
            $str = morpher_spell($sum, $currency);
            if (preg_match('/^(.+)\s(\d{2}.+)$/', $str, $matches) && isset($matches[1], $matches[2])) {
                $str = "($matches[1]) $matches[2]";
            }
            return $str;
        }
        return "(" . self::formatSum($sum) . " руб.)";
    }
    
    
    /**
     * Генерирует строковый формат даты, например 05 сентября 2018 г
     *
     * @param \Carbon\Carbon $date
     *
     * @return string
     */
    public static function generateSimpleTextDate(Carbon $date): string
    {
        $day = $date->format('d');
        $month = self::localeMonths((int)$date->format('n'));
        $year = $date->format('Y');
        
        return "{$day} {$month} {$year} г";
    }
    
    /**
     * Генерирует строковый формат даты, например сентябрь 2018 г
     *
     * @param \Carbon\Carbon $date
     *
     * @return string
     */
    public static function generateMonthYearTextDate(Carbon $date): string
    {
        $month = self::nominativeMonths((int)$date->format('n'));
        $year = $date->format('Y');
        
        return "{$month} {$year} г";
    }
    
    /**
     * Получить наименование месяца по индексу
     *
     * @param int $monthId
     *
     * @return string
     */
    public static function nominativeMonths(int $monthId): string
    {
        $months_names = [1 => 'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
        return $months_names[$monthId];
    }

    /**
     * Разбивка суммы на массив с целой и дробной частью
     *
     * @param $number
     *
     * @return array
     */
    public static function splitFullAndPartForNumber($number)
    {
        $number = (string)$number;
        if (strpos($number, ',') !== false) $number = str_replace(',', '.', $number);
        $data = explode('.', number_format($number, 2, '.', ''));
        return ['full' => $data[0], 'part' => $data[1]];
    }
}
