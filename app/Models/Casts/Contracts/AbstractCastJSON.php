<?php

namespace App\Models\Casts\Contracts;

use App\Models\JSONStructures\AbstractStructure;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class AbstractCastJSON implements CastsAttributes
{
    /**
     * Класс в который кастим json объект
     *
     * @var string
     */
    protected string $castClass;

    /**
     * @param mixed $model
     * @param mixed $key
     * @param mixed $value
     * @param mixed $attributes
     *
     * @return mixed
     */
    public function get($model, $key, $value, $attributes): mixed
    {
        if ($value instanceof $this->castClass) {
            return $value;
        }
        return new $this->castClass(json_decode($value, true));
    }

    /**
     * @param mixed $model
     * @param mixed $key
     * @param mixed $value
     * @param mixed $attributes
     *
     * @return mixed|string
     */
    public function set($model, $key, $value, $attributes): mixed
    {
        if ($value instanceof $this->castClass) {
            /** @var AbstractStructure $value */
            return $value->toJson();
        }
        return (new $this->castClass($value))->toJson();
    }

}
