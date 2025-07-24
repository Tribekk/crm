<?php

namespace App\Helper\Address;

/**
 * Class RoomParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class RoomParse
{
    public static function parse(?string $address): string|null
    {
        // Основной паттерн для поиска помещения
        $pattern = '/
            (?:^|\s|,)
            (?:
                кв\.?|квартира|
                оф\.?|офис|
                пом\.?|помещение|
                каб\.?|кабинет|
                ком\.?|комната|
                секц\.?|секция|
                бокс|
                ауд\.?|аудитория|
                зал|
                этаж|
                лит\.?|литера
            )\s*
            (?<number>
                \d+
                (?:
                    [а-яёa-z]?
                    (?:
                        \s*\/\s*\d+[а-яёa-z]?|
                        \s*-\s*\d+[а-яёa-z]?|
                        \s*[а-яёa-z]\s*
                    )?
                )?
            )
            (?:$|\s|,)
        /uxi';

        if (preg_match($pattern, $address, $matches)) {
            // Определяем тип помещения
            $typePattern = '/(кв|квартира|оф|офис|пом|помещение|каб|кабинет|ком|комната|секц|секция|бокс|ауд|аудитория|зал|этаж|лит|литера)/ui';
            preg_match($typePattern, $matches[0], $typeMatches);

            $type = self::prepareType($typeMatches[1] ?? '');
            $number = self::prepareNumber($matches['number'] ?? '');

            return $type ? ($type . ' ' . $number) : $number;
        }

        return null;
    }

    private static function prepareType(string $type): string
    {
        $types = [
            'кв' => 'кв.', 'квартира' => 'кв.',
            'оф' => 'оф.', 'офис' => 'оф.',
            'пом' => 'пом.', 'помещение' => 'пом.',
            'каб' => 'каб.', 'кабинет' => 'каб.',
            'ком' => 'ком.', 'комната' => 'ком.',
            'секц' => 'секц.', 'секция' => 'секц.',
            'бокс' => 'бокс',
            'ауд' => 'ауд.', 'аудитория' => 'ауд.',
            'зал' => 'зал',
            'этаж' => 'эт.',
            'лит' => 'лит.', 'литера' => 'лит.'
        ];

        return $types[mb_strtolower($type)] ?? '';
    }

    private static function prepareNumber(string $number): string
    {
        $number = preg_replace('/\s+/u', '', $number); // Удаляем пробелы
        $number = str_replace('-', '/', $number);      // Заменяем дефисы на дроби
        return mb_strtoupper($number, 'UTF-8');       // Приводим к верхнему регистру
    }
}
