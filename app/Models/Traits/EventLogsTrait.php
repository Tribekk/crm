<?php

declare(strict_types=1);

namespace App\Models\Traits;

/**
 * Trait EventLogsTrait
 *
 * @package App\Models\Traits
 */
trait EventLogsTrait
{
    /**
     * @var array
     */
    protected array $eventLogs = [];
    
    /**
     * @return array
     */
    public function getEventLogs(): array
    {
        return $this->eventLogs;
    }
    
    /**
     * @param string $eventLogs
     */
    public function addEventLogs(string $eventLogs): void
    {
        $this->eventLogs [] = $eventLogs;
    }
    
    
    /**
     * @return bool
     */
    public function hasEventLogs(): bool
    {
        return !empty($this->eventLogs);
    }
    
    /**
     * @param string $key
     *
     * @return bool
     */
    public function hasEvent(string $key): bool
    {
        return in_array($key, $this->eventLogs);
    }
    
    /**
     * @return self
     */
    public function resetEvents(): self
    {
        $this->eventLogs = [];
        return $this;
    }
}
