<?php

namespace App\Helper\Address;

/**
 * Class BuildingParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BuildingParse
{
    public static function parse(?string $address): string|null
    {
        if (empty($address)) {
            return null;
        }

        // Основной паттерн для номера дома с исключением индекса
        $pattern = '/
            (?:^|\s|,)
            (?:д\.?|дом)?\s*
            (
                (?!\d{6}\b)
                \d+
                (?:
                    [а-яёa-z]?
                    (?:\s*\/\s*\d+[а-яёa-z]?)?
                    |\s*-\s*\d+[а-яёa-z]?
                )?
            )
            (?!\s*(?:к|корп|корпус|строение|стр|с)\.?\s*\d)
            (?:$|\s|,)
        /uxi';

        if (preg_match($pattern, $address, $matches)) {
            return self::prepare($matches[1]);
        }

        // Проверяем составной формат (12к1, 15стр2)
        $complexPattern = '/
            (?:^|\s|,)
            (\d+)                               # Основной номер дома
            (?:к|корп|строение|стр)             # Обозначение корпуса
            \d+                                 # Номер корпуса
            (?:$|\s|,)
        /uxi';

        if (preg_match($complexPattern, $address, $complexMatches)) {
            return self::prepare($complexMatches[1]);
        }

        return null;
    }

    private static function prepare(string $house): string
    {
        $house = preg_replace('/\s+/u', '', $house); // Удаляем пробелы
        $house = str_replace('-', '/', $house);      // Заменяем дефисы на дроби
        return mb_strtoupper($house, 'UTF-8');       // Приводим буквы к верхнему регистру
    }
}
