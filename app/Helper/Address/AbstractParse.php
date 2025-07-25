<?php

namespace App\Helper\Address;

use App\Helper\Helper;
use Illuminate\Support\Facades\Log;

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
            return $type . '[\s\.\,]{1,}';
        }, array_keys($this->types));
        $types = implode('|', $types);
        $this->pattern = '/(?:,|\s)?(' . $types . ')([ёЁа-яА-Я][\/\sёЁа-яА-Я\-\d.()]{1,})(?=,)|([\/\sёЁа-яА-Я\-\d.()]*)\s(' . $types . '),/ui';
    }

    public function parse(?string $address): string|null
    {
        if (empty($address) || empty($this->pattern)) {
            return null;
        }
        //dd($this->pattern);
        // Нормализация строки
        $address = mb_strtolower(trim($address));
        $address = preg_replace('/\s+/u', ' ', $address);

        if (!preg_match($this->pattern, $address, $matches)) {
            return null;
        }

        $matches = array_values(array_filter($matches));
        if (count($matches) < 3) {
            return $this->clean($matches[0]);
        }

        try {
            $type = $this->clean($matches[1]);
            $name = mb_convert_case($this->clean($matches[2]), MB_CASE_TITLE, "UTF-8");
        } catch (\Exception $exception) {
            Log::debug('ERROR! ' . $address . PHP_EOL, $matches);
        }

        if (!isset($this->types[$type])) {
            $type = $type = $this->types[$this->clean($matches[2])] ?? null;
            $name = mb_convert_case($this->clean($matches[1]), MB_CASE_TITLE, "UTF-8");
            return $name . ($type ? " $type" : '');
        }

        $type = $this->types[$type] ?? null;

        return ($type ? "$type " : '') . $name;
    }

    /**
     * @param string $text
     *
     * @return array|string|string[]|null
     */
    private function clean(string $text): array|string|null
    {
        return preg_replace('/^[\s.,]+|[\s.,]+$/', '', $text);
    }
}
