<?php

namespace App\Helpers;

use Illuminate\Support\Arr;

class ArrayDotBasedConverter
{
    public static function convertList(mixed $list): array
    {
        $result = [];

        foreach ($list as $item) {
            $result[] = static::convertItem($item);
        }

        return $result;
    }

    public static function convertItem(mixed $item): array
    {
        $result = [];
        foreach ((array)$item as $key => $value) {
            Arr::set($result, $key, $value);
        }

        return $result;
    }
}
