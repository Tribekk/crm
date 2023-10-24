<?php

namespace App\Helpers;

class HTMLHelper
{
    /**
     * @param null|string $text
     *
     * @return null|string
     */
    public static function nl2br(string|null $text): string|null
    {
        if (empty($text)) {
            return $text;
        }
        
        $text = nl2br($text);
        $text = str_replace('\r\n', '<br />', $text);
        $text = str_replace('\n', '<br />', $text);
        
        return $text;
    }
}
