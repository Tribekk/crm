<?php

namespace App\Helper\Address;

/**
 * Class DistrictParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class DistrictParse extends AbstractParse
{
    public function parse(?string $address): string|null
    {
        $address = mb_strtolower(trim($address));
        $address = preg_replace('/[^а-яё0-9\s\-]/u', '', $address);
        $address = preg_replace('/\s+/u', ' ', $address);

        // Паттерны для разных типов округов
        $patterns = [
            // Федеральные округа
            '/\b(центральный|северо-западный|южный|северо-кавказский|приволжский|уральский|сибирский|дальневосточный)\s+федеральный\s+округ\b/u',

            // Административные округа (Москва)
            '/\b(центральный|северный|северо-восточный|восточный|юго-восточный|южный|юго-западный|западный|северо-западный|зеленоградский|новомосковский|троицкий)\s+административный\s+округ\b/u',
            '/\b(цао|сао|свао|вао|ювао|юао|юзао|зао|сзао|зелао|тинао)\b/u',

            // Муниципальные округа
            '/\b([а-яё-]+)\s+муниципальный\s+округ\b/u',

            // Городские округа
            '/\b([а-яё-]+)\s+городской\s+округ\b/u',

            // Общие случаи
            '/\b([а-яё-]+)\s+округ\b/u',
            '/\b(окр[\.]?\s*[а-яё-]+)\b/u'
        ];

        // Соответствия сокращений
        $abbreviations = [
            'цао' => 'центральный административный округ',
            'сао' => 'северный административный округ',
            'свао' => 'северо-восточный административный округ',
        ];

        // Поиск по паттернам
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $address, $matches)) {
                $district = trim($matches[1]);

                // Если нашли сокращение - раскрываем его
                if (isset($abbreviations[$district])) {
                    return $abbreviations[$district];
                }

                return $district;
            }
        }

        return null;
    }
}
