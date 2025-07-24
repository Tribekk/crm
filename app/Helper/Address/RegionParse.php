<?php

namespace App\Helper\Address;

/**
 * Class RegionParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class RegionParse
{
    public static function parse(?string $address): string|null
    {
        $address = mb_strtolower(trim($address));
        $address = preg_replace('/[^а-яё0-9\s]/u', '', $address);
        $address = preg_replace('/\s+/u', ' ', $address);

        $pattern = '/
            (?:^|\s)
            (?:
                москва|спб|санкт\s+петербург|
                московская\s+(?:область|обл)|
                краснодарский\s+(?:край|кр)|
                ленинградская\s+(?:область|обл)|
                свердловская\s+(?:область|обл)|
                республика\s+[а-яё]+|
                [а-яё]+\s+(?:край|область|республика)
            )
            (?:$|\s)
        /uxi';

        if (preg_match($pattern, $address, $matches)) {
            return self::prepare(trim($matches[0]));
        }

        return null;
    }

    private static function prepare($name): string|null
    {
        $replacements = [
            'спб' => 'санкт-петербург',
            'питер' => 'санкт-петербург',
            'обл' => 'область',
            'кр' => 'край',
            'респ' => 'республика'
        ];

        foreach ($replacements as $short => $full) {
            $name = preg_replace("/\b$short\b/u", $full, $name);
        }

        return mb_convert_case(str_replace(' ', '-', $name), MB_CASE_TITLE, 'UTF-8');
    }
}
