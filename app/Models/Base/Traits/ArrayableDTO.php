<?php

namespace App\Models\Base\Traits;

use Illuminate\Contracts\Support\Arrayable;
use MyCLabs\Enum\Enum;
use ReflectionClass;
use ReflectionException;
use ReflectionNamedType;
use UnitEnum;

trait ArrayableDTO
{
    /**
     * @return array
     * @throws ReflectionException
     */
    public function toArray(): array
    {
        $arrayMapper = function ($items) {
            $items = (array)$items;
            return array_map(function (mixed $item) {
                if (!is_object($item)) {
                    return $item;
                }
                return method_exists($item, 'toArray') ? $item->toArray() : $item;
            }, $items);
        };

        $refInstance = new ReflectionClass($this);

        $result = [];

        foreach ($refInstance->getProperties() as $item) {
            $value = $this->{$item->getName()};

            if ($value === null) {
                $result[$item->getName()] = null;
                continue;
            }

            if (is_scalar($value)) {
                $result[$item->getName()] = $value;
            } elseif (is_array($value)) {
                $result[$item->getName()] = $arrayMapper($value);
            } else {
                $propertyClass = $refInstance->getProperty($item->name);
                /** @var ReflectionNamedType $propertyClassType */
                $propertyClassType = $propertyClass->getType();

                $propertyType = $propertyClassType->getName();
                if ($propertyType === 'object') {
                    $result[$item->getName()] = $arrayMapper($value);
                    continue;
                }

                $class = get_class($value);
                $reflection = new ReflectionClass($class);
                if ($reflection->implementsInterface(Arrayable::class)) {
                    $result[$item->getName()] = optional($value)->toArray()
                        ?? (new ($propertyClassType->getName()))->toArray();
                } else if ($reflection->isSubclassOf(Enum::class)) {
                    $result[$item->getName()] = $value->getValue();
                } else if ($reflection->isSubclassOf(UnitEnum::class)) {
                    $result[$item->getName()] = $value->value;
                } else {
                    $result[$item->getName()] = $value;
                }
            }
        }

        return $result;
    }

}
