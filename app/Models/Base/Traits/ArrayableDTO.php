<?php

namespace App\Models\Base\Traits;

use Illuminate\Contracts\Support\Arrayable;

trait ArrayableDTO
{
    /**
     * @return array
     * @throws \ReflectionException
     */
    public function toArray(): array
    {
        $refInstance = new \ReflectionClass($this);
        
        $result = [];
        
        foreach ($refInstance->getProperties() as $item) {
            $propertyClass = $refInstance->getProperty($item->name);
            /** @var \ReflectionNamedType $propertyClassType */
            $propertyClassType = $propertyClass->getType();
            
            if (in_array($propertyClassType->getName(), ['int', 'float', 'string', 'bool', 'array'])) {
                $result[$item->getName()] = $this->{$item->getName()};
            } else {
                $propertyType = $propertyClassType->getName();
                if ($propertyType === 'object') {
                    $result[$item->getName()] = (array)$this->{$item->getName()};
                    continue;
                }
                $reflection = new \ReflectionClass($propertyClassType->getName());
                if ($reflection->implementsInterface(Arrayable::class)) {
                    if ($this->{$item->getName()} === null) {
                        $result[$item->getName()] = null;
                    } else {
                        $result[$item->getName()] = optional($this->{$item->getName()})->toArray()
                            ?? (new ($propertyClassType->getName()))->toArray();
                    }
                } else {
                    $result[$item->getName()] = $this->{$item->getName()};
                }
            }
        }
        
        return $result;
    }
    
}
