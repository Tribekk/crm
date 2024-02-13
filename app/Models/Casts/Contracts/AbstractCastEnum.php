<?php

namespace App\Models\Casts\Contracts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use MyCLabs\Enum\Enum;

class AbstractCastEnum implements CastsAttributes
{
    /**
     * Класс в который кастим значение
     *
     * @var string
     */
    protected string $castClass;

    /**
     * @param Model $model
     * @param string                              $key
     * @param mixed                               $value
     * @param array                               $attributes
     *
     * @return mixed
     */
    public function get($model, string $key, $value, array $attributes): mixed
    {
        if ($value instanceof $this->castClass) {
            /** @var Enum $value */
            return $value;
        }
        return call_user_func($this->castClass . '::from', $value);
    }

    /**
     * @param Model $model
     * @param string                              $key
     * @param mixed                               $value
     * @param array                               $attributes
     *
     * @return mixed
     */
    public function set($model, string $key, $value, array $attributes): mixed
    {
        if ($value instanceof $this->castClass) {
            if (is_a($value, Enum::class)){
                return $value->getValue();
            }
            if (is_a($value,\BackedEnum::class)){
                return $value->value;
            }
        }
        return $value;
    }
}
