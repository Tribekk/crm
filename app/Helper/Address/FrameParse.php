<?php

namespace App\Helper\Address;

/**
 * Class FrameParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class FrameParse
{
    public static function parse(?string $address): string|null
    {
        // Основные паттерны для корпуса
        $patterns = [
            // Стандартные форматы с разделителями (корп. 1, к2, строение 3)
            '/(?:^|\s|,)(?:к|корп|корпус|строение|стр|с)\.?\s*(\d+[а-яёa-z]?)(?:$|\s|,)/ui',

            // Составные форматы (12к1, 15стр2)
            '/(?:^|\s|,)\d+(?:к|корп|строение|стр)(\d+)(?:$|\s|,)/ui',

            // Форматы с буквами (корпус А, стр Б)
            '/(?:^|\s|,)(?:к|корп|корпус|строение|стр|с)\.?\s*([а-яёa-z])(?:$|\s|,)/ui'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $address, $matches)) {
                return self::prepare($matches[1]);
            }
        }

        return null;
    }

    private static function prepare(string $building): string
    {
        $building = preg_replace('/\s+/u', '', $building);
        $building = preg_replace('/^(?:к|корп|строение|стр|с)\.?/ui', '', $building);
        return mb_strtoupper($building, 'UTF-8');
    }
}
