<?php

namespace App\Helpers;

/**
 * Class MemoryDebug
 *
 * dump('current memory - ' . MemoryDebug::getActualMemory());
 *
 * @package App\Helpers
 * @codeCoverageIgnore
 */
class MemoryDebug
{
    /**
     * @var int
     */
    public int $startMemory = 0;
    
    /** @var self */
    private static $_instance;
    
    /**
     * MemoryDebug constructor.
     */
    public function __construct()
    {
        $this->startMemory = memory_get_usage();
    }
    
    
    /**
     * @return \App\Helpers\MemoryDebug
     */
    public static function getInstance(): MemoryDebug
    {
        if (self::$_instance === null) {
            self::$_instance = new self();
        }
        
        return self::$_instance;
    }
    
    /**
     * @return string
     */
    public static function getActualMemory()
    {
        return self::formatBytes(memory_get_usage() - self::getInstance()->startMemory);
    }
    
    /**
     * @param int $bytes
     *
     * @return string
     */
    public static function formatBytes(int $bytes): string
    {
        $unit = ['b', 'kb', 'mb', 'gb', 'tb', 'pb'];
        return @round($bytes / pow(1024, ($i = floor(log($bytes, 1024)))), 2) . ' ' . $unit[$i];
    }
}
