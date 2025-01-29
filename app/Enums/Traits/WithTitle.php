<?php

namespace App\Enums\Traits;

use MyCLabs\Enum\Enum;

/**
 * @mixin Enum
 */
trait WithTitle
{

    /**
     * @param $title
     *
     * @return Enum
     */
    public static function fromTitle($title): Enum
    {
        $key = array_search($title, self::$titles);
        return self::from($key);
    }

    /**
     * @return null|string
     */
    public function getTitle(): ?string
    {
        return self::$titles[$this->getValue()] ?? null;
    }
}
