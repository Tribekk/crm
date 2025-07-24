<?php

namespace App\Helper\Address;

/**
 * Class CityParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CityParse
{
    public static function parse(?string $address): string|null
    {
        // Нормализация строки
        $address = mb_strtolower(trim($address));
        $address = preg_replace('/[^а-яё0-9\s\-\.]/u', '', $address);
        $address = preg_replace('/\s+/u', ' ', $address);

        // Паттерны для разных форматов городов
        $patterns = [
            // Стандартные форматы с указанием типа
            '/(?:^|\s)(?:г|город|с|село|пгт|посёлок|рп|рабочий посёлок|д|деревня|кп|коттеджный посёлок)\.?\s*([а-яё][а-яё0-9\s\-]+?)(?:$|,|\s)/u',

            // Без указания типа (просто название)
            '/(?:^|\s)([а-яё][а-яё0-9\s\-]{3,})(?:$|,|\s)(?!\s*(?:ул|улица|пр|проспект|д|дом|кв|квартира))/u',

            // Особые случаи (Санкт-Петербург, Ростов-на-Дону)
            '/\b(санкт[-\s]?петербург|спб|ростов[-\s]на[-\s]дону|нижний[-\s]новгород|усть[-\s]каменогорск)/u'
        ];

        // Список исключений (не города)
        $exclusions = [
            'московская', 'ленинградская', 'область', 'край', 'республика',
            'район', 'округ', 'улица', 'проспект', 'дом', 'корпус'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $address, $matches)) {
                $city = trim($matches[1]);

                // Проверка на исключения
                foreach ($exclusions as $exclude) {
                    if (mb_strpos($city, $exclude) !== false) {
                        continue 2; // Переходим к следующему паттерну
                    }
                }
                return self::prepare($city);
            }
        }

        return null;
    }

    private static function prepare(string $city): string
    {
        // Раскрытие сокращений
        $replacements = [
            'спб' => 'санкт-петербург',
            'н новгород' => 'нижний новгород',
            'ростов н/д' => 'ростов-на-дону',
            'пгт' => 'посёлок городского типа',
            'рп' => 'рабочий посёлок'
        ];

        foreach ($replacements as $short => $full) {
            $city = str_replace($short, $full, $city);
        }

        // Удаление лишних слов
        $city = preg_replace('/\b(город|с|село|посёлок|деревня)\b/u', '', $city);

        // Приведение к нормальному виду
        $city = preg_replace('/[-\s]+/u', '-', trim($city));
        $city = mb_convert_case($city, MB_CASE_TITLE, 'UTF-8');

        // Особые случаи
        $specialCases = [
            'Санкт-Петербург',
            'Ростов-На-Дону',
            'Нижний Новгород'
        ];

        foreach ($specialCases as $properName) {
            if (mb_strtolower($city) === mb_strtolower($properName)) {
                return $properName;
            }
        }

        return $city;
    }
}
