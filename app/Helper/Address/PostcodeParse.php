<?php

namespace App\Helper\Address;

/**
 * Class PostcodeParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class PostcodeParse extends AbstractParse
{
    public function parse(?string $address): string|null
    {
        if (preg_match('/\b(\d{3})[-\s]?(\d{3})\b/', $address, $matches)) {
            return $matches[1] . $matches[2]; // Объединяем части
        }
        return null;
    }
}
