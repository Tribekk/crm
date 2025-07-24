<?php

namespace App\Helper\Address;

use App\Helper\Helper;

/**
 * Class AbstractParse
 *
 * @package App\Helper\Address
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
abstract class AbstractParse
{
    protected string|null $pattern = null;
    protected array $types = [];

    public function __construct()
    {
        $types = array_map(function ($type) {
            return $type . '[\s\.]{0,}';
        }, array_keys($this->types));
        $types = implode('|', $types);
        $this->pattern = '/(?:,|\s)(' . $types . ')([\/\sёЁа-яА-Я\-\d.()]{1,})(?=,)|([\/\sёЁа-яА-Я\-\d.()]*)\s(' . $types . '),/ui';
    }

    public function parse(?string $address): string|null
    {
        if (empty($address) || empty($this->pattern)) {
            return null;
        }

        // Нормализация строки
        $address = mb_strtolower(trim($address));
        $address = preg_replace('/\s+/u', ' ', $address);

        if (!preg_match($this->pattern, $address, $matches)) {
            return null;
        }

        $matches = array_values(array_filter($matches));

        $type = trim($matches[1]);
        $name = mb_convert_case(trim($matches[2]), MB_CASE_TITLE, "UTF-8");
        if (!isset($this->types[$type])) {
            $type = trim($matches[2]);
            $name = mb_convert_case(trim($matches[1]), MB_CASE_TITLE, "UTF-8");
        }
        $type = $this->types[$type] ?? null;

        return ($type ? "$type " : '') . $name;
    }
}
