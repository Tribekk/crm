<?php

namespace App\Enums\Traits;

use MyCLabs\Enum\Enum;

/**
 * @mixin Enum
 */
trait WithTitle
{
    
    /**
     * @return null|string
     */
    public function getTitle(): ?string
    {
        return self::$titles[$this->getValue()] ?? null;
    }
    
    /**
     * @param $title
     *
     * @return \MyCLabs\Enum\Enum
     */
    public static function fromTitle($title): Enum
    {
        $key = array_search($title, self::$titles);
        return self::from($key);
    }
}
