<?php

namespace App\Models\Casts\Person;

use App\Enums\GenderEnum;
use App\Models\Casts\Contracts\AbstractCastEnum;
use Illuminate\Database\Eloquent\Model;

class CastGender extends AbstractCastEnum
{
    protected string $castClass = GenderEnum::class;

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
            return $value->value;
        }
        return $value;
    }
}
