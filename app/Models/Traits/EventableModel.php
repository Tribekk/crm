<?php

namespace App\Models\Traits;

use App\Events\Contracts\ModelEventInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Model
 */
trait EventableModel
{
    public array $modelEvents = [];

    public function stackEvent(ModelEventInterface $event): void
    {
        $this->modelEvents[$event::class] = $event;
    }

    public function hasEvent(string $className): bool
    {
        return isset($this->modelEvents[$className]);
    }

    /**
     * @template T
     * @param class-string<T> $className
     *
     * @return T
     */
    public function pullEvent(string $className): ModelEventInterface
    {
        $event = $this->modelEvents[$className];

        unset($this->modelEvents[$className]);
        return $event;
    }
}
