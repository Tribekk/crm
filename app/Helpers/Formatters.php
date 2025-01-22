<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

/**
 *
 */
trait Formatters
{
    /**
     * Склонение фразы в необходимый падеж
     * Пример: Доверенность -> Доверенности
     *
     * @link https://morpher.ru/php/extension/
     *
     * @param string $string - фраза для склонения
     * @param string $type - падеж ['im', 'rod', 'dat', 'vin', 'tvor', 'predl', 'predl-o']
     * @param bool $quiet
     *
     * @return string
     */
    protected function formatWords($string = '', $type = 'rod', $quiet = false): string
    {
        if (empty($string) || !function_exists('morpher_inflect')) {
            return $string === null ? '' : $string;
        }
        $inflectString = morpher_inflect($string, $type);
        if (!empty(strripos($inflectString, 'error'))) {
            if (!$quiet) {
                Log::warning('Ошибка в morpher_inflect: ' . $inflectString . PHP_EOL . 'строка/падеж: ' . $string . '/' . $type);
            }
            return $string;
        }
        return $this->formatWordsExceptions($inflectString, $type);
    }

    /**
     * Исключения в склонении фразы в необходимый падеж
     *
     * @param string $string
     * @param string $type
     *
     * @return null|string
     */
    private function formatWordsExceptions(string $string = '', string $type = 'rod'): string
    {
        if ($type === 'dat') {
            // Исключение для: "БЮДЖЕТНОЕ УЧРЕЖДЕНИЕ ХАНТЫ-МАНСИЙСКОГО АВТОНОМНОГО ОКРУГА - ЮГРЫ "РАДУЖНИНСКАЯ ГОРОДСКАЯ БОЛЬНИЦА""
            $string = preg_replace('/\sЮГРАМ\s/iu', ' ЮГРЫ ', $string);
        }
        return $string;
    }

    /**
     * Склонение фразы в необходимый падеж
     * Пример: Доверенность -> Доверенности
     *
     * @link https://morpher.ru/php/extension/
     *
     * @param string $string - фраза для склонения
     * @param string $type - падеж ['im', 'rod', 'dat', 'vin', 'tvor', 'predl', 'predl-o']
     *
     * @return string
     */
    protected function formatWordsOnlyName($string = '', $type = 'rod'): string
    {
        if (empty($string) || !function_exists('morpher_inflect')) {
            return $string === null ? '' : $string;
        }

        $str = explode('"', $string);
        $inflectString = '';
        if (!empty($str[0])) {
            $inflectString = morpher_inflect($str[0], $type);
        }

        if (!empty(strripos($inflectString, 'error'))) {
            Log::warning('Ошибка в morpher_inflect: ' . $inflectString . PHP_EOL . 'Строка/падеж: ' . $string . '/' . $type);
            return $string;
        }
        $str[0] = $inflectString;
        return implode(' "', $str);
    }

    /**
     * Склонение фразы в необходимый падеж с применением функции
     * преобразования специальных символов в HTML-сущности
     *
     * @param        $string
     * @param string $type
     *
     * @return string
     */
    protected function formatWordsHtml($string, $type = 'rod'): string
    {
        return htmlspecialchars($this->formatWords($string, $type));
    }

    /**
     * @param $number
     * @param $decimals
     *
     * @return string
     */
    protected function formatSum($number, $decimals = 2)
    {
        return number_format($number, $decimals, ',', ' ');
    }

    /**
     * @param $status
     *
     * @return string
     */
    protected function getStatusText($status)
    {
        switch ($status) {
            case 0:
                return 'Новый агент';
            case 3:
                return 'Документы подписаны агентом';
            case 4:
                return 'Активный';
            default:
                return 'Новый агент';
        }
    }

    /**
     * @param bool $isBlocked
     *
     * @return string
     */
    protected function getBlockText(bool $isBlocked)
    {
        if ($isBlocked) {
            return 'Да';
        }
        return 'Нет';
    }

    /**
     * Срок БГ в днях
     *
     * @param $start
     * @param $finish
     *
     * @return string
     */
    protected function getBgDays($start, $finish): string
    {
        $start = Carbon::parse($start);
        $finish = Carbon::parse($finish);
        return $finish->diffInDays($start, 'days') + 1;
    }

    /**
     * @param $bidding
     *
     * @return false|string
     */
    protected function biddingNumber($bidding)
    {
        return strstr($bidding, '-', true);
    }

    /**
     * Номер банковской гарантии
     *
     * @param $numberRequest
     *
     * @return mixed|string
     */
    protected function getRequestNumberLite($numberRequest)
    {
        $numberRequestLite = explode('-', $numberRequest);
        return explode('/', array_pop($numberRequestLite))[0];
    }

    /**
     * @param $name
     *
     * @return null|array|string|string[]
     */
    protected function formatPot($name)
    {
        $regex = "/\/3%$/";
        return preg_replace($regex, "", $name);
    }

    /**
     * @param $id
     *
     * @return mixed
     */
    protected function getDate($id)
    {
        $mr = MyRequest::find($id);
        $contract = $mr->document('doc_bg_contract');
        return $contract->created_at ?? $mr->requestData->released_date;
    }

    /**
     * @param $date
     * @param $format
     * @param $initial_format
     *
     * @return null|mixed|string
     */
    protected function formatDate($date, $format = 'd.m.Y', $initial_format = null)
    {
        if (!$date) return null;
        if (!$initial_format) {
            $possible_initial_formats = ['Y-m-d', 'd-m-Y', 'Y-m-d H:i:s'];
            foreach ($possible_initial_formats as $item) {
                try {
                    return Carbon::createFromFormat($item, $date)->format($format);
                } catch (\Exception $e) {
                    continue;
                }
            }
            return 'Неверный формат даты';
        }
        try {
            return Carbon::createFromFormat($initial_format, $date)->format($format);
        } catch (\Exception $e) {
            return $date;
        }
    }

    /**
     * @param $month_id
     *
     * @return string
     */
    private function localeMonths($month_id)
    {
        $months_names = [1 => 'Января', 'Февраля', 'Марта', 'Апреля', 'Мая', 'Июня', 'Июля', 'Августа', 'Сентября', 'Октября', 'Ноября', 'Декабря'];
        return $months_names[$month_id];
    }

    /**
     * @param $month_id
     *
     * @return string
     */
    private function localeMonthsSmall($month_id)
    {
        $months_names = [1 => 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
        return $months_names[$month_id];
    }

    /**
     * @param $month_id
     *
     * @return string
     */
    private function nominativeMonths($month_id)
    {
        $months_names = [1 => 'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
        return $months_names[$month_id];
    }

    /**
     * @param Carbon $date
     *
     * @return string
     */
    protected function generateFullTextDate(Carbon $date): string
    {
        $day = $date->format('d');
        $month = mb_strtolower($this->localeMonths($date->format('n')));
        $year = $date->format('Y');
        return "{$day} {$month} {$year}";
    }

    /**
     * @param Carbon $date
     *
     * @return string
     */
    protected function generateFullTextMonth(Carbon $date): string
    {
        $month = mb_strtolower($this->localeMonths($date->format('n')));
        $year = $date->format('Y');
        return "«___» {$month} {$year}г.";
    }

    /**
     * @param Carbon $date
     *
     * @return string
     */
    protected function generateFullTextDateYear(Carbon $date): string
    {
        $day = $date->format('d');
        $month = $this->localeMonthsSmall($date->format('n'));
        $year = $date->format('Y');
        return "{$day} {$month} {$year} года";
    }

    // Генерирует строковый формат даты, например 05 сентября 2018 г

    /**
     * @param Carbon $date
     *
     * @return string
     */
    protected function generateSimpleTextDate(Carbon $date)
    {
        $day = $date->format('d');
        $month = $this->localeMonths($date->format('n'));
        $year = $date->format('Y');

        return "{$day} {$month} {$year} г";
    }

    // Генерирует строковый формат даты, например сентябрь 2018 г

    /**
     * @param Carbon $date
     *
     * @return string
     */
    protected function generateMonthYearTextDate(Carbon $date)
    {
        $month = $this->nominativeMonths($date->format('n'));
        $year = $date->format('Y');

        return "{$month} {$year} г";
    }

    // Конвертирует Иванов Иван Иванович в Иванов И.И.

    /**
     * @param string|null $fullName
     *
     * @return string
     */
    protected function shortenFullName(?string $fullName = null): string
    {
        if (empty($fullName)) {
            return '';
        }
        $fio = Helper::getFioClient($fullName);
        $lastName = $fio['last_name'] ?? '';
        $firstName = empty($fio['first_name']) ? '' : mb_substr($fio['first_name'], 0, 1);
        $middleName = empty($fio['middle_name']) ? '' : mb_substr($fio['middle_name'], 0, 1);
        return $lastName . ' ' . $firstName . '.' . (!empty($middleName) ? ($middleName . '.') : '');
    }

    /**
     * Конвертирует число в строковое представление
     * Например 1000000 -> "(Один миллион рублей) 00 копеек"
     *
     * @param $sum
     * @param string $currency
     *
     * @return string
     */
    public static function convertFloatSumToText($sum, string $currency = 'рубль'): string
    {
        if (function_exists('morpher_spell')) {
            $sum = (float)number_format((float)$sum, 2, '.', '');
            $str = morpher_spell((float)$sum, $currency);
            if (preg_match('/^(.+)\s(\d{2}.+)$/', $str, $matches) && isset($matches[1]) && isset($matches[2])) {
                $str = "($matches[1]) $matches[2]";
            }
            return $str;
        }
        return "($sum руб.)";
    }

    /**
     * Конвертирует число в строковое представление
     * Например 1000000 -> "(Один миллион рублей) 00 копеек"
     *
     * @param $sum
     * @param string $currency
     *
     * @return string
     */
    public static function convertRoundSumToText($sum, string $currency = 'рубль'): string
    {
        if (function_exists('morpher_spell')) {
            $sum = (float)number_format((float)$sum, 0, '.', '');
            $str = morpher_spell((float)$sum, $currency);
            if (preg_match('/^(.+)\s(\d{2}.+)$/', $str, $matches) && isset($matches[1]) && isset($matches[2])) {
                $str = "($matches[1])";
            }
            return $str;
        }
        return "($sum руб.)";
    }

    /**
     * Конвертирует число в строковое представление
     * Например 1000000 -> "Один миллион"
     *
     * @param $sum
     * @param string $currency
     *
     * @return string
     */
    public static function convertFloatSumToShortText($sum): string
    {
        if (function_exists('morpher_spell')) {
            $str = morpher_spell($sum, 'сутки');
            preg_match('/\((.+)\)/', $str, $matches);
            return $matches[1];
        }
        return (string)$sum;
    }

    // Если номер закупки в заявке введен в виде ссылки, то нужно все ненужные символы отсеять, кроме самого номера закупки

    /**
     * @param $string
     *
     * @return mixed|string
     */
    protected function sanitizePurchaseNumber($string)
    {
        // http://zakupki.gov.ru/epz/order/notice/ea44/view/documents.html?regNumber=0173100008618000049
        $string = trim($string);
        if (stripos($string, '=') !== false) {
            $data = explode('=', $string);
            if (isset($data[count($data) - 1])) {
                return $data[count($data) - 1];
            }
        }
        return $string;
    }

    /**
     * Разбивка суммы на массив с целой и дробной частью
     *
     * @param $number
     *
     * @return array
     */
    private function splitFullAndPartForNumber($number)
    {
        $number = (string)$number;
        if (strpos($number, ',') !== false) $number = str_replace(',', '.', $number);
        $data = explode('.', number_format($number, 2, '.', ''));
        return ['full' => $data[0], 'part' => $data[1]];
    }


    /**
     * Sum format from AddRequestForm.
     *
     * @param $value
     *
     * @return float
     */
    public static function delSpaceAndDot($value)
    {
        if (empty($value)) {
            return 0.0;
        }

        $value = str_replace([" ", ","], ["", "."], $value);

        return (float)$value;
    }

}
