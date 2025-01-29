<?php

namespace App\Helpers;

/**
 * Class TimeDebug
 *
 * dump('current memory - ' . TimeDebug::getActualTime());
 *
 * @package App\Helpers
 * @codeCoverageIgnore
 */
class TimeDebug
{
    /** @var self */
    private static $_instance;
    /**
     * @var int|float
     */
    public $startTime = 0;

    /**
     * MemoryDebug constructor.
     */
    public function __construct()
    {
        $this->startTime = microtime(true);
    }

    /**
     * @return float|int|string
     */
    public static function getActualTimeSeconds(): float|int|string
    {
        return microtime(true) - self::getInstance()->startTime;
    }

    /**
     * @return TimeDebug
     */
    public static function getInstance(): TimeDebug
    {
        if (self::$_instance === null) {
            self::$_instance = new self();
        }

        return self::$_instance;
    }

    /**
     * @return string
     */
    public static function getActualTime(): string
    {
        return self::formatTime(microtime(true) - self::getInstance()->startTime);
    }

    /**
     * @param string|int|float $value
     *
     * @return string
     */
    public static function formatTime($value): string
    {
        return round($value, 2) . ' seconds';
    }
}
