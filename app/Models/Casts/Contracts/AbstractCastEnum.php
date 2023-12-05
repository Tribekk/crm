<?php

namespace App\Models\Casts\Contracts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class AbstractCastEnum implements CastsAttributes
{
    /**
     * Класс в который кастим значение
     *
     * @var string
     */
    protected string $castClass;

    /**
     * @param \Illuminate\Database\Eloquent\Model $model
     * @param string                              $key
     * @param mixed                               $value
     * @param array                               $attributes
     *
     * @return mixed
     */
    public function get($model, string $key, $value, array $attributes): mixed
    {
        if ($value instanceof $this->castClass) {
            /** @var \MyCLabs\Enum\Enum $value */
            return $value;
        }
        return call_user_func($this->castClass . '::from', $value);
    }

    /**
     * @param \Illuminate\Database\Eloquent\Model $model
     * @param string                              $key
     * @param mixed                               $value
     * @param array                               $attributes
     *
     * @return mixed
     */
    public function set($model, string $key, $value, array $attributes): mixed
    {
        if ($value instanceof $this->castClass) {
            if (is_a($value,\MyCLabs\Enum\Enum::class)){
                /** @var \MyCLabs\Enum\Enum $value */
                return $value->getValue();
            }
            if (is_a($value,\BackedEnum::class)){
                /** @var \BackedEnum $value */
                return $value->value;
            }
        }
        return $value;
    }
}
