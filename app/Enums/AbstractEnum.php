<?php

namespace App\Enums;

use MyCLabs\Enum\Enum;

/**
 * @template T
 * @method static AbstractEnum UNKNOWN()
 */
abstract class AbstractEnum extends Enum
{
    public const UNKNOWN = null;
    
    /**
     * @var array
     */
    protected static array $texts = [];
    
    /**
     * @return null|string
     */
    public function getText(): ?string
    {
        return static::$texts[$this->getValue()] ?? null;
    }
    
    /**
     * @param mixed $value
     *
     * @return T
     */
    public static function from($value): self
    {
        if (!static::isValid($value)) {
            return static::UNKNOWN();
        }
        return parent::from($value);
    }
    
    /**
     * @param $value
     *
     * @return static
     */
    public static function fromText($value): self
    {
        foreach(static::$texts as $key => $text) {
            if ($value === $text) {
                return static::$key();
            }
        }
        return static::UNKNOWN();
    }
    
    /**
     * @return static
     */
    public static function fromLowerCaseText($value): self
    {
        $value = mb_strtolower($value);
       
        foreach(static::$texts as $key => $text) {
           if ($value === mb_strtolower($text)) {
               return static::$key();
           }
        }
        return static::UNKNOWN();
    }
}
